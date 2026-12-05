<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Phat_Sinh_MinibarRequest extends FormRequest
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
            'message' => 'Bạn không có quyền ghi nhận sử dụng minibar.',
        ], 403));
    }

    /**
     * Quy tắc validation ghi nhận sản phẩm minibar đã sử dụng (UC24).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'maLuuTru'                      => ['required', 'integer'],
            'danhSachSanPham'               => ['required', 'array', 'min:1'],
            'danhSachSanPham.*.maSanPham'   => ['required', 'integer'],
            'danhSachSanPham.*.soLuong'     => ['required', 'integer', 'min:1'],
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
            'maLuuTru.required'                    => 'Mã đợt lưu trú là bắt buộc.',
            'maLuuTru.integer'                     => 'Mã đợt lưu trú phải là số nguyên.',

            'danhSachSanPham.required'             => 'Danh sách sản phẩm minibar là bắt buộc.',
            'danhSachSanPham.array'                => 'Danh sách sản phẩm phải là mảng dữ liệu.',
            'danhSachSanPham.min'                  => 'Vui lòng chọn ít nhất một sản phẩm minibar.',

            'danhSachSanPham.*.maSanPham.required' => 'Mã sản phẩm minibar là bắt buộc.',
            'danhSachSanPham.*.maSanPham.integer'  => 'Mã sản phẩm phải là số nguyên.',

            'danhSachSanPham.*.soLuong.required'   => 'Số lượng tiêu thụ là bắt buộc.',
            'danhSachSanPham.*.soLuong.integer'    => 'Số lượng tiêu thụ phải là số nguyên.',
            'danhSachSanPham.*.soLuong.min'        => 'Số lượng tiêu thụ phải lớn hơn 0.',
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
