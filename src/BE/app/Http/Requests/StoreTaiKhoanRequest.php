<?php

namespace App\Http\Requests;

use App\Models\Khach_Hang;
use App\Models\Nhan_Vien;
use App\Models\Tai_Khoan;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreTaiKhoanRequest extends FormRequest
{
    /**
     * Xác định quyền truy cập của người dùng.
     * Chỉ tài khoản có vai trò 'Quản lý' mới có quyền tạo tài khoản người dùng (UC11).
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
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được tạo tài khoản.',
        ], 403));
    }

    /**
     * Các quy tắc xác thực dữ liệu đầu vào khi tạo tài khoản.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tenDangNhap' => 'required|string|min:3|max:255|unique:tai_khoan,tenDangNhap',
            'password'    => 'required|string|min:6|max:255',
            'vaiTro'      => 'required|string|in:Quản lý,Lễ tân,Buồng phòng,Khách hàng',
            'hoTen'       => 'required|string|max:100',
            'soDienThoai' => 'required|string|max:20',
            'cccd'        => 'nullable|string|max:20',
            'email'       => 'nullable|string|email|max:100',
            'diaChi'      => 'nullable|string|max:255',
            'ngaySinh'    => 'nullable|string|max:255',
            'trangThai'   => 'nullable|string|in:Hoạt động,Khóa',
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
            'tenDangNhap.required' => 'Tên đăng nhập không được để trống.',
            'tenDangNhap.string'   => 'Tên đăng nhập phải là chuỗi ký tự.',
            'tenDangNhap.min'      => 'Tên đăng nhập phải có ít nhất 3 ký tự.',
            'tenDangNhap.max'      => 'Tên đăng nhập không được vượt quá 255 ký tự.',
            'tenDangNhap.unique'   => 'Tên đăng nhập đã tồn tại trong hệ thống.',
            'password.required'    => 'Mật khẩu không được để trống.',
            'password.string'      => 'Mật khẩu phải là chuỗi ký tự.',
            'password.min'         => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.max'         => 'Mật khẩu không được vượt quá 255 ký tự.',
            'vaiTro.required'      => 'Vai trò người dùng không được để trống.',
            'vaiTro.in'            => 'Vai trò không hợp lệ. Chỉ chấp nhận: Quản lý, Lễ tân, Buồng phòng, Khách hàng.',
            'hoTen.required'       => 'Họ và tên không được để trống.',
            'hoTen.max'            => 'Họ và tên không được vượt quá 100 ký tự.',
            'soDienThoai.required' => 'Số điện thoại không được để trống.',
            'soDienThoai.max'      => 'Số điện thoại không được vượt quá 20 ký tự.',
            'email.email'          => 'Địa chỉ email không đúng định dạng.',
            'email.max'            => 'Địa chỉ email không được vượt quá 100 ký tự.',
            'cccd.max'             => 'Số CCCD không được vượt quá 20 ký tự.',
            'diaChi.max'           => 'Địa chỉ không được vượt quá 255 ký tự.',
            'trangThai.in'         => 'Trạng thái tài khoản không hợp lệ. Chỉ chấp nhận: Hoạt động, Khóa.',
        ];
    }

    /**
     * Xác thực nghiệp vụ bổ sung theo từng loại vai trò.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $vaiTro = $this->input('vaiTro');
            $email = trim($this->input('email', '') ?? '');
            $soDienThoai = trim($this->input('soDienThoai', '') ?? '');
            $cccd = trim($this->input('cccd', '') ?? '');

            if ($vaiTro === 'Khách hàng') {
                // Email là bắt buộc đối với Khách hàng
                if (empty($email)) {
                    $validator->errors()->add('email', 'Email là bắt buộc đối với tài khoản Khách hàng.');
                } elseif (Khach_Hang::where('email', $email)->exists()) {
                    $validator->errors()->add('email', 'Email đã tồn tại trong hệ thống.');
                }

                // Kiểm tra trùng CCCD nếu có cung cấp
                $effectiveCccd = !empty($cccd) ? $cccd : $soDienThoai;
                if (Khach_Hang::where('cccd', $effectiveCccd)->exists()) {
                    $validator->errors()->add('cccd', 'Số CCCD đã tồn tại trong hệ thống hồ sơ khách hàng.');
                }
            } else {
                // Đối với nhân viên (Quản lý, Lễ tân, Buồng phòng)
                $effectiveCccd = !empty($cccd) ? $cccd : $soDienThoai;
                if (Nhan_Vien::where('cccd', $effectiveCccd)->exists()) {
                    $validator->errors()->add('cccd', 'Số CCCD đã tồn tại trong hệ thống hồ sơ nhân viên.');
                }

                if (strlen($soDienThoai) > 15) {
                    $validator->errors()->add('soDienThoai', 'Số điện thoại nhân viên không được vượt quá 15 ký tự theo quy định CSDL.');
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
