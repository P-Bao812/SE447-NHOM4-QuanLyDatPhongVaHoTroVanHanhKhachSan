<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class San_Pham_MinibarRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng gửi request (UC24).
     * Chỉ cho phép: Quản lý.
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
     * Phản hồi lỗi 403 Forbidden chuẩn khi không có quyền.
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'Bạn không có quyền quản lý danh mục sản phẩm minibar.',
        ], 403));
    }

    /**
     * Quy tắc validation danh mục sản phẩm minibar.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tenSanPham' => ['required', 'string', 'max:255'],
            'donGia'     => ['required', 'integer', 'min:0'],
            'donViTinh'  => ['required', 'string', 'max:20'],
            'trangThai'  => ['nullable', 'string', 'max:20'],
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
            'tenSanPham.required' => 'Tên sản phẩm minibar là bắt buộc.',
            'tenSanPham.string'   => 'Tên sản phẩm phải là chuỗi ký tự.',
            'tenSanPham.max'      => 'Tên sản phẩm không được vượt quá 255 ký tự.',

            'donGia.required'     => 'Đơn giá là bắt buộc.',
            'donGia.integer'      => 'Đơn giá phải là số nguyên.',
            'donGia.min'          => 'Đơn giá không được âm.',

            'donViTinh.required'  => 'Đơn vị tính là bắt buộc.',
            'donViTinh.string'    => 'Đơn vị tính phải là chuỗi ký tự.',
            'donViTinh.max'       => 'Đơn vị tính không được vượt quá 20 ký tự.',

            'trangThai.string'    => 'Trạng thái phải là chuỗi ký tự.',
            'trangThai.max'       => 'Trạng thái không được vượt quá 20 ký tự.',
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
