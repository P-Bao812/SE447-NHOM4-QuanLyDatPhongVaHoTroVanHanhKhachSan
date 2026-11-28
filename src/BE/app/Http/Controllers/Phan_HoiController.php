<?php

namespace App\Http\Controllers;

use App\Http\Requests\Phan_HoiRequest;
use App\Models\Danh_Gia;
use App\Models\Phan_Hoi;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Phan_HoiController extends Controller
{
    use ApiResponseTrait;

    /**
     * Quản lý gửi phản hồi cho một đánh giá của khách hàng (UC25).
     * Nghiệp vụ:
     * - Chỉ tài khoản Quản lý được phép gửi phản hồi (BR07.11).
     * - Server tự gán maNhanVien từ hồ sơ nhân viên của Quản lý và thời gian ngayPhanHoi.
     * - Mỗi lần gửi tạo bản ghi mới để bảo toàn lịch sử phản hồi, không ghi đè/xóa phản hồi cũ (BR07.12, BR07.14).
     * - Không cho phép sửa/xóa đánh giá gốc hoặc phản hồi đã gửi.
     *
     * @param Phan_HoiRequest $request
     * @param int|string|null $id
     * @return JsonResponse
     */
    public function store(Phan_HoiRequest $request, $id = null): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chức năng chỉ dành cho Quản lý.', 403);
        }

        $manager = $user->nhanVien;
        if (!$manager) {
            return $this->errorResponse('Tài khoản Quản lý chưa có thông tin hồ sơ nhân viên hợp lệ.', 403);
        }

        $maDanhGia = (int) ($id ?: $request->input('maDanhGia'));
        if ($maDanhGia <= 0) {
            return $this->errorResponse('Mã đánh giá không hợp lệ hoặc thiếu thông tin đánh giá.', 404);
        }

        // Kiểm tra đánh giá có tồn tại hay không
        $danhGia = Danh_Gia::find($maDanhGia);
        if (!$danhGia) {
            return $this->errorResponse('Đánh giá không tồn tại hoặc không tìm thấy.', 404);
        }

        $noiDung = trim((string) $request->input('noiDung'));

        try {
            return DB::transaction(function () use ($danhGia, $manager, $noiDung, $maDanhGia) {
                // Tạo bản ghi phản hồi mới (append-only)
                $phanHoi = Phan_Hoi::create([
                    'maDanhGia'   => $danhGia->id,
                    'maNhanVien'  => $manager->id,
                    'noiDung'     => $noiDung,
                    'ngayPhanHoi' => Carbon::now(),
                ]);

                $phanHoi->load('nhanVien');

                $responseData = [
                    'id'          => (int) $phanHoi->id,
                    'maDanhGia'   => (int) $phanHoi->maDanhGia,
                    'maNhanVien'  => (int) $phanHoi->maNhanVien,
                    'noiDung'     => (string) $phanHoi->noiDung,
                    'ngayPhanHoi' => $phanHoi->ngayPhanHoi?->format('Y-m-d H:i:s'),
                    'nhanVien'    => $phanHoi->nhanVien ? [
                        'id'     => (int) $phanHoi->nhanVien->id,
                        'hoTen'  => (string) $phanHoi->nhanVien->hoTen,
                        'chucVu' => (string) $phanHoi->nhanVien->chucVu,
                    ] : null,
                ];

                return $this->successResponse(
                    $responseData,
                    'Gửi phản hồi cho đánh giá thành công.',
                    201
                );
            });
        } catch (\Throwable $e) {
            Log::error('Lỗi khi lưu phản hồi đánh giá (UC25): ' . $e->getMessage(), [
                'trace'      => $e->getTraceAsString(),
                'maDanhGia'  => $maDanhGia,
                'maNhanVien' => $manager->id,
            ]);

            return $this->errorResponse('Đã có lỗi xảy ra trong quá trình lưu phản hồi. Vui lòng thử lại sau.', 500);
        }
    }
}
