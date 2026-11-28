<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Danh_GiaRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng gửi request (UC26 - Phân hệ Đánh giá).
     * Chỉ tài khoản có vai trò 'Khách hàng' và đã có hồ sơ khách hàng mới được phép gửi đánh giá.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        return $user->vaiTro === 'Khách hàng' && $user->khachHang !== null;
    }

    /**
     * Phản hồi lỗi 403 Forbidden chuẩn khi không có quyền.
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'Bạn không có quyền thực hiện đánh giá. Chức năng chỉ dành cho Khách hàng.',
        ], 403));
    }

    /**
     * Quy tắc validation tạo đánh giá lưu trú (UC26 - task-specification.md & database-design.md).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'maLuuTru'    => ['required', 'integer'],
            'diemDanhGia' => ['required', 'integer', 'between:1,5'],
            'noiDung'     => ['nullable', 'string', 'max:50'],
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
            'maLuuTru.required'    => 'Mã đợt lưu trú là bắt buộc.',
            'maLuuTru.integer'     => 'Mã đợt lưu trú phải là số nguyên.',

            'diemDanhGia.required' => 'Điểm đánh giá là bắt buộc.',
            'diemDanhGia.integer'  => 'Điểm đánh giá phải là số nguyên.',
            'diemDanhGia.between'  => 'Điểm đánh giá phải nằm trong khoảng từ 1 đến 5 sao.',

            'noiDung.string'       => 'Nội dung nhận xét phải là chuỗi ký tự.',
            'noiDung.max'          => 'Nội dung nhận xét không được vượt quá 50 ký tự theo quy định CSDL.',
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
            'message' => 'Dữ liệu gửi lên không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
