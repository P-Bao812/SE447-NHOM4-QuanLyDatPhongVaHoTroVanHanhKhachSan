<?php

namespace App\Http\Controllers;

use App\Http\Requests\San_Pham_MinibarRequest;
use App\Models\San_Pham_Minibar;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class San_Pham_MinibarController extends Controller
{
    use ApiResponseTrait;

    /**
     * Các vai trò được phép xem danh mục sản phẩm minibar.
     *
     * @var list<string>
     */
    protected const ALLOWED_VIEW_ROLES = ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'];

    /**
     * Các vai trò được phép quản trị (thêm/sửa/xóa) danh mục minibar.
     *
     * @var list<string>
     */
    protected const ALLOWED_MANAGE_ROLES = ['Quản lý', 'Admin'];

    /**
     * Lấy danh sách sản phẩm minibar kèm tìm kiếm, lọc và phân trang (UC24).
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
            return $this->errorResponse('Bạn không có quyền truy cập danh mục sản phẩm minibar.', 403);
        }

        $query = San_Pham_Minibar::query()->withCount('phatSinhMinibars');

        // Lọc theo trạng thái kinh doanh
        if ($request->filled('trangThai')) {
            $query->where('trangThai', trim((string) $request->input('trangThai')));
        }

        // Tìm kiếm theo tên sản phẩm hoặc đơn vị tính (hỗ trợ cả search và keyword)
        $keyword = trim((string) ($request->input('search') ?? $request->input('keyword') ?? ''));
        if ($keyword !== '') {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('tenSanPham', 'like', "%{$keyword}%")
                    ->orWhere('donViTinh', 'like', "%{$keyword}%");
            });
        }

        // Lấy tất cả hoặc phân trang
        if ($request->boolean('all', false)) {
            $items = $query->orderBy('id', 'asc')->get();
            return $this->successResponse($items, 'Lấy toàn bộ danh mục sản phẩm minibar thành công.', 200);
        }

        $perPage = max(1, min(100, (int) $request->input('per_page', 15)));
        $paginator = $query->orderBy('id', 'asc')->paginate($perPage);

        return $this->successResponse($paginator->items(), 'Lấy danh mục sản phẩm minibar thành công.', 200, [
            'current_page' => $paginator->currentPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'last_page'    => $paginator->lastPage(),
        ]);
    }

    /**
     * Xem chi tiết sản phẩm minibar.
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
            return $this->errorResponse('Bạn không có quyền truy cập thông tin sản phẩm minibar.', 403);
        }

        $item = San_Pham_Minibar::withCount('phatSinhMinibars')->find($id);
        if (!$item) {
            return $this->errorResponse('Không tìm thấy sản phẩm minibar.', 404);
        }

        return $this->successResponse($item, 'Lấy thông tin sản phẩm minibar thành công.', 200);
    }

    /**
     * Tạo mới sản phẩm minibar (Chỉ Quản lý / Admin).
     *
     * @param San_Pham_MinibarRequest $request
     * @return JsonResponse
     */
    public function store(San_Pham_MinibarRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();

            $item = San_Pham_Minibar::create([
                'tenSanPham' => $validated['tenSanPham'],
                'donGia'     => (int) $validated['donGia'],
                'donViTinh'  => $validated['donViTinh'],
                'trangThai'  => !empty($validated['trangThai']) ? $validated['trangThai'] : 'Kinh doanh',
            ]);

            DB::commit();

            return $this->successResponse(
                $item->loadCount('phatSinhMinibars'),
                'Tạo sản phẩm minibar mới thành công.',
                201
            );
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi tạo sản phẩm minibar: ' . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi tạo sản phẩm minibar.', 500);
        }
    }

    /**
     * Cập nhật thông tin sản phẩm minibar (Chỉ Quản lý / Admin).
     * Bảo toàn lịch sử đơn giá áp dụng (BR01.8, BR04.5): không sửa donGiaApDung trong phat_sinh_minibar cũ.
     *
     * @param San_Pham_MinibarRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(San_Pham_MinibarRequest $request, int $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $item = San_Pham_Minibar::lockForUpdate()->find($id);
            if (!$item) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy sản phẩm minibar cần cập nhật.', 404);
            }

            $validated = $request->validated();

            $item->update([
                'tenSanPham' => $validated['tenSanPham'],
                'donGia'     => (int) $validated['donGia'],
                'donViTinh'  => $validated['donViTinh'],
                'trangThai'  => !empty($validated['trangThai']) ? $validated['trangThai'] : $item->trangThai,
            ]);

            DB::commit();

            return $this->successResponse(
                $item->fresh()->loadCount('phatSinhMinibars'),
                'Cập nhật sản phẩm minibar thành công.',
                200
            );
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Lỗi khi cập nhật sản phẩm minibar #{$id}: " . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi cập nhật sản phẩm minibar.', 500);
        }
    }

    /**
     * Cập nhật nhanh trạng thái kinh doanh của sản phẩm minibar (Chỉ Quản lý / Admin).
     *
     * @param San_Pham_MinibarRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function updateStatus(San_Pham_MinibarRequest $request, int $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $item = San_Pham_Minibar::lockForUpdate()->find($id);
            if (!$item) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy sản phẩm minibar cần cập nhật trạng thái.', 404);
            }

            $validated = $request->validated();
            $item->update([
                'trangThai' => $validated['trangThai'],
            ]);

            DB::commit();

            return $this->successResponse(
                $item->fresh()->loadCount('phatSinhMinibars'),
                'Cập nhật trạng thái sản phẩm minibar thành công.',
                200
            );
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Lỗi khi cập nhật trạng thái sản phẩm minibar #{$id}: " . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi cập nhật trạng thái sản phẩm minibar.', 500);
        }
    }

    /**
     * Xóa sản phẩm minibar (Chỉ Quản lý / Admin).
     * Chặn xóa cứng (409 Conflict) nếu sản phẩm đã từng phát sinh giao dịch tiêu thụ để bảo toàn dữ liệu kế toán.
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
            return $this->errorResponse('Bạn không có quyền xóa sản phẩm minibar. Chức năng chỉ dành cho Quản lý.', 403);
        }

        DB::beginTransaction();
        try {
            $item = San_Pham_Minibar::lockForUpdate()->find($id);
            if (!$item) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy sản phẩm minibar cần xóa.', 404);
            }

            if ($item->phatSinhMinibars()->exists()) {
                DB::rollBack();
                return $this->errorResponse(
                    'Sản phẩm minibar đã từng phát sinh giao dịch sử dụng, không thể xóa cứng. Vui lòng chuyển trạng thái sang "Ngừng kinh doanh" để bảo toàn lịch sử hóa đơn.',
                    409
                );
            }

            $item->delete();

            DB::commit();

            return $this->successResponse(null, 'Xóa sản phẩm minibar thành công.', 200);
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("Lỗi khi xóa sản phẩm minibar #{$id}: " . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi xóa sản phẩm minibar.', 500);
        }
    }
}
