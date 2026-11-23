<?php

namespace App\Http\Requests;

use App\Models\Khach_Hang;
use App\Models\Nhan_Vien;
use App\Models\Tai_Khoan;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreNhanVienRequest extends FormRequest
{
    /**
     * Xác định quyền truy cập của người dùng.
     * Chỉ tài khoản có vai trò 'Quản lý' mới có quyền tạo hồ sơ nhân viên (UC21).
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
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được tạo hồ sơ nhân viên.',
        ], 403));
    }

    /**
     * Các quy tắc xác thực dữ liệu đầu vào khi tạo nhân viên.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'hoTen'       => 'required|string|max:100',
            'ngaySinh'    => 'required|date_format:Y-m-d',
            'cccd'        => 'required|string|max:20|unique:nhan_vien,cccd',
            'soDienThoai' => 'required|string|max:15|unique:nhan_vien,soDienThoai',
            'chucVu'      => 'required|string|in:Quản lý,Lễ tân,Buồng phòng',
            'trangThai'   => 'nullable|string|in:Đang làm,Thử việc,Đã nghỉ việc',
            'maTaiKhoan'  => 'nullable|integer|exists:tai_khoan,id',
        ];

        // Nếu không cung cấp maTaiKhoan thì bắt buộc phải có thông tin tài khoản để tạo đồng thời
        if (!$this->filled('maTaiKhoan')) {
            $rules['tenDangNhap'] = 'required|string|min:3|max:255|unique:tai_khoan,tenDangNhap';
            $rules['password']    = 'required|string|min:6|max:255';
        }

        return $rules;
    }

    /**
     * Thông báo lỗi Tiếng Việt có dấu thân thiện.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hoTen.required'          => 'Họ và tên nhân viên không được để trống.',
            'hoTen.string'            => 'Họ và tên nhân viên phải là chuỗi ký tự.',
            'hoTen.max'               => 'Họ và tên nhân viên không được vượt quá 100 ký tự.',
            'ngaySinh.required'       => 'Ngày sinh không được để trống.',
            'ngaySinh.date_format'    => 'Ngày sinh không đúng định dạng YYYY-MM-DD.',
            'cccd.required'           => 'Số CCCD không được để trống.',
            'cccd.string'             => 'Số CCCD phải là chuỗi ký tự.',
            'cccd.max'                => 'Số CCCD không được vượt quá 20 ký tự.',
            'cccd.unique'             => 'Số CCCD đã tồn tại trong hệ thống hồ sơ nhân viên.',
            'soDienThoai.required'    => 'Số điện thoại không được để trống.',
            'soDienThoai.string'      => 'Số điện thoại phải là chuỗi ký tự.',
            'soDienThoai.max'         => 'Số điện thoại không được vượt quá 15 ký tự.',
            'soDienThoai.unique'      => 'Số điện thoại đã tồn tại trong hệ thống hồ sơ nhân viên.',
            'chucVu.required'         => 'Chức vụ không được để trống.',
            'chucVu.in'               => 'Chức vụ không hợp lệ. Chỉ chấp nhận: Quản lý, Lễ tân, Buồng phòng.',
            'trangThai.in'            => 'Trạng thái làm việc không hợp lệ. Chỉ chấp nhận: Đang làm, Thử việc, Đã nghỉ việc.',
            'maTaiKhoan.integer'      => 'Mã tài khoản phải là số nguyên.',
            'maTaiKhoan.exists'       => 'Tài khoản liên kết không tồn tại trong hệ thống.',
            'tenDangNhap.required'    => 'Tên đăng nhập không được để trống khi không chỉ định tài khoản có sẵn.',
            'tenDangNhap.min'         => 'Tên đăng nhập phải có ít nhất 3 ký tự.',
            'tenDangNhap.max'         => 'Tên đăng nhập không được vượt quá 255 ký tự.',
            'tenDangNhap.unique'      => 'Tên đăng nhập đã tồn tại trong hệ thống.',
            'password.required'       => 'Mật khẩu không được để trống khi không chỉ định tài khoản có sẵn.',
            'password.min'            => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.max'            => 'Mật khẩu không được vượt quá 255 ký tự.',
        ];
    }

    /**
     * Xác thực nghiệp vụ bổ sung (kiểm tra tài khoản liên kết và định dạng CCCD/SĐT).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            // 1. Kiểm tra tài khoản nếu được chỉ định trực tiếp qua maTaiKhoan
            if ($this->filled('maTaiKhoan')) {
                $maTaiKhoan = (int) $this->input('maTaiKhoan');

                if (Nhan_Vien::where('maTaiKhoan', $maTaiKhoan)->exists()) {
                    $validator->errors()->add('maTaiKhoan', 'Tài khoản này đã được liên kết với một hồ sơ nhân viên khác.');
                }

                if (Khach_Hang::where('maTaiKhoan', $maTaiKhoan)->exists()) {
                    $validator->errors()->add('maTaiKhoan', 'Tài khoản này đã được liên kết với hồ sơ khách hàng.');
                }
            }

            // 2. Kiểm tra định dạng số điện thoại
            $soDienThoai = trim($this->input('soDienThoai', '') ?? '');
            if (!empty($soDienThoai) && !preg_match('/^[0-9+]{9,15}$/', $soDienThoai)) {
                $validator->errors()->add('soDienThoai', 'Số điện thoại không đúng định dạng (chỉ gồm số từ 9 đến 15 ký tự).');
            }

            // 3. Kiểm tra định dạng CCCD
            $cccd = trim($this->input('cccd', '') ?? '');
            if (!empty($cccd) && !preg_match('/^[0-9]{9,20}$/', $cccd)) {
                $validator->errors()->add('cccd', 'Số CCCD không đúng định dạng (chỉ gồm các chữ số).');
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
