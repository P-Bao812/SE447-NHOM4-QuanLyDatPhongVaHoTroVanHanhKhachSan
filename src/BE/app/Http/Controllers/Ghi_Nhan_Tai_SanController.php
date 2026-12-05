<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ghi_Nhan_Tai_SanRequest;
use App\Models\Chi_Tiet_Hoa_Don;
use App\Models\Ghi_Nhan_Tai_San;
use App\Models\Hoa_Don;
use App\Models\Luu_Tru;
use App\Models\Tai_San;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class Ghi_Nhan_Tai_SanController extends Controller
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
     * Lấy danh sách ghi nhận sự cố tài sản có lọc và phân trang (UC24).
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
            return $this->errorResponse('Bạn không có quyền truy cập danh sách sự cố tài sản.', 403);
        }

        $query = Ghi_Nhan_Tai_San::with([
            'taiSan.phong',
            'luuTru.chiTietDatPhong.phong',
            'luuTru.chiTietDatPhong.datPhong.khachHang',
        ]);

        if ($request->filled('maLuuTru')) {
            $query->where('maLuuTru', (int)$request->input('maLuuTru'));
        }

        if ($request->filled('maTaiSan')) {
            $query->where('maTaiSan', (int)$request->input('maTaiSan'));
        }

        if ($request->filled('maPhong')) {
            $maPhong = (int)$request->input('maPhong');
            $query->whereHas('taiSan', function ($q) use ($maPhong) {
                $q->where('maPhong', $maPhong);
            });
        }

        if ($request->filled('loaiPhatSinh')) {
            $query->where('loaiPhatSinh', $request->input('loaiPhatSinh'));
        }

        if ($request->filled('tuNgay')) {
            $query->where('thoiGian', '>=', Carbon::parse($request->input('tuNgay'))->startOfDay());
        }

        if ($request->filled('denNgay')) {
            $query->where('thoiGian', '<=', Carbon::parse($request->input('denNgay'))->endOfDay());
        }

        $perPage = (int)$request->input('per_page', 15);
        $paginator = $query->orderBy('id', 'desc')->paginate($perPage);

        return $this->successResponse($paginator->items(), 'Lấy danh sách sự cố tài sản thành công.', 200, [
            'current_page' => $paginator->currentPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'last_page'    => $paginator->lastPage(),
        ]);
    }

    /**
     * Ghi nhận sự cố hư hỏng/mất mát tài sản trong phòng lưu trú (UC24).
     *
     * @param Ghi_Nhan_Tai_SanRequest $request
     * @return JsonResponse
     */
    public function store(Ghi_Nhan_Tai_SanRequest $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        if (!in_array($user->vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'], true)) {
            return $this->errorResponse('Bạn không có quyền ghi nhận sự cố tài sản.', 403);
        }

        $maLuuTru = (int)$request->input('maLuuTru');
        $maTaiSan = (int)$request->input('maTaiSan');
        $loaiPhatSinh = (string)$request->input('loaiPhatSinh');
        $soTienBoiThuong = (int)$request->input('soTienBoiThuong');
        $ghiChu = (string)($request->input('ghiChu') ?? '');

        DB::beginTransaction();
        try {
            // 1. Pessimistic lock đợt lưu trú và lấy thông tin chi tiết phòng
            $luuTru = Luu_Tru::with('chiTietDatPhong.phong')
                ->where('id', $maLuuTru)
                ->lockForUpdate()
                ->first();

            if (!$luuTru) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy đợt lưu trú.', 404);
            }

            // 2. Kiểm tra trạng thái lưu trú
            if (!in_array($luuTru->trangThai, self::ACTIVE_STAY_STATUSES, true)) {
                DB::rollBack();
                return $this->errorResponse('Đợt lưu trú đã kết thúc hoặc không còn hoạt động, không thể ghi nhận sự cố tài sản.', 409);
            }

            // 3. Khóa và kiểm tra tài sản
            $taiSan = Tai_San::where('id', $maTaiSan)->lockForUpdate()->first();
            if (!$taiSan) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy tài sản yêu cầu.', 404);
            }

            // 4. Kiểm tra tài sản có thuộc đúng phòng của đợt lưu trú không
            $maPhongLuuTru = $luuTru->chiTietDatPhong?->maPhong;
            if ((int)$taiSan->maPhong !== (int)$maPhongLuuTru) {
                DB::rollBack();
                return $this->errorResponse('Tài sản không thuộc phòng của đợt lưu trú này.', 409);
            }

            // 5. Khóa và kiểm tra hóa đơn liên kết của đợt lưu trú
            $hoaDon = Hoa_Don::where('maLuuTru', $maLuuTru)->lockForUpdate()->first();
            if (!$hoaDon) {
                DB::rollBack();
                return $this->errorResponse('Chưa tìm thấy hóa đơn cho đợt lưu trú này.', 409);
            }

            if ($hoaDon->trangThai === 'Đã thanh toán') {
                DB::rollBack();
                return $this->errorResponse('Hóa đơn của đợt lưu trú đã thanh toán, không thể ghi nhận thêm chi phí bồi thường.', 409);
            }

            $now = Carbon::now();

            // 6. Tạo bản ghi ghi nhận sự cố tài sản
            $ghiNhan = Ghi_Nhan_Tai_San::create([
                'maLuuTru'        => $luuTru->id,
                'maTaiSan'        => $taiSan->id,
                'loaiPhatSinh'    => $loaiPhatSinh,
                'thoiGian'        => $now,
                'soTienBoiThuong' => $soTienBoiThuong,
                'ghiChu'          => $ghiChu,
            ]);

            // 7. Nếu có số tiền bồi thường > 0 thì cộng vào hóa đơn
            if ($soTienBoiThuong > 0) {
                Chi_Tiet_Hoa_Don::create([
                    'maHoaDon'  => $hoaDon->id,
                    'noiDung'   => "Bồi thường tài sản: {$taiSan->tenTaiSan} ({$loaiPhatSinh})",
                    'soLuong'   => 1,
                    'donGia'    => $soTienBoiThuong,
                    'thanhTien' => $soTienBoiThuong,
                ]);

                $hoaDon->tongTien = (int)$hoaDon->tongTien + $soTienBoiThuong;
                $hoaDon->save();
            }

            // 8. Cập nhật tình trạng tài sản tương ứng
            $taiSan->tinhTrang = $loaiPhatSinh;
            $taiSan->save();

            DB::commit();

            return $this->successResponse([
                'id'              => $ghiNhan->id,
                'maLuuTru'        => $ghiNhan->maLuuTru,
                'maTaiSan'        => $ghiNhan->maTaiSan,
                'tenTaiSan'       => $taiSan->tenTaiSan,
                'loaiPhatSinh'    => $ghiNhan->loaiPhatSinh,
                'thoiGian'        => $ghiNhan->thoiGian->toDateTimeString(),
                'soTienBoiThuong' => $ghiNhan->soTienBoiThuong,
                'ghiChu'          => $ghiNhan->ghiChu,
                'maHoaDon'        => $hoaDon->id,
                'tongTienHoaDon'  => $hoaDon->tongTien,
            ], 'Ghi nhận sự cố tài sản thành công.', 201);

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi ghi nhận sự cố tài sản: ' . $e->getMessage(), [
                'exception' => $e,
                'payload'   => $request->all(),
            ]);

            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi ghi nhận sự cố tài sản. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Xem chi tiết một bản ghi sự cố tài sản.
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
            return $this->errorResponse('Bạn không có quyền xem chi tiết sự cố tài sản.', 403);
        }

        $ghiNhan = Ghi_Nhan_Tai_San::with([
            'taiSan.phong',
            'luuTru.chiTietDatPhong.phong',
            'luuTru.chiTietDatPhong.datPhong.khachHang',
        ])->find($id);

        if (!$ghiNhan) {
            return $this->errorResponse('Không tìm thấy bản ghi sự cố tài sản.', 404);
        }

        return $this->successResponse($ghiNhan, 'Lấy chi tiết sự cố tài sản thành công.', 200);
    }
}
