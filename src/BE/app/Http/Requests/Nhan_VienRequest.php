<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Nhan_VienRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && $user->vaiTro === 'Quản lý';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hoTen'       => 'required|string|max:100',
            'ngaySinh'    => 'required|string|max:255',
            'cccd'        => 'required|string|max:20',
            'soDienThoai' => 'required|string|max:15',
            'chucVu'      => 'required|string|in:Quản lý,Lễ tân,Buồng phòng',
            'trangThai'   => 'nullable|string|in:Đang làm,Thử việc,Đã nghỉ việc',
        ];
    }
}
