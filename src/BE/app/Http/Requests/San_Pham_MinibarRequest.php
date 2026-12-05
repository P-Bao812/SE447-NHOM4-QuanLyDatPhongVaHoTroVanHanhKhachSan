<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class San_Pham_MinibarRequest extends FormRequest
{
    /**
     * Danh sách trạng thái kinh doanh hợp lệ cho sản phẩm minibar (VARCHAR 20).
     *
     * @var list<string>
     */
    public const ALLOWED_STATUSES = [
        'Kinh doanh',
        'Đang kinh doanh',
        'Còn hàng',
        'Ngừng kinh doanh',
        'Ngừng cung cấp',
        'Hết hàng',
        'Tạm ngừng',
    ];

    /**
     * Xác thực quyền hạn người dùng gửi request (UC24).
     * Chỉ cho phép: Quản lý / Admin.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        return in_array($user->vaiTro, ['Quản lý', 'Admin'], true);
    }

    /**
     * Chuẩn hóa khoảng trắng đầu/cuối chuỗi trước khi validate.
     */
    protected function prepareForValidation(): void
    {
        $merged = [];

        if ($this->has('tenSanPham') && is_string($this->input('tenSanPham'))) {
            $merged['tenSanPham'] = trim($this->input('tenSanPham'));
        }

        if ($this->has('donViTinh') && is_string($this->input('donViTinh'))) {
            $merged['donViTinh'] = trim($this->input('donViTinh'));
        }

        if ($this->has('trangThai') && is_string($this->input('trangThai'))) {
            $merged['trangThai'] = trim($this->input('trangThai'));
        }

        if (!empty($merged)) {
            $this->merge($merged);
        }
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
            'message' => 'Bạn không có quyền quản lý danh mục sản phẩm minibar. Chức năng chỉ dành cho Quản lý.',
        ], 403));
    }

    /**
     * Quy tắc validation danh mục sản phẩm minibar.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Endpoint cập nhật nhanh trạng thái: PUT /api/v1/minibar-products/{id}/status
        if ($this->is('*/status')) {
            return [
                'trangThai' => ['required', 'string', 'max:20', Rule::in(self::ALLOWED_STATUSES)],
            ];
        }

        $productId = $this->route('id');

        return [
            'tenSanPham' => [
                'required',
                'string',
                'max:255',
                $productId
                    ? Rule::unique('san_pham_minibar', 'tenSanPham')->ignore($productId)
                    : Rule::unique('san_pham_minibar', 'tenSanPham'),
            ],
            'donGia'     => ['required', 'integer', 'min:0'],
            'donViTinh'  => ['required', 'string', 'max:20'],
            'trangThai'  => ['nullable', 'string', 'max:20', Rule::in(self::ALLOWED_STATUSES)],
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
            'tenSanPham.required' => 'Tên sản phẩm minibar không được để trống.',
            'tenSanPham.string'   => 'Tên sản phẩm phải là chuỗi ký tự.',
            'tenSanPham.max'      => 'Tên sản phẩm không được vượt quá 255 ký tự.',
            'tenSanPham.unique'   => 'Tên sản phẩm minibar đã tồn tại trong danh mục.',

            'donGia.required'     => 'Đơn giá sản phẩm là bắt buộc.',
            'donGia.integer'      => 'Đơn giá sản phẩm phải là số nguyên.',
            'donGia.min'          => 'Đơn giá sản phẩm không được âm.',

            'donViTinh.required'  => 'Đơn vị tính là bắt buộc.',
            'donViTinh.string'    => 'Đơn vị tính phải là chuỗi ký tự.',
            'donViTinh.max'       => 'Đơn vị tính không được vượt quá 20 ký tự.',

            'trangThai.required'  => 'Trạng thái kinh doanh không được để trống.',
            'trangThai.string'    => 'Trạng thái kinh doanh phải là chuỗi ký tự.',
            'trangThai.max'       => 'Trạng thái kinh doanh không được vượt quá 20 ký tự.',
            'trangThai.in'        => 'Trạng thái kinh doanh không hợp lệ (chấp nhận: Kinh doanh, Đang kinh doanh, Còn hàng, Ngừng kinh doanh, Ngừng cung cấp, Hết hàng, Tạm ngừng).',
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
            'message' => $validator->errors()->first() ?: 'Dữ liệu gửi lên không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
