<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class Tai_SanRequest extends FormRequest
{
    /**
     * Danh sách tình trạng tài sản hợp lệ (VARCHAR 50).
     *
     * @var list<string>
     */
    public const ALLOWED_CONDITIONS = [
        'Tốt',
        'Mới',
        'Cũ',
        'Đang bảo trì',
        'Hư hỏng',
        'Hư hỏng nhẹ',
        'Mất mát',
        'Ngừng sử dụng',
    ];

    /**
     * Xác thực quyền hạn người dùng gửi request.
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

        if ($this->has('tenTaiSan') && is_string($this->input('tenTaiSan'))) {
            $merged['tenTaiSan'] = trim($this->input('tenTaiSan'));
        }

        if ($this->has('tinhTrang') && is_string($this->input('tinhTrang'))) {
            $merged['tinhTrang'] = trim($this->input('tinhTrang'));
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
            'message' => 'Bạn không có quyền quản lý danh mục tài sản. Chức năng chỉ dành cho Quản lý.',
        ], 403));
    }

    /**
     * Quy tắc validation tài sản phòng.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Endpoint cập nhật nhanh tình trạng: PUT /api/v1/assets/{id}/status
        if ($this->is('*/status')) {
            return [
                'tinhTrang' => ['required', 'string', 'max:50', Rule::in(self::ALLOWED_CONDITIONS)],
            ];
        }

        $assetId = $this->route('id');
        $maPhong = $this->input('maPhong');

        $uniqueNameRule = Rule::unique('tai_san', 'tenTaiSan')
            ->where(fn ($query) => $query->where('maPhong', $maPhong));

        if ($assetId) {
            $uniqueNameRule = $uniqueNameRule->ignore($assetId);
        }

        return [
            'maPhong'   => ['required', 'integer', 'exists:phong,id'],
            'tenTaiSan' => ['required', 'string', 'max:100', $uniqueNameRule],
            'tinhTrang' => ['required', 'string', 'max:50', Rule::in(self::ALLOWED_CONDITIONS)],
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
            'maPhong.required'   => 'Mã phòng trang bị tài sản là bắt buộc.',
            'maPhong.integer'    => 'Mã phòng phải là số nguyên.',
            'maPhong.exists'     => 'Phòng được chọn không tồn tại trong hệ thống.',

            'tenTaiSan.required' => 'Tên tài sản không được để trống.',
            'tenTaiSan.string'   => 'Tên tài sản phải là chuỗi ký tự.',
            'tenTaiSan.max'      => 'Tên tài sản không được vượt quá 100 ký tự.',
            'tenTaiSan.unique'   => 'Tên tài sản này đã tồn tại trong phòng được chọn.',

            'tinhTrang.required' => 'Tình trạng tài sản không được để trống.',
            'tinhTrang.string'   => 'Tình trạng tài sản phải là chuỗi ký tự.',
            'tinhTrang.max'      => 'Tình trạng tài sản không được vượt quá 50 ký tự.',
            'tinhTrang.in'       => 'Tình trạng tài sản không hợp lệ (chấp nhận: Tốt, Mới, Cũ, Đang bảo trì, Hư hỏng, Hư hỏng nhẹ, Mất mát, Ngừng sử dụng).',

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
            'message' => $validator->errors()->first() ?: 'Dữ liệu gửi lên không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
