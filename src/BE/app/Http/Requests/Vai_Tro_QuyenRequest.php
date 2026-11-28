<?php

namespace App\Http\Requests;

use App\Models\Quyen;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class Vai_Tro_QuyenRequest extends FormRequest
{
    /**
     * Xác định quyền hạn người dùng gửi yêu cầu.
     * Chỉ tài khoản có vai trò 'Quản lý' mới có quyền cấu hình phân quyền (UC12).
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
     * Xử lý khi người dùng không đủ quyền hạn (403 Forbidden).
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được cấu hình phân quyền.',
        ], 403));
    }

    /**
     * Các quy tắc xác thực dữ liệu đầu vào.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'maVaiTro'  => 'required|integer',
            'maQuyen'   => 'present|array',
            'maQuyen.*' => 'integer',
        ];
    }

    /**
     * Thông báo lỗi validation tiếng Việt.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'maVaiTro.required'  => 'Mã vai trò không được để trống.',
            'maVaiTro.integer'   => 'Mã vai trò phải là số nguyên hợp lệ.',
            'maQuyen.present'    => 'Danh sách mã quyền không được để trống.',
            'maQuyen.array'      => 'Danh sách mã quyền phải là một mảng.',
            'maQuyen.*.integer'  => 'Mỗi mã quyền phải là số nguyên hợp lệ.',
        ];
    }

    /**
     * Bổ sung kiểm tra tính hợp lệ và không trùng lặp của tập quyền.
     *
     * @param Validator $validator
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $maQuyen = $this->input('maQuyen');
            if (is_array($maQuyen)) {
                // 1. Kiểm tra phần tử trùng lặp
                if (count($maQuyen) !== count(array_unique($maQuyen))) {
                    $v->errors()->add('maQuyen', 'Danh sách mã quyền không được chứa giá trị trùng lặp.');
                    return;
                }

                // 2. Kiểm tra sự tồn tại của từng mã quyền trong bảng quyen
                if (!empty($maQuyen)) {
                    $validCount = Quyen::whereIn('id', $maQuyen)->count();
                    if ($validCount !== count($maQuyen)) {
                        $v->errors()->add('maQuyen', 'Một hoặc nhiều mã quyền không tồn tại trong hệ thống.');
                    }
                }
            }
        });
    }

    /**
     * Phản hồi lỗi validation định dạng JSON chuẩn 422.
     *
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 422,
            'message' => 'Dữ liệu phân quyền gửi lên không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
