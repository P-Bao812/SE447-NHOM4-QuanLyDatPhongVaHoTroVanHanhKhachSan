<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateYeu_Cau_Dich_VuStatusRequest extends FormRequest
{
    /**
     * Danh sách trạng thái canonical hợp lệ của yêu cầu dịch vụ (UC22).
     */
    public const ALLOWED_STATUSES = [
        'Chờ xử lý',
        'Đã xác nhận',
        'Đang xử lý',
        'Đã hoàn thành',
        'Từ chối',
        'Đã hủy',
    ];

    /**
     * Xác thực quyền hạn người dùng gửi request (UC22).
     * Chỉ cho phép: Lễ tân, Quản lý.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        $vaiTro = $user->vaiTro;

        return in_array($vaiTro, ['Lễ tân', 'Quản lý'], true);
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
            'message' => 'Chỉ Lễ tân hoặc Quản lý mới có quyền cập nhật trạng thái yêu cầu dịch vụ.',
        ], 403));
    }

    /**
     * Quy tắc validation cập nhật trạng thái yêu cầu dịch vụ (UC22).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'trangThai'   => ['required', 'string', Rule::in(self::ALLOWED_STATUSES)],
            'ghiChuXuLy'  => ['nullable', 'string', 'max:255'],
            'lyDo'        => ['nullable', 'string', 'max:255'],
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
            'trangThai.required' => 'Trạng thái yêu cầu là bắt buộc.',
            'trangThai.string'   => 'Trạng thái yêu cầu phải là chuỗi ký tự.',
            'trangThai.in'       => 'Trạng thái không hợp lệ. Trạng thái phải thuộc một trong các giá trị: Chờ xử lý, Đã xác nhận, Đang xử lý, Đã hoàn thành, Từ chối, Đã hủy.',
            'ghiChuXuLy.string'  => 'Ghi chú xử lý phải là chuỗi ký tự.',
            'ghiChuXuLy.max'     => 'Ghi chú xử lý không được vượt quá 255 ký tự.',
            'lyDo.string'        => 'Lý do phải là chuỗi ký tự.',
            'lyDo.max'           => 'Lý do không được vượt quá 255 ký tự.',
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
