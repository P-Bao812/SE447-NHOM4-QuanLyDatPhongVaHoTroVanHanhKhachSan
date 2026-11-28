<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Phan_HoiRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng gửi phản hồi (UC25 - Quản lý đánh giá và phản hồi).
     * Chỉ tài khoản có vai trò 'Quản lý' và có hồ sơ nhân viên hợp lệ mới được gửi phản hồi.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        return $user->vaiTro === 'Quản lý' && $user->nhanVien !== null;
    }

    /**
     * Phản hồi lỗi 403 Forbidden khi không có quyền.
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization(): void
    {
        $user = $this->user();
        $message = 'Bạn không có quyền thực hiện chức năng này. Chức năng chỉ dành cho Quản lý.';
        if ($user && $user->vaiTro === 'Quản lý' && !$user->nhanVien) {
            $message = 'Tài khoản Quản lý chưa có thông tin hồ sơ nhân viên hợp lệ.';
        }

        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => $message,
        ], 403));
    }

    /**
     * Quy tắc validation tạo phản hồi đánh giá (UC25).
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'noiDung' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (is_string($value) && trim($value) === '') {
                        $fail('Nội dung phản hồi không được để trống.');
                    }
                },
            ],
            'maDanhGia' => ['nullable', 'integer'],
        ];
    }

    /**
     * Thông báo lỗi validation bằng tiếng Việt thân thiện.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'noiDung.required' => 'Nội dung phản hồi là bắt buộc.',
            'noiDung.string'   => 'Nội dung phản hồi phải là chuỗi ký tự.',
            'noiDung.max'      => 'Nội dung phản hồi không được vượt quá 255 ký tự.',
            'maDanhGia.integer'=> 'Mã đánh giá phải là số nguyên.',
        ];
    }

    /**
     * Chuẩn hóa phản hồi lỗi Validation (422 Unprocessable Entity) đồng nhất JSON API.
     *
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 422,
            'message' => 'Dữ liệu phản hồi không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
