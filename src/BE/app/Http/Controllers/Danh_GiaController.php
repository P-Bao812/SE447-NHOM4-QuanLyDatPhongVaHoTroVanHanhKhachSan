<?php

namespace App\Http\Controllers;

use App\Http\Requests\Danh_GiaRequest;
use App\Http\Requests\ReviewFilterRequest;
use App\Models\Danh_Gia;
use App\Models\Dat_Phong;
use App\Models\Luu_Tru;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Danh_GiaController extends Controller
{
    use ApiResponseTrait;

    /**
     * Lấy danh sách đánh giá của khách hàng có phân trang và bộ lọc (UC25).
     * Phân quyền: Chỉ Quản lý khách sạn (BR07.11).
     * Bảo mật dữ liệu: Không trả CCCD, số điện thoại hay thông tin cá nhân nhạy cảm của khách (BR08.9).
     *
     * @param ReviewFilterRequest $request
     * @return JsonResponse
     */
    public function index(ReviewFilterRequest $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền truy cập chức năng này. Chức năng chỉ dành cho Quản lý.', 403);
        }

        $query = Danh_Gia::with([
            'khachHang',
            'luuTru.chiTietDatPhong.phong.loaiPhong',
            'luuTru.chiTietDatPhong.datPhong',
            'phanHoi.nhanVien',
        ]);

        // Lọc theo điểm đánh giá (1-5)
        if ($request->filled('diemDanhGia')) {
            $query->where('diemDanhGia', (int) $request->input('diemDanhGia'));
        }

        // Tìm kiếm theo từ khóa: nội dung đánh giá, họ tên khách, tên phòng
        if ($request->filled('keyword')) {
            $kw = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('noiDung', 'like', "%{$kw}%")
                  ->orWhereHas('khachHang', function ($sub) use ($kw) {
                      $sub->where('hoTen', 'like', "%{$kw}%");
                  })
                  ->orWhereHas('luuTru.chiTietDatPhong.phong', function ($sub) use ($kw) {
                      $sub->where('tenPhong', 'like', "%{$kw}%");
                  });
            });
        }

        // Lọc theo khoảng ngày đánh giá
        if ($request->filled('tuNgay')) {
            $startDate = Carbon::parse($request->input('tuNgay'))->startOfDay();
            $query->where('ngayDanhGia', '>=', $startDate);
        }

        if ($request->filled('denNgay')) {
            $endDate = Carbon::parse($request->input('denNgay'))->endOfDay();
            $query->where('ngayDanhGia', '<=', $endDate);
        }

        // Lọc theo trạng thái đã có phản hồi hay chưa
        if ($request->has('daPhanHoi') && $request->input('daPhanHoi') !== null && $request->input('daPhanHoi') !== '') {
            $daPhanHoi = $request->input('daPhanHoi');
            if (in_array($daPhanHoi, [true, 1, '1', 'true', 'co', 'da_phan_hoi'], true)) {
                $query->whereHas('phanHoi');
            } elseif (in_array($daPhanHoi, [false, 0, '0', 'false', 'chua', 'chua_phan_hoi'], true)) {
                $query->whereDoesntHave('phanHoi');
            }
        }

        // Mặc định sắp xếp theo ngày đánh giá giảm dần
        $query->orderBy('ngayDanhGia', 'desc')->orderBy('id', 'desc');

        $perPage = (int) $request->input('per_page', 10);
        $paginated = $query->paginate($perPage);

        $transformedItems = collect($paginated->items())->map(function ($review) {
            return $this->formatReviewDetail($review);
        })->values()->all();

        return $this->successResponse(
            $transformedItems,
            'Lấy danh sách đánh giá thành công.',
            200,
            [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ]
        );
    }

    /**
     * Xem thông tin chi tiết một đánh giá kèm lịch sử phản hồi (UC25).
     * Phân quyền: Chỉ Quản lý khách sạn (BR07.11).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền truy cập chức năng này. Chức năng chỉ dành cho Quản lý.', 403);
        }

        $review = Danh_Gia::with([
            'khachHang',
            'luuTru.chiTietDatPhong.phong.loaiPhong',
            'luuTru.chiTietDatPhong.datPhong',
            'phanHoi.nhanVien',
        ])->find($id);

        if (!$review) {
            return $this->errorResponse('Đánh giá không tồn tại hoặc không tìm thấy.', 404);
        }

        return $this->successResponse(
            $this->formatReviewDetail($review),
            'Lấy thông tin chi tiết đánh giá thành công.',
            200
        );
    }

    /**
     * Chuẩn hóa cấu trúc dữ liệu đánh giá an toàn, không để lộ dữ liệu nhạy cảm (BR08.9).
     *
     * @param Danh_Gia $review
     * @return array
     */
    protected function formatReviewDetail(Danh_Gia $review): array
    {
        $stay = $review->luuTru;
        $chiTiet = $stay?->chiTietDatPhong;
        $phong = $chiTiet?->phong;
        $loaiPhong = $phong?->loaiPhong;
        $datPhong = $chiTiet?->datPhong;
        $khachHang = $review->khachHang;

        return [
            'id'             => (int) $review->id,
            'maKhachHang'    => (int) $review->maKhachHang,
            'maLuuTru'       => (int) $review->maLuuTru,
            'diemDanhGia'    => (int) $review->diemDanhGia,
            'noiDung'        => (string) $review->noiDung,
            'ngayDanhGia'    => $review->ngayDanhGia?->format('Y-m-d H:i:s'),
            'created_at'     => $review->created_at?->format('Y-m-d H:i:s'),
            'khachHang'      => $khachHang ? [
                'id'    => (int) $khachHang->id,
                'hoTen' => (string) $khachHang->hoTen,
            ] : null,
            'phong'          => $phong ? [
                'id'           => (int) $phong->id,
                'tenPhong'     => (string) $phong->tenPhong,
                'tenLoaiPhong' => (string) ($loaiPhong?->tenLoai ?? $loaiPhong?->tenLoaiPhong ?? ''),
            ] : null,
            'luuTru'         => $stay ? [
                'id'           => (int) $stay->id,
                'thoiGianNhan' => $stay->thoiGianNhan?->format('Y-m-d H:i:s'),
                'thoiGianTra'  => $stay->thoiGianTra?->format('Y-m-d H:i:s'),
                'trangThai'    => (string) $stay->trangThai,
            ] : null,
            'datPhong'       => $datPhong ? [
                'id'            => (int) $datPhong->id,
                'ngayNhanPhong' => $datPhong->ngayNhanPhong?->format('Y-m-d H:i:s'),
                'ngayTraPhong'  => $datPhong->ngayTraPhong?->format('Y-m-d H:i:s'),
            ] : null,
            'daPhanHoi'      => $review->phanHoi->isNotEmpty(),
            'soLuongPhanHoi' => $review->phanHoi->count(),
            'phanHoi'        => $review->phanHoi->map(function ($ph) {
                return [
                    'id'          => (int) $ph->id,
                    'maDanhGia'   => (int) $ph->maDanhGia,
                    'maNhanVien'  => (int) $ph->maNhanVien,
                    'noiDung'     => (string) $ph->noiDung,
                    'ngayPhanHoi' => $ph->ngayPhanHoi?->format('Y-m-d H:i:s'),
                    'nhanVien'    => $ph->nhanVien ? [
                        'id'     => (int) $ph->nhanVien->id,
                        'hoTen'  => (string) $ph->nhanVien->hoTen,
                        'chucVu' => (string) $ph->nhanVien->chucVu,
                    ] : null,
                ];
            })->values()->all(),
        ];
    }

    /**
     * Lấy danh sách các đợt lưu trú đủ điều kiện đánh giá của khách hàng đang đăng nhập (UC26).
     * Điều kiện:
     * - Thuộc tài khoản khách hàng hiện tại.
     * - Trạng thái lưu trú là 'Đã trả' (hoàn tất).
     * - Đơn đặt phòng tương ứng chưa có bất kỳ đánh giá nào (BR07.6).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function eligibleStays(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Khách hàng') {
            return $this->errorResponse('Bạn không có quyền truy cập chức năng này. Chức năng chỉ dành cho Khách hàng.', 403);
        }

        $customer = $user->khachHang;
        if (!$customer) {
            return $this->errorResponse('Tài khoản chưa có thông tin hồ sơ khách hàng.', 403);
        }

        // Tìm danh sách mã đặt phòng của khách hàng mà ĐÃ có đánh giá ở bất kỳ đợt lưu trú nào (BR07.6)
        $reviewedBookingIds = Dat_Phong::where('maKhachHang', $customer->id)
            ->whereHas('chiTietDatPhong.luuTru.danhGia')
            ->pluck('id')
            ->toArray();

        // Truy vấn các đợt lưu trú đã hoàn tất ('Đã trả') của khách hàng thuộc booking chưa có đánh giá
        $eligibleStays = Luu_Tru::where('trangThai', 'Đã trả')
            ->whereHas('chiTietDatPhong.datPhong', function ($q) use ($customer, $reviewedBookingIds) {
                $q->where('maKhachHang', $customer->id);
                if (!empty($reviewedBookingIds)) {
                    $q->whereNotIn('id', $reviewedBookingIds);
                }
            })
            ->with([
                'chiTietDatPhong.phong.loaiPhong',
                'chiTietDatPhong.datPhong',
            ])
            ->orderBy('id', 'desc')
            ->get();

        // Chỉ trả về dữ liệu tối thiểu cần thiết để khách hàng nhận diện đợt lưu trú/phòng
        $data = $eligibleStays->map(function ($stay) {
            $chiTiet = $stay->chiTietDatPhong;
            $phong = $chiTiet?->phong;
            $loaiPhong = $phong?->loaiPhong;
            $datPhong = $chiTiet?->datPhong;

            return [
                'maLuuTru'      => (int) $stay->id,
                'maDatPhong'    => (int) ($datPhong?->id ?? $chiTiet?->maDatPhong),
                'maPhong'       => (int) ($phong?->id ?? 0),
                'tenPhong'      => (string) ($phong?->tenPhong ?? ''),
                'tenLoaiPhong'  => (string) ($loaiPhong?->tenLoaiPhong ?? ''),
                'thoiGianNhan'  => $stay->thoiGianNhan?->format('Y-m-d H:i:s'),
                'thoiGianTra'   => $stay->thoiGianTra?->format('Y-m-d H:i:s'),
                'ngayNhanPhong' => $datPhong?->ngayNhanPhong?->format('Y-m-d H:i:s'),
                'ngayTraPhong'  => $datPhong?->ngayTraPhong?->format('Y-m-d H:i:s'),
            ];
        });

        return $this->successResponse(
            $data,
            'Truy vấn danh sách đợt lưu trú đủ điều kiện đánh giá thành công.',
            200
        );
    }

    /**
     * Gửi đánh giá cho một đợt lưu trú hợp lệ (UC26).
     * Ràng buộc:
     * - Chỉ vai trò Khách hàng được gửi.
     * - Đợt lưu trú phải thuộc khách hàng hiện tại và đã ở trạng thái 'Đã trả'.
     * - Mỗi đặt phòng chỉ được đánh giá 1 lần (BR07.6).
     * - Đánh giá là bất biến, không hỗ trợ sửa/xóa sau khi tạo.
     * - Dữ liệu bảo mật: Server tự gán maKhachHang và ngayDanhGia.
     *
     * @param Danh_GiaRequest $request
     * @return JsonResponse
     */
    public function store(Danh_GiaRequest $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Khách hàng') {
            return $this->errorResponse('Bạn không có quyền thực hiện đánh giá. Chức năng chỉ dành cho Khách hàng.', 403);
        }

        $customer = $user->khachHang;
        if (!$customer) {
            return $this->errorResponse('Tài khoản chưa có thông tin hồ sơ khách hàng.', 403);
        }

        $maLuuTru = (int) $request->input('maLuuTru');
        $diemDanhGia = (int) $request->input('diemDanhGia');
        $noiDung = $request->has('noiDung') && $request->input('noiDung') !== null
            ? trim((string) $request->input('noiDung'))
            : '';

        try {
            return DB::transaction(function () use ($maLuuTru, $diemDanhGia, $noiDung, $customer) {
                // 1. Tìm và khóa bản ghi đợt lưu trú (tránh thay đổi trạng thái đồng thời)
                $luuTru = Luu_Tru::with('chiTietDatPhong.datPhong')->lockForUpdate()->find($maLuuTru);
                if (!$luuTru || !$luuTru->chiTietDatPhong || !$luuTru->chiTietDatPhong->datPhong) {
                    return $this->errorResponse('Đợt lưu trú không tồn tại hoặc không hợp lệ.', 404);
                }

                $datPhong = $luuTru->chiTietDatPhong->datPhong;
                $bookingId = (int) $datPhong->id;

                // 2. Khóa booking bằng lockForUpdate để chống race condition đồng thời
                $lockedBooking = Dat_Phong::where('id', $bookingId)->lockForUpdate()->first();
                if (!$lockedBooking) {
                    return $this->errorResponse('Đơn đặt phòng liên quan không tồn tại.', 404);
                }

                // 3. Xác minh quyền sở hữu: booking phải thuộc về khách hàng đang đăng nhập (chính sách không lộ tài nguyên)
                if ((int) $lockedBooking->maKhachHang !== (int) $customer->id) {
                    return $this->errorResponse('Đợt lưu trú không thuộc quyền sở hữu của bạn.', 404);
                }

                // 4. Kiểm tra trạng thái hoàn tất lưu trú: luu_tru.trangThai phải là 'Đã trả'
                if ($luuTru->trangThai !== 'Đã trả') {
                    return $this->errorResponse('Đợt lưu trú chưa hoàn tất. Chỉ có thể đánh giá sau khi đã trả phòng.', 409);
                }

                // 5. Kiểm tra BR07.6: mỗi đặt phòng chỉ được đánh giá một lần
                $bookingStayIds = Luu_Tru::whereHas('chiTietDatPhong', function ($q) use ($bookingId) {
                    $q->where('maDatPhong', $bookingId);
                })->pluck('id');

                $hasExistingReview = Danh_Gia::whereIn('maLuuTru', $bookingStayIds)->exists();
                if ($hasExistingReview) {
                    return $this->errorResponse('Đơn đặt phòng này đã được gửi đánh giá trước đó.', 409);
                }

                // 6. Tạo đánh giá mới (server tự gán maKhachHang, ngayDanhGia)
                $danhGia = Danh_Gia::create([
                    'maKhachHang' => $customer->id,
                    'maLuuTru'    => $luuTru->id,
                    'diemDanhGia' => $diemDanhGia,
                    'noiDung'     => $noiDung,
                    'ngayDanhGia' => Carbon::now(),
                ]);

                return $this->successResponse(
                    $danhGia,
                    'Gửi đánh giá thành công. Cảm ơn bạn đã phản hồi!',
                    201
                );
            });
        } catch (\Throwable $e) {
            Log::error('Lỗi khi lưu đánh giá khách hàng (UC26): ' . $e->getMessage(), [
                'trace'    => $e->getTraceAsString(),
                'maLuuTru' => $maLuuTru,
            ]);

            return $this->errorResponse('Đã có lỗi xảy ra trong quá trình xử lý. Vui lòng thử lại sau.', 500);
        }
    }
}
