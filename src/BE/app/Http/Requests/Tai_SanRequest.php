<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Tai_SanRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng gửi request.
     * Cho phép: Quản lý.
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
            'message' => 'Bạn không có quyền quản lý danh mục tài sản.',
        ], 403));
    }

    /**
     * Quy tắc validation tài sản phòng.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'maPhong'   => ['required', 'integer'],
            'tenTaiSan' => ['required', 'string', 'max:100'],
            'tinhTrang' => ['required', 'string', 'max:50'],
            'giaTri'    => ['required', 'integer', 'min:0'],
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
            'maPhong.required'   => 'Mã phòng là bắt buộc.',
            'maPhong.integer'    => 'Mã phòng phải là số nguyên.',

            'tenTaiSan.required' => 'Tên tài sản là bắt buộc.',
            'tenTaiSan.string'   => 'Tên tài sản phải là chuỗi ký tự.',
            'tenTaiSan.max'      => 'Tên tài sản không được vượt quá 100 ký tự.',

            'tinhTrang.required' => 'Tình trạng tài sản là bắt buộc.',
            'tinhTrang.string'   => 'Tình trạng phải là chuỗi ký tự.',
            'tinhTrang.max'      => 'Tình trạng không được vượt quá 50 ký tự.',

            'giaTri.required'    => 'Giá trị tài sản là bắt buộc.',
            'giaTri.integer'     => 'Giá trị tài sản phải là số nguyên.',
            'giaTri.min'         => 'Giá trị tài sản không được âm.',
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
