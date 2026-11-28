<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PhongSearchRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng (UC03 - Public access).
     * Cho phép tất cả người dùng (khách vãng lai, khách hàng, nhân viên) gọi API tra cứu phòng.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Quy tắc validation cho API tìm kiếm phòng theo khoảng ngày và sức chứa (UC03).
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ngayNhanPhong' => 'required|date',
            'ngayTraPhong'  => 'required|date|after:ngayNhanPhong',
            'soLuongKhach'  => 'required|integer|min:1|max:30',
            'maLoaiPhong'   => 'nullable|integer|exists:loai_phong,id',
            'tang'          => 'nullable|integer|min:1',
            'giaTu'         => 'nullable|numeric|min:0',
            'giaDen'        => 'nullable|numeric|min:0|gte:giaTu',
            'keyword'       => 'nullable|string|max:50',
            'page'          => 'nullable|integer|min:1',
            'per_page'      => 'nullable|integer|min:1|max:100',
        ];
    }

    /**
     * Thông báo lỗi Tiếng Việt có dấu thân thiện theo quy chuẩn dự án.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ngayNhanPhong.required' => 'Ngày nhận phòng không được để trống.',
            'ngayNhanPhong.date'     => 'Ngày nhận phòng không đúng định dạng ngày giờ.',

            'ngayTraPhong.required'  => 'Ngày trả phòng không được để trống.',
            'ngayTraPhong.date'      => 'Ngày trả phòng không đúng định dạng ngày giờ.',
            'ngayTraPhong.after'     => 'Ngày trả phòng phải sau ngày nhận phòng.',

            'soLuongKhach.required'  => 'Số lượng khách không được để trống.',
            'soLuongKhach.integer'   => 'Số lượng khách phải là số nguyên.',
            'soLuongKhach.min'       => 'Số lượng khách phải lớn hơn hoặc bằng 1.',
            'soLuongKhach.max'       => 'Số lượng khách không được vượt quá 30 người.',

            'maLoaiPhong.integer'    => 'Mã loại phòng phải là số nguyên.',
            'maLoaiPhong.exists'     => 'Loại phòng được chọn không tồn tại trong hệ thống.',

            'tang.integer'           => 'Tầng phải là số nguyên.',
            'tang.min'               => 'Tầng phải lớn hơn hoặc bằng 1.',

            'giaTu.numeric'          => 'Giá từ phải là số hợp lệ.',
            'giaTu.min'              => 'Giá từ không được là số âm.',

            'giaDen.numeric'         => 'Giá đến phải là số hợp lệ.',
            'giaDen.min'             => 'Giá đến không được là số âm.',
            'giaDen.gte'             => 'Giá đến phải lớn hơn hoặc bằng giá từ.',

            'keyword.string'         => 'Từ khóa tìm kiếm phải là chuỗi ký tự.',
            'keyword.max'            => 'Từ khóa tìm kiếm không được vượt quá 50 ký tự.',

            'page.integer'           => 'Trang phải là số nguyên.',
            'page.min'               => 'Trang phải lớn hơn hoặc bằng 1.',

            'per_page.integer'       => 'Số lượng phòng trên mỗi trang phải là số nguyên.',
            'per_page.min'           => 'Số lượng phòng trên mỗi trang phải lớn hơn hoặc bằng 1.',
            'per_page.max'           => 'Số lượng phòng trên mỗi trang không được vượt quá 100.',
        ];
    }

    /**
     * Xử lý khi xác thực dữ liệu thất bại, luôn trả về JSON chuẩn theo api-specification.
     *
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 422,
            'message' => 'Dữ liệu tìm kiếm không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
