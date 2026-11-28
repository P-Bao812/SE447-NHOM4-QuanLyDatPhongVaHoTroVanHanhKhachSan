<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReviewFilterRequest extends FormRequest
{
    /**
     * Xác thực quyền hạn người dùng (UC25 - Quản lý đánh giá và phản hồi).
     * Chỉ tài khoản có vai trò 'Quản lý' mới được phép xem danh sách và lọc đánh giá.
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
     * Phản hồi lỗi 403 Forbidden khi không có quyền.
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'Bạn không có quyền truy cập chức năng này. Chức năng chỉ dành cho Quản lý.',
        ], 403));
    }

    /**
     * Quy tắc validation cho bộ lọc danh sách đánh giá.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'keyword'     => ['nullable', 'string', 'max:100'],
            'diemDanhGia' => ['nullable', 'integer', 'between:1,5'],
            'tuNgay'      => ['nullable', 'date'],
            'denNgay'     => ['nullable', 'date', 'after_or_equal:tuNgay'],
            'daPhanHoi'   => ['nullable'],
            'page'        => ['nullable', 'integer', 'min:1'],
            'per_page'    => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * Thông báo lỗi Tiếng Việt có dấu thân thiện.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'keyword.string'          => 'Từ khóa tìm kiếm phải là chuỗi ký tự.',
            'keyword.max'             => 'Từ khóa tìm kiếm không được vượt quá 100 ký tự.',
            'diemDanhGia.integer'     => 'Điểm đánh giá phải là số nguyên.',
            'diemDanhGia.between'     => 'Điểm đánh giá phải nằm trong khoảng từ 1 đến 5 sao.',
            'tuNgay.date'             => 'Từ ngày không đúng định dạng ngày hợp lệ.',
            'denNgay.date'            => 'Đến ngày không đúng định dạng ngày hợp lệ.',
            'denNgay.after_or_equal'  => 'Đến ngày phải lớn hơn hoặc bằng từ ngày.',
            'page.integer'            => 'Số trang phải là số nguyên.',
            'page.min'                => 'Số trang phải lớn hơn hoặc bằng 1.',
            'per_page.integer'        => 'Số lượng trên mỗi trang phải là số nguyên.',
            'per_page.min'            => 'Số lượng trên mỗi trang phải từ 1 trở lên.',
            'per_page.max'            => 'Số lượng trên mỗi trang không được vượt quá 100.',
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
            'message' => 'Bộ lọc tìm kiếm không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
