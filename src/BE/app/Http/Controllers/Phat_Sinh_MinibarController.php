<?php

namespace App\Http\Controllers;

use App\Http\Requests\Phat_Sinh_MinibarRequest;
use App\Models\Chi_Tiet_Hoa_Don;
use App\Models\Hoa_Don;
use App\Models\Luu_Tru;
use App\Models\Phat_Sinh_Minibar;
use App\Models\San_Pham_Minibar;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class Phat_Sinh_MinibarController extends Controller
{
    use ApiResponseTrait;

    /**
     * Danh sách trạng thái hợp lệ của đợt lưu trú đang hoạt động.
     *
     * @var list<string>
     */
    protected const ACTIVE_STAY_STATUSES = [
        'Đang ở',
        'Đang lưu trú',
        'Đang hoạt động',
        'Nhận phòng',
        'Checked-in',
    ];

    /**
     * Danh sách trạng thái ngưng hoạt động của sản phẩm minibar.
     *
     * @var list<string>
     */
    protected const INACTIVE_PRODUCT_STATUSES = [
        'Ngừng kinh doanh',
        'Ngừng cung cấp',
        'Hết hàng',
        'Tạm ngừng',
    ];

    /**
     * Lấy danh sách các đợt lưu trú đang hoạt động phục vụ ghi nhận minibar & tài sản (UC24).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function activeStays(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        if (!in_array($user->vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'], true)) {
            return $this->errorResponse('Bạn không có quyền truy cập danh sách lưu trú.', 403);
        }

        $query = Luu_Tru::with([
            'chiTietDatPhong.phong.loaiPhong',
            'chiTietDatPhong.phong.taiSans',
            'chiTietDatPhong.datPhong.khachHang',
            'hoaDon',
        ])->whereIn('trangThai', self::ACTIVE_STAY_STATUSES);

        $stays = $query->orderBy('id', 'desc')->get()->map(function ($item) {
            $phong = $item->chiTietDatPhong?->phong;
            $loaiPhong = $phong?->loaiPhong;
            $datPhong = $item->chiTietDatPhong?->datPhong;
            $khachHang = $datPhong?->khachHang;
            $hoaDon = $item->hoaDon;

            return [
                'id'           => $item->id,
                'maChiTiet'    => $item->maChiTiet,
                'thoiGianNhan' => $item->thoiGianNhan,
                'thoiGianTra'  => $item->thoiGianTra,
                'trangThai'    => $item->trangThai,
                'phong'        => $phong ? [
                    'id'       => $phong->id,
                    'tenPhong' => $phong->tenPhong ?? "Phòng {$phong->id}",
                    'tang'     => $phong->tang,
                    'trangThai'=> $phong->trangThai,
                    'loaiPhong'=> $loaiPhong ? [
                        'id'      => $loaiPhong->id,
                        'tenLoai' => $loaiPhong->tenLoai,
                    ] : null,
                    'taiSans'  => $phong->taiSans,
                ] : null,
                'khachHang'    => $khachHang ? [
                    'id'          => $khachHang->id,
                    'hoTen'       => $khachHang->hoTen,
                    'soDienThoai' => $khachHang->soDienThoai,
                ] : null,
                'hoaDon'       => $hoaDon ? [
                    'id'        => $hoaDon->id,
                    'tongTien'  => $hoaDon->tongTien,
                    'trangThai' => $hoaDon->trangThai,
                ] : null,
            ];
        });

        return $this->successResponse($stays, 'Lấy danh sách đợt lưu trú đang hoạt động thành công.', 200);
    }

    /**
     * Lấy danh sách phát sinh minibar có lọc và phân trang (UC24).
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

        if (!in_array($user->vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'], true)) {
            return $this->errorResponse('Bạn không có quyền truy cập lịch sử phát sinh minibar.', 403);
        }

        $query = Phat_Sinh_Minibar::with([
            'sanPham',
            'luuTru.chiTietDatPhong.phong',
            'luuTru.chiTietDatPhong.datPhong.khachHang',
        ]);

        if ($request->filled('maLuuTru')) {
            $query->where('maLuuTru', (int)$request->input('maLuuTru'));
        }

        if ($request->filled('maSanPham')) {
            $query->where('maSanPham', (int)$request->input('maSanPham'));
        }

        if ($request->filled('tuNgay')) {
            $query->where('thoiGian', '>=', Carbon::parse($request->input('tuNgay'))->startOfDay());
        }

        if ($request->filled('denNgay')) {
            $query->where('thoiGian', '<=', Carbon::parse($request->input('denNgay'))->endOfDay());
        }

        $perPage = (int)$request->input('per_page', 15);
        $paginator = $query->orderBy('id', 'desc')->paginate($perPage);

        return $this->successResponse($paginator->items(), 'Lấy danh sách phát sinh minibar thành công.', 200, [
            'current_page' => $paginator->currentPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'last_page'    => $paginator->lastPage(),
        ]);
    }

    /**
     * Ghi nhận các sản phẩm minibar khách đã dùng trong đợt lưu trú (UC24).
     *
     * @param Phat_Sinh_MinibarRequest $request
     * @return JsonResponse
     */
    public function store(Phat_Sinh_MinibarRequest $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        if (!in_array($user->vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'], true)) {
            return $this->errorResponse('Bạn không có quyền ghi nhận sử dụng minibar.', 403);
        }

        $maLuuTru = (int)$request->input('maLuuTru');
        $danhSachSanPham = $request->input('danhSachSanPham', []);

        DB::beginTransaction();
        try {
            // 1. Pessimistic lock đợt lưu trú
            $luuTru = Luu_Tru::where('id', $maLuuTru)->lockForUpdate()->first();
            if (!$luuTru) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy đợt lưu trú.', 404);
            }

            // 2. Kiểm tra trạng thái lưu trú
            if (!in_array($luuTru->trangThai, self::ACTIVE_STAY_STATUSES, true)) {
                DB::rollBack();
                return $this->errorResponse('Đợt lưu trú đã kết thúc hoặc không còn hoạt động, không thể ghi nhận minibar.', 409);
            }

            // 3. Khóa và kiểm tra hóa đơn liên kết của đợt lưu trú
            $hoaDon = Hoa_Don::where('maLuuTru', $maLuuTru)->lockForUpdate()->first();
            if (!$hoaDon) {
                DB::rollBack();
                return $this->errorResponse('Chưa tìm thấy hóa đơn cho đợt lưu trú này.', 409);
            }

            if ($hoaDon->trangThai === 'Đã thanh toán') {
                DB::rollBack();
                return $this->errorResponse('Hóa đơn của đợt lưu trú đã thanh toán, không thể ghi nhận thêm chi phí.', 409);
            }

            $tongPhatSinh = 0;
            $danhSachPhatSinh = [];
            $now = Carbon::now();

            // 4. Lặp qua danh sách sản phẩm để snapshot giá và tạo dòng chi tiết
            foreach ($danhSachSanPham as $item) {
                $maSanPham = (int)$item['maSanPham'];
                $soLuong = (int)$item['soLuong'];

                $sanPham = San_Pham_Minibar::where('id', $maSanPham)->lockForUpdate()->first();
                if (!$sanPham) {
                    DB::rollBack();
                    return $this->errorResponse("Không tìm thấy sản phẩm minibar có mã {$maSanPham}.", 404);
                }

                if (in_array($sanPham->trangThai, self::INACTIVE_PRODUCT_STATUSES, true)) {
                    DB::rollBack();
                    return $this->errorResponse("Sản phẩm '{$sanPham->tenSanPham}' đã ngừng kinh doanh.", 409);
                }

                // Snapshot đơn giá cố định tại thời điểm ghi nhận (BR01.8, BR04.5)
                $donGiaApDung = (int)$sanPham->donGia;
                $thanhTien = $soLuong * $donGiaApDung;

                // Tạo bản ghi lịch sử tiêu thụ minibar
                $phatSinh = Phat_Sinh_Minibar::create([
                    'maLuuTru'     => $luuTru->id,
                    'maSanPham'    => $sanPham->id,
                    'soLuong'      => $soLuong,
                    'donGiaApDung' => $donGiaApDung,
                    'thoiGian'     => $now,
                ]);

                // Tạo dòng chi tiết trong hóa đơn tương ứng
                Chi_Tiet_Hoa_Don::create([
                    'maHoaDon'  => $hoaDon->id,
                    'noiDung'   => "Minibar: {$sanPham->tenSanPham} (x{$soLuong})",
                    'soLuong'   => $soLuong,
                    'donGia'    => $donGiaApDung,
                    'thanhTien' => $thanhTien,
                ]);

                $tongPhatSinh += $thanhTien;
                $danhSachPhatSinh[] = [
                    'id'           => $phatSinh->id,
                    'maSanPham'    => $sanPham->id,
                    'tenSanPham'   => $sanPham->tenSanPham,
                    'donViTinh'    => $sanPham->donViTinh,
                    'soLuong'      => $soLuong,
                    'donGiaApDung' => $donGiaApDung,
                    'thanhTien'    => $thanhTien,
                    'thoiGian'     => $now->toDateTimeString(),
                ];
            }

            // 5. Cập nhật tổng tiền hóa đơn nguyên tử
            $hoaDon->tongTien = (int)$hoaDon->tongTien + $tongPhatSinh;
            $hoaDon->save();

            DB::commit();

            return $this->successResponse([
                'maLuuTru'         => $luuTru->id,
                'maHoaDon'         => $hoaDon->id,
                'tongPhatSinh'     => $tongPhatSinh,
                'tongTienHoaDon'   => $hoaDon->tongTien,
                'danhSachPhatSinh' => $danhSachPhatSinh,
            ], 'Ghi nhận sử dụng sản phẩm minibar thành công.', 200);

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi ghi nhận minibar: ' . $e->getMessage(), [
                'exception' => $e,
                'payload'   => $request->all(),
            ]);

            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi ghi nhận minibar. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Xem chi tiết một bản ghi phát sinh minibar.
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

        if (!in_array($user->vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'], true)) {
            return $this->errorResponse('Bạn không có quyền xem chi tiết phát sinh minibar.', 403);
        }

        $phatSinh = Phat_Sinh_Minibar::with([
            'sanPham',
            'luuTru.chiTietDatPhong.phong',
            'luuTru.chiTietDatPhong.datPhong.khachHang',
        ])->find($id);

        if (!$phatSinh) {
            return $this->errorResponse('Không tìm thấy bản ghi phát sinh minibar.', 404);
        }

        return $this->successResponse($phatSinh, 'Lấy chi tiết phát sinh minibar thành công.', 200);
    }
}
