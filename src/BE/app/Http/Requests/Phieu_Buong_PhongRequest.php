<?php

namespace App\Http\Requests;

use App\Models\Phieu_Buong_Phong;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Phieu_Buong_PhongRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng gửi yêu cầu.
     * Chỉ nhân viên Buồng phòng mới có quyền cập nhật tiến độ công việc (UC10 / UC18).
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        return $user->vaiTro === 'Buồng phòng';
    }

    /**
     * Phản hồi lỗi 403 Forbidden chuẩn khi không có quyền.
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'Chỉ nhân viên buồng phòng được phân công mới có quyền cập nhật tiến độ công việc.',
        ], 403));
    }

    /**
     * Các quy tắc validation cho việc cập nhật phiếu buồng phòng.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'trangThai'           => 'required|string|in:Đang làm,Đang dọn phòng,Đang dọn dẹp,Hoàn thành,Đã hoàn thành,Báo hỏng,Cần bảo trì,Bảo trì',
            'ghiChu'              => 'nullable|string|max:100',
            'trangThaiHienTai'    => 'nullable|string',
            'chiTiet'             => 'nullable|array',
            'chiTiet.*.id'        => 'required_with:chiTiet|integer|exists:chi_tiet_buong_phong,id',
            'chiTiet.*.trangThai' => 'nullable|string|max:20',
            'chiTiet.*.ghiChu'    => 'nullable|string|max:100',
        ];
    }

    /**
     * Thông báo lỗi Tiếng Việt có dấu theo quy chuẩn dự án.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'trangThai.required'          => 'Trạng thái công việc không được để trống.',
            'trangThai.in'                => 'Trạng thái công việc không hợp lệ.',
            'ghiChu.string'               => 'Ghi chú hoặc báo cáo tình trạng phòng phải là chuỗi ký tự.',
            'ghiChu.max'                  => 'Ghi chú hoặc báo cáo sự cố không được vượt quá 100 ký tự.',
            'chiTiet.array'               => 'Danh sách hạng mục công việc chi tiết phải là mảng dữ liệu.',
            'chiTiet.*.id.required_with'  => 'Mã hạng mục công việc chi tiết là bắt buộc khi cập nhật chi tiết.',
            'chiTiet.*.id.exists'         => 'Hạng mục công việc chi tiết không tồn tại trong hệ thống.',
            'chiTiet.*.trangThai.max'     => 'Trạng thái hạng mục chi tiết không vượt quá 20 ký tự.',
            'chiTiet.*.ghiChu.max'        => 'Ghi chú hạng mục chi tiết không vượt quá 100 ký tự.',
        ];
    }

    /**
     * Kiểm tra bổ sung nghiệp vụ và xung đột dữ liệu.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();
            if (!$user) {
                return;
            }

            $ticketId = $this->route('id');
            $phieu = Phieu_Buong_Phong::with('phong')->find($ticketId);

            if (!$phieu) {
                // Không tìm thấy phiếu sẽ để Controller phản hồi 404
                return;
            }

            // Kiểm tra phân công nhân viên: Chỉ nhân viên được phân công mới được cập nhật
            $nhanVien = $user->relationLoaded('nhanVien') ? $user->nhanVien : $user->nhanVien()->first();
            if (!$nhanVien || (int) $phieu->maNhanVien !== (int) $nhanVien->id) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'status'  => 403,
                    'message' => 'Bạn không được phân công xử lý phiếu buồng phòng này.',
                ], 403));
            }

            $trangThai = $this->input('trangThai');
            $ghiChu = trim($this->input('ghiChu', '') ?? '');

            // Bắt buộc nhập mô tả sự cố khi chọn trạng thái Báo hỏng / Cần bảo trì (BR & UC10 luồng 5a)
            if (in_array($trangThai, ['Báo hỏng', 'Cần bảo trì', 'Bảo trì'], true) && empty($ghiChu)) {
                $validator->errors()->add('ghiChu', 'Vui lòng nhập mô tả sự cố hoặc lý do cần bảo trì phòng.');
            }

            // Kiểm soát xung đột trạng thái (Optimistic concurrency check - 409 Conflict)
            if ($this->filled('trangThaiHienTai') && $phieu->trangThai !== $this->input('trangThaiHienTai')) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'status'  => 409,
                    'message' => 'Trạng thái công việc buồng phòng đã bị thay đổi bởi người khác.',
                    'data'    => [
                        'id'             => $phieu->id,
                        'trangThai'      => $phieu->trangThai,
                        'trangThaiPhong' => $phieu->phong ? $phieu->phong->trangThai : null,
                    ],
                ], 409));
            }

            // Chặn chuyển ngược từ 'Hoàn thành' về 'Đang làm'
            if ($phieu->trangThai === 'Hoàn thành' && in_array($trangThai, ['Đang làm', 'Đang dọn phòng', 'Đang dọn dẹp'], true)) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'status'  => 409,
                    'message' => 'Phiếu buồng phòng đã hoàn thành, không thể chuyển lại trạng thái đang dọn dẹp.',
                    'data'    => [
                        'id'             => $phieu->id,
                        'trangThai'      => $phieu->trangThai,
                        'trangThaiPhong' => $phieu->phong ? $phieu->phong->trangThai : null,
                    ],
                ], 409));
            }
        });
    }

    /**
     * Xử lý khi xác thực dữ liệu thất bại, luôn trả về JSON chuẩn 422.
     *
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 422,
            'message' => 'Dữ liệu gửi lên không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
