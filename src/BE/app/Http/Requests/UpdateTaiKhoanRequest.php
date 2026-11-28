<?php

namespace App\Http\Requests;

use App\Models\Khach_Hang;
use App\Models\Nhan_Vien;
use App\Models\Tai_Khoan;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateTaiKhoanRequest extends FormRequest
{
    /**
     * Xác định quyền truy cập của người dùng.
     * Chỉ tài khoản có vai trò 'Quản lý' mới có quyền cập nhật tài khoản (UC11).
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
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được cập nhật tài khoản.',
        ], 403));
    }

    /**
     * Các quy tắc xác thực dữ liệu đầu vào khi cập nhật tài khoản.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'password'    => 'nullable|string|min:6|max:255',
            'vaiTro'      => 'nullable|string|in:Quản lý,Lễ tân,Buồng phòng,Khách hàng',
            'hoTen'       => 'nullable|string|max:100',
            'soDienThoai' => 'nullable|string|max:20',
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
            'password.string'      => 'Mật khẩu phải là chuỗi ký tự.',
            'password.min'         => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.max'         => 'Mật khẩu không được vượt quá 255 ký tự.',
            'vaiTro.in'            => 'Vai trò không hợp lệ. Chỉ chấp nhận: Quản lý, Lễ tân, Buồng phòng, Khách hàng.',
            'hoTen.max'            => 'Họ và tên không được vượt quá 100 ký tự.',
            'soDienThoai.max'      => 'Số điện thoại không được vượt quá 20 ký tự.',
            'email.email'          => 'Địa chỉ email không đúng định dạng.',
            'email.max'            => 'Địa chỉ email không được vượt quá 100 ký tự.',
            'cccd.max'             => 'Số CCCD không được vượt quá 20 ký tự.',
            'diaChi.max'           => 'Địa chỉ không được vượt quá 255 ký tự.',
            'trangThai.in'         => 'Trạng thái tài khoản không hợp lệ. Chỉ chấp nhận: Hoạt động, Khóa.',
        ];
    }

    /**
     * Kiểm tra bổ sung nghiệp vụ (kiểm tra tự khóa, trùng lặp hồ sơ liên kết).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();
            $accountId = (int) $this->route('id');

            // 1. Kiểm tra không được tự khóa chính mình (BR08.12, UC11 Flow 7c)
            $trangThai = $this->input('trangThai');
            if ($trangThai === 'Khóa' && $user && (int) $user->id === $accountId) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'status'  => 409,
                    'message' => 'Bạn không thể tự khóa chính tài khoản của mình.',
                ], 409));
            }

            // 2. Kiểm tra trùng lặp email đối với khách hàng khác
            if ($this->filled('email')) {
                $email = trim($this->input('email'));
                $exists = Khach_Hang::where('email', $email)
                    ->where('maTaiKhoan', '!=', $accountId)
                    ->exists();
                if ($exists) {
                    $validator->errors()->add('email', 'Email đã được sử dụng bởi một tài khoản khác.');
                }
            }

            // 3. Kiểm tra trùng lặp CCCD đối với tài khoản khác
            if ($this->filled('cccd')) {
                $cccd = trim($this->input('cccd'));
                $existsKhachHang = Khach_Hang::where('cccd', $cccd)
                    ->where('maTaiKhoan', '!=', $accountId)
                    ->exists();
                $existsNhanVien = Nhan_Vien::where('cccd', $cccd)
                    ->where('maTaiKhoan', '!=', $accountId)
                    ->exists();
                if ($existsKhachHang || $existsNhanVien) {
                    $validator->errors()->add('cccd', 'Số CCCD đã tồn tại trong hệ thống.');
                }
            }

            // 4. Kiểm tra giới hạn số điện thoại nhân viên
            if ($this->filled('soDienThoai')) {
                $soDienThoai = trim($this->input('soDienThoai'));
                $account = Tai_Khoan::with('nhanVien')->find($accountId);
                if ($account && $account->nhanVien && strlen($soDienThoai) > 15) {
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
