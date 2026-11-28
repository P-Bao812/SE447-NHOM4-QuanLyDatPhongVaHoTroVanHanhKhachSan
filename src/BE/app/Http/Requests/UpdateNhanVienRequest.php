<?php

namespace App\Http\Requests;

use App\Models\Nhan_Vien;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateNhanVienRequest extends FormRequest
{
    /**
     * Xác định quyền truy cập của người dùng.
     * Chỉ tài khoản có vai trò 'Quản lý' mới có quyền cập nhật hồ sơ nhân viên (UC21).
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        return $user->vaiTro === 'Quản lý';
    }

    /**
     * Phản hồi lỗi 403 Forbidden chuẩn khi không có quyền Quản lý.
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được cập nhật hồ sơ nhân viên.',
        ], 403));
    }

    /**
     * Các quy tắc xác thực dữ liệu đầu vào khi cập nhật nhân viên.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employeeId = $this->route('id');

        return [
            'hoTen'       => 'nullable|string|max:100',
            'ngaySinh'    => 'nullable|date_format:Y-m-d',
            'cccd'        => 'nullable|string|max:20|unique:nhan_vien,cccd,' . $employeeId,
            'soDienThoai' => 'nullable|string|max:15|unique:nhan_vien,soDienThoai,' . $employeeId,
            'chucVu'      => 'nullable|string|in:Quản lý,Lễ tân,Buồng phòng',
            'trangThai'   => 'nullable|string|in:Đang làm,Thử việc,Đã nghỉ việc',
            'password'    => 'nullable|string|min:6|max:255',
        ];
    }

    /**
     * Thông báo lỗi Tiếng Việt có dấu thân thiện.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hoTen.string'            => 'Họ và tên nhân viên phải là chuỗi ký tự.',
            'hoTen.max'               => 'Họ và tên nhân viên không được vượt quá 100 ký tự.',
            'ngaySinh.date_format'    => 'Ngày sinh không đúng định dạng YYYY-MM-DD.',
            'cccd.string'             => 'Số CCCD phải là chuỗi ký tự.',
            'cccd.max'                => 'Số CCCD không được vượt quá 20 ký tự.',
            'cccd.unique'             => 'Số CCCD đã tồn tại trong hệ thống hồ sơ nhân viên.',
            'soDienThoai.string'      => 'Số điện thoại phải là chuỗi ký tự.',
            'soDienThoai.max'         => 'Số điện thoại không được vượt quá 15 ký tự.',
            'soDienThoai.unique'      => 'Số điện thoại đã tồn tại trong hệ thống hồ sơ nhân viên.',
            'chucVu.in'               => 'Chức vụ không hợp lệ. Chỉ chấp nhận: Quản lý, Lễ tân, Buồng phòng.',
            'trangThai.in'            => 'Trạng thái làm việc không hợp lệ. Chỉ chấp nhận: Đang làm, Thử việc, Đã nghỉ việc.',
            'password.string'         => 'Mật khẩu phải là chuỗi ký tự.',
            'password.min'            => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.max'            => 'Mật khẩu không được vượt quá 255 ký tự.',
        ];
    }

    /**
     * Xác thực nghiệp vụ bổ sung (kiểm tra tự chuyển trạng thái nghỉ việc, tự hạ quyền, định dạng CCCD/SĐT).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();
            $employeeId = $this->route('id');
            $nhanVien = Nhan_Vien::find($employeeId);

            if ($nhanVien && $user && (int) $nhanVien->maTaiKhoan === (int) $user->id) {
                // 1. Chặn Quản lý tự chuyển bản thân sang trạng thái nghỉ việc (BR08.12, BR08.17)
                if ($this->input('trangThai') === 'Đã nghỉ việc') {
                    throw new HttpResponseException(response()->json([
                        'success' => false,
                        'status'  => 409,
                        'message' => 'Bạn không thể tự chuyển trạng thái nghỉ việc cho chính mình.',
                    ], 409));
                }

                // 2. Chặn Quản lý tự hạ quyền của chính mình (BR08.15)
                if ($this->filled('chucVu') && $this->input('chucVu') !== 'Quản lý') {
                    throw new HttpResponseException(response()->json([
                        'success' => false,
                        'status'  => 409,
                        'message' => 'Bạn không thể tự hạ quyền quản lý của chính mình.',
                    ], 409));
                }
            }

            // 3. Kiểm tra định dạng số điện thoại nếu có truyền
            if ($this->filled('soDienThoai')) {
                $soDienThoai = trim($this->input('soDienThoai'));
                if (!empty($soDienThoai) && !preg_match('/^[0-9+]{9,15}$/', $soDienThoai)) {
                    $validator->errors()->add('soDienThoai', 'Số điện thoại không đúng định dạng (chỉ gồm số từ 9 đến 15 ký tự).');
                }
            }

            // 4. Kiểm tra định dạng CCCD nếu có truyền
            if ($this->filled('cccd')) {
                $cccd = trim($this->input('cccd'));
                if (!empty($cccd) && !preg_match('/^[0-9]{9,20}$/', $cccd)) {
                    $validator->errors()->add('cccd', 'Số CCCD không đúng định dạng (chỉ gồm các chữ số).');
                }
            }
        });
    }

    /**
     * Xử lý lỗi validation dữ liệu đầu vào chuẩn 422.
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
