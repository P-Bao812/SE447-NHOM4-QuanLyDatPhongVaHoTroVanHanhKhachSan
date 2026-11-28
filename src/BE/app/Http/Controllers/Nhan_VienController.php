<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNhanVienRequest;
use App\Http\Requests\UpdateNhanVienRequest;
use App\Models\Nhan_Vien;
use App\Models\Tai_Khoan;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class Nhan_VienController extends Controller
{
    use ApiResponseTrait;

    /**
     * Lấy danh sách hồ sơ nhân viên, hỗ trợ tìm kiếm, lọc theo chức vụ, trạng thái làm việc và phân trang (UC21).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được xem danh sách nhân viên.', 403);
        }

        $query = Nhan_Vien::with('taiKhoan');

        // 1. Lọc theo chức vụ (Quản lý, Lễ tân, Buồng phòng)
        if ($request->filled('chucVu')) {
            $query->where('chucVu', $request->input('chucVu'));
        }

        // 2. Lọc theo trạng thái làm việc (Đang làm, Thử việc, Đã nghỉ việc)
        if ($request->filled('trangThai')) {
            $query->where('trangThai', $request->input('trangThai'));
        }

        // 3. Tìm kiếm theo từ khóa (họ tên, CCCD, số điện thoại, tên đăng nhập)
        $keyword = trim($request->input('search') ?? $request->input('keyword') ?? '');
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('hoTen', 'like', "%{$keyword}%")
                    ->orWhere('cccd', 'like', "%{$keyword}%")
                    ->orWhere('soDienThoai', 'like', "%{$keyword}%")
                    ->orWhereHas('taiKhoan', function ($sub) use ($keyword) {
                        $sub->where('tenDangNhap', 'like', "%{$keyword}%");
                    });
            });
        }

        $query->orderBy('id', 'desc');

        $perPage = (int) $request->input('per_page', 10);
        $paginated = $query->paginate($perPage);

        return $this->successResponse(
            $paginated->items(),
            'Lấy danh sách nhân viên thành công.',
            200,
            [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ]
        );
    }

    /**
     * Xem thông tin chi tiết một hồ sơ nhân viên kèm tài khoản liên kết (UC21).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được xem chi tiết nhân viên.', 403);
        }

        $nhanVien = Nhan_Vien::with('taiKhoan')->find($id);
        if (!$nhanVien) {
            return $this->errorResponse('Không tìm thấy nhân viên trong hệ thống.', 404);
        }

        return $this->successResponse($nhanVien, 'Lấy thông tin nhân viên thành công.', 200);
    }

    /**
     * Tạo hồ sơ nhân viên mới gắn với tài khoản đăng nhập (UC21).
     *
     * @param StoreNhanVienRequest $request
     * @return JsonResponse
     */
    public function store(StoreNhanVienRequest $request): JsonResponse
    {
        $hoTen       = $request->input('hoTen');
        $ngaySinh    = $request->input('ngaySinh');
        $cccd        = $request->input('cccd');
        $soDienThoai = $request->input('soDienThoai');
        $chucVu      = $request->input('chucVu');
        $trangThai   = $request->input('trangThai', 'Đang làm') ?: 'Đang làm';

        DB::beginTransaction();
        try {
            $maTaiKhoan = $request->input('maTaiKhoan');

            // Nếu chưa có tài khoản, khởi tạo tài khoản mới với mật khẩu băm Bcrypt
            if (empty($maTaiKhoan)) {
                $taiKhoan = Tai_Khoan::create([
                    'tenDangNhap' => $request->input('tenDangNhap'),
                    'password'    => Hash::make($request->input('password')),
                    'trangThai'   => ($trangThai === 'Đã nghỉ việc') ? 'Khóa' : 'Hoạt động',
                ]);
                $maTaiKhoan = $taiKhoan->id;
            }

            // Tạo hồ sơ nhân viên gắn khóa ngoại maTaiKhoan
            $nhanVien = Nhan_Vien::create([
                'maTaiKhoan'  => $maTaiKhoan,
                'hoTen'       => $hoTen,
                'ngaySinh'    => $ngaySinh,
                'cccd'        => $cccd,
                'soDienThoai' => $soDienThoai,
                'chucVu'      => $chucVu,
                'trangThai'   => $trangThai,
            ]);

            DB::commit();

            $nhanVien->load('taiKhoan');

            return $this->successResponse($nhanVien, 'Tạo hồ sơ nhân viên thành công.', 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi tạo hồ sơ nhân viên (UC21): ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return $this->errorResponse('Tạo hồ sơ nhân viên không thành công do lỗi hệ thống. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Cập nhật thông tin hồ sơ, chức vụ và trạng thái làm việc của nhân viên (UC21).
     *
     * @param UpdateNhanVienRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(UpdateNhanVienRequest $request, $id): JsonResponse
    {
        $user = $request->user();

        DB::beginTransaction();
        try {
            $nhanVien = Nhan_Vien::with('taiKhoan')->lockForUpdate()->find($id);
            if (!$nhanVien) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy nhân viên trong hệ thống.', 404);
            }

            // 1. Kiểm tra an toàn: Không được tự chuyển bản thân sang nghỉ việc (BR08.12, BR08.17)
            if ($user && (int) $nhanVien->maTaiKhoan === (int) $user->id) {
                if ($request->input('trangThai') === 'Đã nghỉ việc') {
                    DB::rollBack();
                    return $this->errorResponse('Bạn không thể tự chuyển trạng thái nghỉ việc cho chính mình.', 409);
                }

                if ($request->filled('chucVu') && $request->input('chucVu') !== 'Quản lý') {
                    DB::rollBack();
                    return $this->errorResponse('Bạn không thể tự hạ quyền quản lý của chính mình.', 409);
                }
            }

            // 2. Cập nhật các trường thông tin hồ sơ nếu có cung cấp
            if ($request->filled('hoTen')) {
                $nhanVien->hoTen = $request->input('hoTen');
            }
            if ($request->filled('ngaySinh')) {
                $nhanVien->ngaySinh = $request->input('ngaySinh');
            }
            if ($request->filled('cccd')) {
                $nhanVien->cccd = $request->input('cccd');
            }
            if ($request->filled('soDienThoai')) {
                $nhanVien->soDienThoai = $request->input('soDienThoai');
            }

            // 3. Đổi chức vụ: Đồng bộ vai trò và thu hồi token hiện tại theo BR08.15
            if ($request->filled('chucVu')) {
                $newChucVu = $request->input('chucVu');
                if ($newChucVu !== $nhanVien->chucVu) {
                    $nhanVien->chucVu = $newChucVu;
                    if ($nhanVien->taiKhoan) {
                        $nhanVien->taiKhoan->tokens()->delete();
                    }
                }
            }

            // 4. Đổi trạng thái làm việc: Khi nghỉ việc, khóa tài khoản và thu hồi toàn bộ token (BR08.17)
            if ($request->filled('trangThai')) {
                $newTrangThai = $request->input('trangThai');
                $nhanVien->trangThai = $newTrangThai;

                if ($newTrangThai === 'Đã nghỉ việc' && $nhanVien->taiKhoan) {
                    $nhanVien->taiKhoan->update(['trangThai' => 'Khóa']);
                    $nhanVien->taiKhoan->tokens()->delete();
                }
            }

            // 5. Cập nhật mật khẩu nếu có truyền
            if ($request->filled('password') && $nhanVien->taiKhoan) {
                $nhanVien->taiKhoan->update([
                    'password' => Hash::make($request->input('password')),
                ]);
            }

            $nhanVien->save();
            DB::commit();

            return $this->successResponse(
                $nhanVien->fresh('taiKhoan'),
                'Cập nhật hồ sơ nhân viên thành công.',
                200
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi cập nhật hồ sơ nhân viên (UC21): ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return $this->errorResponse('Cập nhật hồ sơ nhân viên không thành công do lỗi hệ thống. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Cập nhật nhanh trạng thái làm việc của nhân viên (UC21).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được cập nhật trạng thái nhân viên.', 403);
        }

        $validated = $request->validate([
            'trangThai' => 'required|string|in:Đang làm,Thử việc,Đã nghỉ việc',
        ], [
            'trangThai.required' => 'Trạng thái làm việc không được để trống.',
            'trangThai.in'       => 'Trạng thái làm việc không hợp lệ. Chỉ chấp nhận: Đang làm, Thử việc, Đã nghỉ việc.',
        ]);

        $updateRequest = new UpdateNhanVienRequest();
        $updateRequest->setContainer(app());
        $updateRequest->setUserResolver(fn() => $user);
        $updateRequest->setRouteResolver(fn() => $request->route());
        $updateRequest->merge($validated);

        return $this->update($updateRequest, $id);
    }

    /**
     * Chặn xóa cứng hồ sơ nhân viên theo BR08.13 & BR08.17 (UC21).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        return $this->errorResponse(
            'Hệ thống không cho phép xóa cứng hồ sơ nhân viên nhằm bảo toàn lịch sử hoạt động. Vui lòng chuyển trạng thái sang "Đã nghỉ việc".',
            405
        );
    }
}
