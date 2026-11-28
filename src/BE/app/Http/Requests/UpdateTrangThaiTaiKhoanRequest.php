<?php

namespace App\Http\Requests;

use App\Models\Tai_Khoan;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateTrangThaiTaiKhoanRequest extends FormRequest
{
    /**
     * Xác định quyền hạn: Chỉ Quản lý mới được đổi trạng thái tài khoản (UC11).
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
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được đổi trạng thái tài khoản.',
        ], 403));
    }

    /**
     * Quy tắc xác thực: trangThai bắt buộc, chỉ nhận Hoạt động hoặc Khóa.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'trangThai' => 'required|string|in:Hoạt động,Khóa',
        ];
    }

    /**
     * Thông báo lỗi Tiếng Việt.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'trangThai.required' => 'Trạng thái tài khoản không được để trống.',
            'trangThai.in'       => 'Trạng thái không hợp lệ. Chỉ chấp nhận: Hoạt động, Khóa.',
        ];
    }

    /**
     * Kiểm tra nghiệp vụ không được tự khóa chính mình (BR08.12, UC11 Flow 7c).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();
            $accountId = (int) $this->route('id');
            $trangThai = $this->input('trangThai');

            if ($trangThai === 'Khóa' && $user && (int) $user->id === $accountId) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'status'  => 409,
                    'message' => 'Bạn không thể tự khóa chính tài khoản của mình.',
                ], 409));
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
