<?php

namespace App\Http\Requests;

use App\Models\Khuyen_Mai;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class Khuyen_MaiRequest extends FormRequest
{
    /**
     * Xác định quyền hạn người dùng.
     * Chỉ tài khoản có vai trò 'Quản lý' mới có quyền tạo hoặc chỉnh sửa chương trình khuyến mãi (UC23).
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
            'message' => 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được quản lý khuyến mãi.',
        ], 403));
    }

    /**
     * Các quy tắc xác thực dữ liệu khi tạo hoặc cập nhật chương trình khuyến mãi.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'tenKhuyenMai'   => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:100', 'regex:/[^\s]/'],
            'loaiKhuyenMai'  => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:20', Rule::in(['Phần trăm', 'Tiền mặt', 'Số tiền'])],
            'giaTriGiam'     => [$isUpdate ? 'sometimes' : 'required', 'integer', 'min:1'],
            'ngayBatDau'     => [$isUpdate ? 'sometimes' : 'required', 'date'],
            'ngayKetThuc'    => [$isUpdate ? 'sometimes' : 'required', 'date', 'after_or_equal:ngayBatDau'],
            'dieuKienApDung' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:100'],
            'trangThai'      => ['nullable', 'string', Rule::in(['Đang áp dụng', 'Chưa áp dụng', 'Ngừng áp dụng'])],
        ];
    }

    /**
     * Bổ sung kiểm tra logic nghiệp vụ cho mức giảm và thời hạn khuyến mãi.
     *
     * @param Validator $validator
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $loai = $this->input('loaiKhuyenMai');
            $giaTri = $this->input('giaTriGiam');

            // Khi cập nhật, nếu không truyền loại hoặc mức giảm thì lấy từ bản ghi hiện tại
            if ($this->isMethod('put') || $this->isMethod('patch')) {
                $id = $this->route('id') ?? $this->route('promotion');
                if ($id && (!$loai || $giaTri === null)) {
                    $promo = Khuyen_Mai::find($id);
                    if ($promo) {
                        $loai = $loai ?? $promo->loaiKhuyenMai;
                        $giaTri = $giaTri !== null ? (int) $giaTri : (int) $promo->giaTriGiam;
                    }
                }
            }

            // Mức giảm theo phần trăm: 1 - 100%
            if ($loai === 'Phần trăm' && $giaTri !== null) {
                if ($giaTri > 100) {
                    $validator->errors()->add('giaTriGiam', 'Mức giảm theo phần trăm không được vượt quá 100%.');
                }
                if ($giaTri < 1) {
                    $validator->errors()->add('giaTriGiam', 'Mức giảm theo phần trăm phải từ 1% đến 100%.');
                }
            }

            // Mức giảm tiền mặt / số tiền: > 0
            if (in_array($loai, ['Tiền mặt', 'Số tiền'], true) && $giaTri !== null) {
                if ($giaTri <= 0) {
                    $validator->errors()->add('giaTriGiam', 'Mức giảm tiền mặt phải lớn hơn 0.');
                }
            }

            // Khi cập nhật chỉ một trong 2 trường ngày, kiểm tra ngày kết thúc >= ngày bắt đầu
            if ($this->isMethod('put') || $this->isMethod('patch')) {
                $ngayBatDau = $this->input('ngayBatDau');
                $ngayKetThuc = $this->input('ngayKetThuc');
                $id = $this->route('id') ?? $this->route('promotion');

                if ($id && ($ngayBatDau || $ngayKetThuc) && (!($ngayBatDau && $ngayKetThuc))) {
                    $promo = Khuyen_Mai::find($id);
                    if ($promo) {
                        $start = $ngayBatDau ? Carbon::parse($ngayBatDau) : $promo->ngayBatDau;
                        $end = $ngayKetThuc ? Carbon::parse($ngayKetThuc) : $promo->ngayKetThuc;
                        if ($start && $end && $end->lt($start)) {
                            $validator->errors()->add('ngayKetThuc', 'Ngày kết thúc phải diễn ra sau hoặc cùng ngày với ngày bắt đầu.');
                        }
                    }
                }
            }
        });
    }

    /**
     * Thông báo lỗi Tiếng Việt thân thiện.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tenKhuyenMai.required'          => 'Tên chương trình khuyến mãi không được để trống.',
            'tenKhuyenMai.string'            => 'Tên chương trình khuyến mãi phải là chuỗi ký tự.',
            'tenKhuyenMai.max'               => 'Tên chương trình khuyến mãi không được vượt quá 100 ký tự.',
            'tenKhuyenMai.regex'             => 'Tên chương trình khuyến mãi không được chỉ chứa khoảng trắng.',
            'loaiKhuyenMai.required'         => 'Loại khuyến mãi không được để trống.',
            'loaiKhuyenMai.string'           => 'Loại khuyến mãi phải là chuỗi ký tự.',
            'loaiKhuyenMai.in'               => 'Loại khuyến mãi phải là "Phần trăm", "Tiền mặt" hoặc "Số tiền".',
            'giaTriGiam.required'            => 'Mức giảm giá không được để trống.',
            'giaTriGiam.integer'             => 'Mức giảm giá phải là số nguyên.',
            'giaTriGiam.min'                 => 'Mức giảm giá phải lớn hơn 0.',
            'ngayBatDau.required'            => 'Ngày bắt đầu không được để trống.',
            'ngayBatDau.date'                => 'Ngày bắt đầu không đúng định dạng ngày giờ.',
            'ngayKetThuc.required'           => 'Ngày kết thúc không được để trống.',
            'ngayKetThuc.date'               => 'Ngày kết thúc không đúng định dạng ngày giờ.',
            'ngayKetThuc.after_or_equal'     => 'Ngày kết thúc phải diễn ra sau hoặc cùng ngày với ngày bắt đầu.',
            'dieuKienApDung.required'        => 'Điều kiện áp dụng không được để trống.',
            'dieuKienApDung.string'          => 'Điều kiện áp dụng phải là chuỗi ký tự.',
            'dieuKienApDung.max'             => 'Điều kiện áp dụng không được vượt quá 100 ký tự.',
            'trangThai.in'                   => 'Trạng thái khuyến mãi phải là "Đang áp dụng", "Chưa áp dụng" hoặc "Ngừng áp dụng".',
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
