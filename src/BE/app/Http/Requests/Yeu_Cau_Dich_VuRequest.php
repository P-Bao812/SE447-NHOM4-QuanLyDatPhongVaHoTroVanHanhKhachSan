<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Yeu_Cau_Dich_VuRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng gửi request (UC14).
     * Cho phép: Khách hàng, Lễ tân, Quản lý.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        $vaiTro = $user->vaiTro;

        return in_array($vaiTro, ['Khách hàng', 'Lễ tân', 'Quản lý'], true);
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
            'message' => 'Bạn không có quyền đăng ký sử dụng dịch vụ.',
        ], 403));
    }

    /**
     * Quy tắc validation đăng ký sử dụng dịch vụ phòng (UC14 - api-specification.md & database-design.md).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'maLuuTru' => ['required', 'integer'],
            'maDichVu' => ['required', 'integer'],
            'soLuong'  => ['required', 'integer', 'min:1'],
            'ghiChu'   => ['nullable', 'string', 'max:20'],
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
            'maLuuTru.required' => 'Mã đợt lưu trú là bắt buộc.',
            'maLuuTru.integer'  => 'Mã đợt lưu trú phải là số nguyên.',

            'maDichVu.required' => 'Mã dịch vụ là bắt buộc.',
            'maDichVu.integer'  => 'Mã dịch vụ phải là số nguyên.',

            'soLuong.required'  => 'Số lượng dịch vụ là bắt buộc.',
            'soLuong.integer'   => 'Số lượng dịch vụ phải là số nguyên.',
            'soLuong.min'       => 'Số lượng dịch vụ phải lớn hơn 0.',

            'ghiChu.string'     => 'Ghi chú phải là chuỗi ký tự.',
            'ghiChu.max'        => 'Ghi chú không được vượt quá 20 ký tự theo quy định CSDL.',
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
