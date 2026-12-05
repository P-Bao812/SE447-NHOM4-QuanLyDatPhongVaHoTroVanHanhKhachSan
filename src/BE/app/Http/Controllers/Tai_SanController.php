<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tai_SanRequest;
use App\Models\Tai_San;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class Tai_SanController extends Controller
{
    use ApiResponseTrait;

    /**
     * Các vai trò được phép xem danh sách tài sản phòng.
     *
     * @var list<string>
     */
    protected const ALLOWED_VIEW_ROLES = ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'];

    /**
     * Các vai trò được phép quản trị (thêm/sửa/xóa) danh mục tài sản.
     *
     * @var list<string>
     */
    protected const ALLOWED_MANAGE_ROLES = ['Quản lý', 'Admin'];

    /**
     * Lấy danh sách tài sản phòng có lọc theo phòng, tình trạng và tìm kiếm (UC24).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        if (!in_array($user->vaiTro, self::ALLOWED_VIEW_ROLES, true)) {
            return $this->errorResponse('Bạn không có quyền truy cập danh sách tài sản phòng.', 403);
        }

        $query = Tai_San::with('phong')->withCount('ghiNhanTaiSans');

        if ($request->filled('maPhong')) {
            $query->where('maPhong', (int) $request->input('maPhong'));
        }

        if ($request->filled('tinhTrang')) {
            $query->where('tinhTrang', trim((string) $request->input('tinhTrang')));
        }

        $keyword = trim((string) ($request->input('search') ?? $request->input('keyword') ?? ''));
        if ($keyword !== '') {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('tenTaiSan', 'like', "%{$keyword}%")
                    ->orWhereHas('phong', function ($roomQuery) use ($keyword) {
                        $roomQuery->where('tenPhong', 'like', "%{$keyword}%")
                            ->orWhere('soPhong', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->boolean('all', false)) {
            $items = $query->orderBy('id', 'asc')->get();
            return $this->successResponse($items, 'Lấy toàn bộ danh sách tài sản thành công.', 200);
        }

        $perPage = max(1, min(100, (int) $request->input('per_page', 15)));
        $paginator = $query->orderBy('id', 'asc')->paginate($perPage);

        return $this->successResponse($paginator->items(), 'Lấy danh sách tài sản thành công.', 200, [
            'current_page' => $paginator->currentPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'last_page'    => $paginator->lastPage(),
        ]);
    }

    /**
     * Xem chi tiết một tài sản kèm thông tin phòng và lịch sử sự cố.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        if (!in_array($user->vaiTro, self::ALLOWED_VIEW_ROLES, true)) {
            return $this->errorResponse('Bạn không có quyền truy cập thông tin tài sản phòng.', 403);
        }

        $item = Tai_San::with(['phong', 'ghiNhanTaiSans'])->withCount('ghiNhanTaiSans')->find($id);
        if (!$item) {
            return $this->errorResponse('Không tìm thấy tài sản.', 404);
        }

        return $this->successResponse($item, 'Lấy thông tin tài sản thành công.', 200);
    }

    /**
     * Tạo mới tài sản gắn vào phòng vật lý (Chỉ Quản lý / Admin).
     *
     * @param Tai_SanRequest $request
     * @return JsonResponse
     */
    public function store(Tai_SanRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();

            $item = Tai_San::create([
                'maPhong'   => (int) $validated['maPhong'],
                'tenTaiSan' => $validated['tenTaiSan'],
                'tinhTrang' => $validated['tinhTrang'],
                'giaTri'    => (int) $validated['giaTri'],
            ]);

            DB::commit();

            return $this->successResponse(
                $item->load('phong')->loadCount('ghiNhanTaiSans'),
                'Tạo tài sản mới thành công.',
                201
            );
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi tạo tài sản: ' . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi tạo tài sản.', 500);
        }
    }

    /**
     * Cập nhật thông tin tài sản phòng (Chỉ Quản lý / Admin).
     *
     * @param Tai_SanRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Tai_SanRequest $request, int $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $item = Tai_San::lockForUpdate()->find($id);
            if (!$item) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy tài sản cần cập nhật.', 404);
            }

            $validated = $request->validated();

            $item->update([
                'maPhong'   => (int) $validated['maPhong'],
                'tenTaiSan' => $validated['tenTaiSan'],
                'tinhTrang' => $validated['tinhTrang'],
                'giaTri'    => (int) $validated['giaTri'],
            ]);

            DB::commit();

            return $this->successResponse(
                $item->fresh(['phong'])->loadCount('ghiNhanTaiSans'),
                'Cập nhật tài sản thành công.',
                200
            );
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Lỗi khi cập nhật tài sản #{$id}: " . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi cập nhật tài sản.', 500);
        }
    }

    /**
     * Cập nhật nhanh tình trạng tài sản phòng (Chỉ Quản lý / Admin).
     *
     * @param Tai_SanRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function updateStatus(Tai_SanRequest $request, int $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $item = Tai_San::lockForUpdate()->find($id);
            if (!$item) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy tài sản cần cập nhật tình trạng.', 404);
            }

            $validated = $request->validated();
            $item->update([
                'tinhTrang' => $validated['tinhTrang'],
            ]);

            DB::commit();

            return $this->successResponse(
                $item->fresh(['phong'])->loadCount('ghiNhanTaiSans'),
                'Cập nhật tình trạng tài sản thành công.',
                200
            );
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Lỗi khi cập nhật tình trạng tài sản #{$id}: " . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi cập nhật tình trạng tài sản.', 500);
        }
    }

    /**
     * Xóa tài sản phòng (Chỉ Quản lý / Admin).
     * Chặn xóa cứng (409 Conflict) nếu tài sản đã có lịch sử sự cố/bồi thường để bảo toàn dữ liệu kế toán.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        if (!in_array($user->vaiTro, self::ALLOWED_MANAGE_ROLES, true)) {
            return $this->errorResponse('Bạn không có quyền xóa tài sản phòng. Chức năng chỉ dành cho Quản lý.', 403);
        }

        DB::beginTransaction();
        try {
            $item = Tai_San::lockForUpdate()->find($id);
            if (!$item) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy tài sản cần xóa.', 404);
            }

            if ($item->ghiNhanTaiSans()->exists()) {
                DB::rollBack();
                return $this->errorResponse(
                    'Tài sản đã phát sinh lịch sử sự cố/bồi thường, không thể xóa cứng. Vui lòng cập nhật tình trạng tài sản sang "Ngừng sử dụng" hoặc "Mất mát" để bảo toàn dữ liệu.',
                    409
                );
            }

            $item->delete();

            DB::commit();

            return $this->successResponse(null, 'Xóa tài sản thành công.', 200);
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Lỗi khi xóa tài sản #{$id}: " . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi xóa tài sản.', 500);
        }
    }
}
