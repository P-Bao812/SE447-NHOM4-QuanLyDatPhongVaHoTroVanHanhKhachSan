<?php

namespace App\Http\Requests;

use App\Models\Tien_Nghi;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class Loai_PhongRequest extends FormRequest
{
    /**
     * Xác định quyền hạn người dùng.
     * Chỉ tài khoản có vai trò 'Quản lý' mới có quyền tạo hoặc chỉnh sửa loại phòng (UC13).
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
     * Phản hồi lỗi 403 Forbidden chuẩn JSON khi không có quyền Quản lý.
     *
     * @throws HttpResponseException
     */
    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'status'  => 403,
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được quản lý loại phòng.',
        ], 403));
    }

    /**
     * Các quy tắc xác thực dữ liệu khi tạo hoặc cập nhật loại phòng.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('room_type');
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch') || !empty($id);

        $uniqueRule = $isUpdate
            ? Rule::unique('loai_phong', 'tenLoai')->ignore($id)
            : Rule::unique('loai_phong', 'tenLoai');

        return [
            'tenLoai'      => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:50', $uniqueRule],
            'moTa'         => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:100'],
            'giaTieuChuan' => [$isUpdate ? 'sometimes' : 'required', 'integer', 'min:0'],
            'sucChuaToiDa' => [$isUpdate ? 'sometimes' : 'required', 'integer', 'min:1'],
            'trangThai'    => ['nullable', 'string', Rule::in(['Kinh doanh', 'Ngừng kinh doanh'])],
            'maTienNghi'   => ['nullable', 'array'],
            'maTienNghi.*' => ['integer', 'distinct', Rule::exists(Tien_Nghi::class, 'id')],
        ];
    }

    /**
     * Thông báo lỗi Tiếng Việt thân thiện.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tenLoai.required'          => 'Tên loại phòng không được để trống.',
            'tenLoai.string'            => 'Tên loại phòng phải là chuỗi ký tự.',
            'tenLoai.max'               => 'Tên loại phòng không được vượt quá 50 ký tự.',
            'tenLoai.unique'            => 'Tên loại phòng đã tồn tại trong hệ thống.',
            'moTa.required'             => 'Mô tả loại phòng không được để trống.',
            'moTa.string'               => 'Mô tả loại phòng phải là chuỗi ký tự.',
            'moTa.max'                  => 'Mô tả loại phòng không được vượt quá 100 ký tự.',
            'giaTieuChuan.required'     => 'Giá tiêu chuẩn không được để trống.',
            'giaTieuChuan.integer'      => 'Giá tiêu chuẩn phải là số nguyên.',
            'giaTieuChuan.min'          => 'Giá tiêu chuẩn không được âm.',
            'sucChuaToiDa.required'     => 'Sức chứa tối đa không được để trống.',
            'sucChuaToiDa.integer'      => 'Sức chứa tối đa phải là số nguyên.',
            'sucChuaToiDa.min'          => 'Sức chứa tối đa phải lớn hơn 0.',
            'trangThai.in'              => 'Trạng thái phải là "Kinh doanh" hoặc "Ngừng kinh doanh".',
            'maTienNghi.array'          => 'Danh sách tiện nghi phải là mảng.',
            'maTienNghi.*.integer'      => 'Mã tiện nghi phải là số nguyên.',
            'maTienNghi.*.distinct'     => 'Danh sách tiện nghi không được chứa mã trùng lặp.',
            'maTienNghi.*.exists'       => 'Tiện nghi được chọn không tồn tại trong hệ thống.',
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
            'message' => 'Dữ liệu gửi lên không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
