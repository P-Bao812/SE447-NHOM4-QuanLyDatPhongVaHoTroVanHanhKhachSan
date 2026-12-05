<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Ghi_Nhan_Tai_SanRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng gửi request (UC24).
     * Cho phép: Buồng phòng, Lễ tân, Quản lý.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        $vaiTro = $user->vaiTro;

        return in_array($vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý', 'Admin'], true);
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
            'message' => 'Bạn không có quyền ghi nhận sự cố tài sản.',
        ], 403));
    }

    /**
     * Quy tắc validation ghi nhận sự cố tài sản trong phòng (UC24).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'maLuuTru'        => ['required', 'integer'],
            'maTaiSan'        => ['required', 'integer'],
            'loaiPhatSinh'    => ['required', 'string', 'max:50'],
            'soTienBoiThuong' => ['required', 'integer', 'min:0'],
            'ghiChu'          => ['nullable', 'string', 'max:255'],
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
            'maLuuTru.required'        => 'Mã đợt lưu trú là bắt buộc.',
            'maLuuTru.integer'         => 'Mã đợt lưu trú phải là số nguyên.',

            'maTaiSan.required'        => 'Mã tài sản là bắt buộc.',
            'maTaiSan.integer'         => 'Mã tài sản phải là số nguyên.',

            'loaiPhatSinh.required'    => 'Loại phát sinh sự cố là bắt buộc.',
            'loaiPhatSinh.string'      => 'Loại phát sinh phải là chuỗi ký tự.',
            'loaiPhatSinh.max'         => 'Loại phát sinh không được vượt quá 50 ký tự.',

            'soTienBoiThuong.required' => 'Số tiền bồi thường là bắt buộc.',
            'soTienBoiThuong.integer'  => 'Số tiền bồi thường phải là số nguyên.',
            'soTienBoiThuong.min'      => 'Số tiền bồi thường không được âm.',

            'ghiChu.string'            => 'Ghi chú phải là chuỗi ký tự.',
            'ghiChu.max'               => 'Ghi chú không được vượt quá 255 ký tự.',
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
