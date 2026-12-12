<?php

namespace App\Http\Controllers;

use App\Http\Requests\Khuyen_MaiRequest;
use App\Models\Khuyen_Mai;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class Khuyen_MaiController extends Controller
{
    use ApiResponseTrait;

    /**
     * Định dạng dữ liệu khuyến mãi chuẩn JSON API cho Frontend.
     *
     * @param Khuyen_Mai $promo
     * @return array<string, mixed>
     */
    protected function formatPromotion(Khuyen_Mai $promo): array
    {
        return [
            'id'             => $promo->id,
            'tenKhuyenMai'   => $promo->tenKhuyenMai,
            'loaiKhuyenMai'  => $promo->loaiKhuyenMai,
            'giaTriGiam'     => (int) $promo->giaTriGiam,
            'ngayBatDau'     => $promo->ngayBatDau instanceof Carbon ? $promo->ngayBatDau->format('Y-m-d H:i:s') : (string) $promo->ngayBatDau,
            'ngayKetThuc'    => $promo->ngayKetThuc instanceof Carbon ? $promo->ngayKetThuc->format('Y-m-d H:i:s') : (string) $promo->ngayKetThuc,
            'dieuKienApDung' => $promo->dieuKienApDung,
            'trangThai'      => $promo->trangThai,
            'created_at'     => $promo->created_at?->toISOString() ?? (string) $promo->created_at,
            'updated_at'     => $promo->updated_at?->toISOString() ?? (string) $promo->updated_at,
        ];
    }

    /**
     * Danh sách chương trình khuyến mãi đang áp dụng & còn hiệu lực cho Khách hàng / Đặt phòng (UC23 / UC04).
     * Endpoint: GET /api/v1/promotions/public
     */
    public function publicIndex(Request $request): JsonResponse
    {
        $now = Carbon::now();

        $query = Khuyen_Mai::query()
            ->where('trangThai', 'Đang áp dụng')
            ->where('ngayBatDau', '<=', $now)
            ->where('ngayKetThuc', '>=', $now);

        $keyword = trim((string) ($request->query('search') ?? $request->query('keyword') ?? $request->query('q') ?? ''));
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('tenKhuyenMai', 'like', "%{$keyword}%")
                    ->orWhere('dieuKienApDung', 'like', "%{$keyword}%");
                if (is_numeric($keyword)) {
                    $q->orWhere('id', (int) $keyword);
                }
            });
        }

        $data = $query->orderByDesc('id')
            ->get()
            ->map(fn (Khuyen_Mai $item) => $this->formatPromotion($item))
            ->values()
            ->all();

        return $this->successResponse(
            $data,
            'Lấy danh sách chương trình khuyến mãi đang áp dụng thành công.'
        );
    }

    /**
     * Tra cứu danh sách chương trình khuyến mãi (UC23).
     * Hỗ trợ tìm kiếm theo từ khóa/mã ID, lọc theo trạng thái, loại giảm, khoảng ngày hiệu lực và phân trang.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được quản lý khuyến mãi.', 403);
        }

        $query = Khuyen_Mai::query();

        // 1. Lọc theo trạng thái (Đang áp dụng, Chưa áp dụng, Ngừng áp dụng)
        if ($request->filled('trangThai')) {
            $query->where('trangThai', $request->input('trangThai'));
        }

        // 2. Lọc theo loại khuyến mãi (Phần trăm, Tiền mặt)
        if ($request->filled('loaiKhuyenMai')) {
            $query->where('loaiKhuyenMai', $request->input('loaiKhuyenMai'));
        }

        // 3. Tìm kiếm theo từ khóa (tên chương trình hoặc mã ID)
        $keyword = trim($request->input('search') ?? $request->input('keyword') ?? '');
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('tenKhuyenMai', 'like', "%{$keyword}%");
                if (is_numeric($keyword)) {
                    $q->orWhere('id', (int) $keyword);
                }
            });
        }

        // 4. Lọc theo khoảng ngày
        if ($request->filled('tuNgay')) {
            $query->where('ngayKetThuc', '>=', $request->input('tuNgay'));
        }
        if ($request->filled('denNgay')) {
            $query->where('ngayBatDau', '<=', $request->input('denNgay'));
        }

        // 5. Lọc theo hiệu lực
        if ($request->input('hieuLuc') === 'con_han') {
            $now = Carbon::now();
            $query->where('ngayBatDau', '<=', $now)
                ->where('ngayKetThuc', '>=', $now)
                ->where('trangThai', 'Đang áp dụng');
        }

        $query->orderBy('id', 'desc');

        // Phân trang hoặc lấy toàn bộ
        if ($request->has('per_page') && $request->input('per_page') !== 'all') {
            $perPage = (int) $request->input('per_page', 10);
            $paginated = $query->paginate($perPage);

            $formatted = collect($paginated->items())->map(fn ($item) => $this->formatPromotion($item))->all();

            return $this->successResponse(
                $formatted,
                'Lấy danh sách chương trình khuyến mãi thành công.',
                200,
                [
                    'current_page' => $paginated->currentPage(),
                    'last_page'    => $paginated->lastPage(),
                    'per_page'     => $paginated->perPage(),
                    'total'        => $paginated->total(),
                ]
            );
        }

        $data = $query->get()->map(fn ($item) => $this->formatPromotion($item))->all();

        return $this->successResponse($data, 'Lấy danh sách chương trình khuyến mãi thành công.');
    }

    /**
     * Xem thông tin chi tiết một chương trình khuyến mãi (UC23).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(Request $request, int|string $id): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được xem chi tiết khuyến mãi.', 403);
        }

        $promo = Khuyen_Mai::find($id);

        if (!$promo) {
            return $this->errorResponse('Không tìm thấy chương trình khuyến mãi.', 404);
        }

        return $this->successResponse($this->formatPromotion($promo), 'Lấy thông tin chi tiết chương trình khuyến mãi thành công.');
    }

    /**
     * Tạo mới một chương trình khuyến mãi (UC23).
     *
     * @param Khuyen_MaiRequest $request
     * @return JsonResponse
     */
    public function store(Khuyen_MaiRequest $request): JsonResponse
    {
        $name = trim($request->input('tenKhuyenMai'));

        // Kiểm tra chống trùng tên chương trình khuyến mãi (hỗ trợ case-insensitive cả trên MySQL và SQLite)
        $existing = Khuyen_Mai::where('tenKhuyenMai', $name)->first()
            ?? Khuyen_Mai::all()->first(fn ($p) => mb_strtolower(trim($p->tenKhuyenMai)) === mb_strtolower($name));

        if ($existing) {
            return $this->errorResponse('Tên chương trình khuyến mãi đã tồn tại trong hệ thống.', 409);
        }

        DB::beginTransaction();
        try {
            $promo = Khuyen_Mai::create([
                'tenKhuyenMai'   => $name,
                'loaiKhuyenMai'  => $request->input('loaiKhuyenMai'),
                'giaTriGiam'     => (int) $request->input('giaTriGiam'),
                'ngayBatDau'     => $request->input('ngayBatDau'),
                'ngayKetThuc'    => $request->input('ngayKetThuc'),
                'dieuKienApDung' => trim($request->input('dieuKienApDung')),
                'trangThai'      => $request->input('trangThai', 'Đang áp dụng'),
            ]);

            DB::commit();

            return $this->successResponse($this->formatPromotion($promo), 'Tạo chương trình khuyến mãi thành công.', 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[UC23] Lỗi tạo khuyến mãi: ' . $e->getMessage());
            return $this->errorResponse('Lỗi hệ thống khi tạo chương trình khuyến mãi. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Cập nhật thông tin chương trình khuyến mãi (UC23).
     *
     * @param Khuyen_MaiRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(Khuyen_MaiRequest $request, int|string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $promo = Khuyen_Mai::lockForUpdate()->find($id);

            if (!$promo) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy chương trình khuyến mãi.', 404);
            }

            // Kiểm tra chống trùng tên chương trình khi đổi tên
            if ($request->has('tenKhuyenMai')) {
                $name = trim($request->input('tenKhuyenMai'));
                $existing = Khuyen_Mai::where('tenKhuyenMai', $name)->where('id', '!=', $id)->first()
                    ?? Khuyen_Mai::where('id', '!=', $id)->get()->first(fn ($p) => mb_strtolower(trim($p->tenKhuyenMai)) === mb_strtolower($name));

                if ($existing) {
                    DB::rollBack();
                    return $this->errorResponse('Tên chương trình khuyến mãi đã tồn tại trong hệ thống.', 409);
                }

                $promo->tenKhuyenMai = $name;
            }

            if ($request->has('loaiKhuyenMai')) {
                $promo->loaiKhuyenMai = $request->input('loaiKhuyenMai');
            }

            if ($request->has('giaTriGiam')) {
                $promo->giaTriGiam = (int) $request->input('giaTriGiam');
            }

            if ($request->has('ngayBatDau')) {
                $promo->ngayBatDau = $request->input('ngayBatDau');
            }

            if ($request->has('ngayKetThuc')) {
                $promo->ngayKetThuc = $request->input('ngayKetThuc');
            }

            if ($request->has('dieuKienApDung')) {
                $promo->dieuKienApDung = trim($request->input('dieuKienApDung'));
            }

            if ($request->has('trangThai')) {
                $promo->trangThai = $request->input('trangThai');
            }

            $promo->save();

            DB::commit();

            return $this->successResponse($this->formatPromotion($promo), 'Cập nhật chương trình khuyến mãi thành công.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[UC23] Lỗi cập nhật khuyến mãi: ' . $e->getMessage());
            return $this->errorResponse('Lỗi hệ thống khi cập nhật chương trình khuyến mãi. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Cập nhật nhanh trạng thái chương trình khuyến mãi (UC23).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateStatus(Request $request, int|string $id): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được cập nhật trạng thái khuyến mãi.', 403);
        }

        $validator = Validator::make($request->all(), [
            'trangThai' => ['required', 'string', Rule::in(['Đang áp dụng', 'Chưa áp dụng', 'Ngừng áp dụng'])],
        ], [
            'trangThai.required' => 'Trạng thái khuyến mãi không được để trống.',
            'trangThai.in'       => 'Trạng thái phải là "Đang áp dụng", "Chưa áp dụng" hoặc "Ngừng áp dụng".',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Dữ liệu gửi lên không hợp lệ.', 422, $validator->errors());
        }

        DB::beginTransaction();
        try {
            $promo = Khuyen_Mai::lockForUpdate()->find($id);

            if (!$promo) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy chương trình khuyến mãi.', 404);
            }

            $promo->trangThai = $request->input('trangThai');
            $promo->save();

            DB::commit();

            return $this->successResponse($this->formatPromotion($promo), 'Cập nhật trạng thái chương trình khuyến mãi thành công.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[UC23] Lỗi cập nhật trạng thái khuyến mãi: ' . $e->getMessage());
            return $this->errorResponse('Lỗi hệ thống khi cập nhật trạng thái khuyến mãi. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Ngăn chặn xóa cứng chương trình khuyến mãi nhằm bảo toàn dữ liệu lịch sử đặt phòng (BR02.8).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function destroy(Request $request, int|string $id): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được quản lý khuyến mãi.', 403);
        }

        return $this->errorResponse(
            'Hệ thống không cho phép xóa cứng chương trình khuyến mãi nhằm bảo toàn lịch sử đơn đặt phòng. Vui lòng chuyển trạng thái sang "Ngừng áp dụng".',
            405
        );
    }
}
