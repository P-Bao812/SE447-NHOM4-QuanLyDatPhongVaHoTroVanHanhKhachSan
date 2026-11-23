<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\AuthController;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreTaiKhoanRequest;
use App\Http\Requests\TaiKhoanDangKyRequest;
use App\Http\Requests\UpdateTaiKhoanRequest;
use App\Http\Requests\UpdateTrangThaiTaiKhoanRequest;
use App\Models\Khach_Hang;
use App\Models\Nhan_Vien;
use App\Models\Tai_Khoan;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class Tai_KhoanController extends Controller
{
    use ApiResponseTrait;

    protected AuthController $authController;

    public function __construct(AuthController $authController)
    {
        $this->authController = $authController;
    }

    /**
     * Hỗ trợ gọi register qua Tai_KhoanController (UC01).
     */
    public function register(TaiKhoanDangKyRequest $request): JsonResponse
    {
        return $this->authController->register($request);
    }

    /**
     * Hỗ trợ gọi login qua Tai_KhoanController (UC02).
     */
    public function login(LoginRequest $request): JsonResponse
    {
        return $this->authController->login($request);
    }

    /**
     * Lấy danh sách tài khoản, hỗ trợ tìm kiếm, lọc theo vai trò, trạng thái và phân trang (UC11).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được xem danh sách tài khoản.', 403);
        }

        $query = Tai_Khoan::with(['nhanVien', 'khachHang']);

        // 1. Lọc theo vai trò (Quản lý, Lễ tân, Buồng phòng, Khách hàng)
        if ($request->filled('vaiTro')) {
            $vaiTro = $request->input('vaiTro');
            if ($vaiTro === 'Khách hàng') {
                $query->whereHas('khachHang');
            } elseif (in_array($vaiTro, ['Quản lý', 'Lễ tân', 'Buồng phòng'], true)) {
                $query->whereHas('nhanVien', function ($q) use ($vaiTro) {
                    $q->where('chucVu', $vaiTro);
                });
            }
        }

        // 2. Lọc theo trạng thái tài khoản (Hoạt động, Khóa)
        if ($request->filled('trangThai')) {
            $query->where('trangThai', $request->input('trangThai'));
        }

        // 3. Tìm kiếm theo từ khóa (tên đăng nhập, họ tên, email, CCCD, SĐT)
        $keyword = trim($request->input('search') ?? $request->input('keyword') ?? '');
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('tenDangNhap', 'like', "%{$keyword}%")
                    ->orWhereHas('nhanVien', function ($sub) use ($keyword) {
                        $sub->where('hoTen', 'like', "%{$keyword}%")
                            ->orWhere('soDienThoai', 'like', "%{$keyword}%")
                            ->orWhere('cccd', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('khachHang', function ($sub) use ($keyword) {
                        $sub->where('hoTen', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%")
                            ->orWhere('soDienThoai', 'like', "%{$keyword}%")
                            ->orWhere('cccd', 'like', "%{$keyword}%");
                    });
            });
        }

        $query->orderBy('id', 'desc');

        $perPage = (int) $request->input('per_page', 10);
        $paginated = $query->paginate($perPage);

        return $this->successResponse(
            $paginated->items(),
            'Lấy danh sách tài khoản thành công.',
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
     * Xem thông tin chi tiết một tài khoản kèm hồ sơ liên kết (UC11).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được xem chi tiết tài khoản.', 403);
        }

        $account = Tai_Khoan::with(['nhanVien', 'khachHang'])->find($id);
        if (!$account) {
            return $this->errorResponse('Không tìm thấy tài khoản trong hệ thống.', 404);
        }

        return $this->successResponse($account, 'Lấy thông tin tài khoản thành công.', 200);
    }

    /**
     * Tạo tài khoản mới gắn vai trò và liên kết hồ sơ khách hàng/nhân viên (UC11).
     *
     * @param StoreTaiKhoanRequest $request
     * @return JsonResponse
     */
    public function store(StoreTaiKhoanRequest $request): JsonResponse
    {
        $tenDangNhap = $request->input('tenDangNhap');
        $password = $request->input('password');
        $vaiTro = $request->input('vaiTro');
        $hoTen = $request->input('hoTen');
        $soDienThoai = $request->input('soDienThoai');
        $cccd = $request->input('cccd') ?: $soDienThoai;
        $trangThai = $request->input('trangThai', 'Hoạt động');

        DB::beginTransaction();
        try {
            // 1. Tạo tài khoản trong bảng tai_khoan với mật khẩu băm Bcrypt
            $taiKhoan = Tai_Khoan::create([
                'tenDangNhap' => $tenDangNhap,
                'password'    => Hash::make($password),
                'trangThai'   => $trangThai,
            ]);

            // 2. Tạo hồ sơ liên kết theo vai trò
            if ($vaiTro === 'Khách hàng') {
                $email = $request->input('email');
                $diaChi = $request->input('diaChi') ?: 'Chưa cập nhật';

                Khach_Hang::create([
                    'maTaiKhoan'  => $taiKhoan->id,
                    'hoTen'       => $hoTen,
                    'cccd'        => $cccd,
                    'email'       => $email,
                    'soDienThoai' => $soDienThoai,
                    'diaChi'      => $diaChi,
                ]);
            } else {
                $ngaySinh = $request->input('ngaySinh') ?: '1995-01-01';

                Nhan_Vien::create([
                    'maTaiKhoan'  => $taiKhoan->id,
                    'hoTen'       => $hoTen,
                    'ngaySinh'    => $ngaySinh,
                    'cccd'        => $cccd,
                    'soDienThoai' => $soDienThoai,
                    'chucVu'      => $vaiTro,
                    'trangThai'   => 'Đang làm',
                ]);
            }

            DB::commit();

            $taiKhoan->load(['nhanVien', 'khachHang']);

            return $this->successResponse($taiKhoan, 'Tạo tài khoản thành công.', 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi tạo tài khoản (UC11): ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return $this->errorResponse('Tạo tài khoản không thành công do lỗi hệ thống. Vui lòng thử lại sau.', 500);
        }
    }

    /**
     * Cập nhật thông tin tài khoản, mật khẩu, vai trò và hồ sơ liên kết (UC11).
     *
     * @param UpdateTaiKhoanRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(UpdateTaiKhoanRequest $request, $id): JsonResponse
    {
        $account = Tai_Khoan::with(['nhanVien', 'khachHang'])->find($id);
        if (!$account) {
            return $this->errorResponse('Không tìm thấy tài khoản trong hệ thống.', 404);
        }

        DB::beginTransaction();
        try {
            // 1. Cập nhật mật khẩu nếu có cung cấp
            if ($request->filled('password')) {
                $account->password = Hash::make($request->input('password'));
            }

            // 2. Cập nhật trạng thái và thu hồi Token nếu bị khóa
            if ($request->filled('trangThai')) {
                $account->trangThai = $request->input('trangThai');
                if ($request->input('trangThai') === 'Khóa') {
                    // BR08.12: Lập tức thu hồi token truy cập của tài khoản bị khóa
                    $account->tokens()->delete();
                }
            }

            // 3. Cập nhật hồ sơ liên kết
            if ($account->nhanVien) {
                $nhanVien = $account->nhanVien;
                if ($request->filled('hoTen')) {
                    $nhanVien->hoTen = $request->input('hoTen');
                }
                if ($request->filled('soDienThoai')) {
                    $nhanVien->soDienThoai = $request->input('soDienThoai');
                }
                if ($request->filled('cccd')) {
                    $nhanVien->cccd = $request->input('cccd');
                }
                if ($request->filled('ngaySinh')) {
                    $nhanVien->ngaySinh = $request->input('ngaySinh');
                }
                if ($request->filled('vaiTro') && in_array($request->input('vaiTro'), ['Quản lý', 'Lễ tân', 'Buồng phòng'], true)) {
                    $nhanVien->chucVu = $request->input('vaiTro');
                    // BR08.15: Làm mới phiên khi đổi vai trò
                    $account->tokens()->delete();
                }
                $nhanVien->save();
            } elseif ($account->khachHang) {
                $khachHang = $account->khachHang;
                if ($request->filled('hoTen')) {
                    $khachHang->hoTen = $request->input('hoTen');
                }
                if ($request->filled('soDienThoai')) {
                    $khachHang->soDienThoai = $request->input('soDienThoai');
                }
                if ($request->filled('cccd')) {
                    $khachHang->cccd = $request->input('cccd');
                }
                if ($request->filled('email')) {
                    $khachHang->email = $request->input('email');
                }
                if ($request->filled('diaChi')) {
                    $khachHang->diaChi = $request->input('diaChi');
                }
                $khachHang->save();
            }

            $account->save();

            DB::commit();

            $account->refresh()->load(['nhanVien', 'khachHang']);

            return $this->successResponse($account, 'Cập nhật tài khoản thành công.', 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi cập nhật tài khoản (UC11): ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return $this->errorResponse('Cập nhật tài khoản không thành công do lỗi hệ thống.', 500);
        }
    }

    /**
     * Khóa hoặc mở khóa tài khoản người dùng (UC11).
     *
     * @param UpdateTrangThaiTaiKhoanRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateStatus(UpdateTrangThaiTaiKhoanRequest $request, $id): JsonResponse
    {
        $account = Tai_Khoan::with(['nhanVien', 'khachHang'])->find($id);
        if (!$account) {
            return $this->errorResponse('Không tìm thấy tài khoản trong hệ thống.', 404);
        }

        $trangThai = $request->input('trangThai');
        $account->trangThai = $trangThai;

        if ($trangThai === 'Khóa') {
            // BR08.12: Thu hồi toàn bộ Access Token của tài khoản bị khóa
            $account->tokens()->delete();
        }

        $account->save();

        $message = $trangThai === 'Khóa'
            ? 'Khóa tài khoản thành công. Toàn bộ phiên đăng nhập của người dùng đã bị thu hồi.'
            : 'Mở khóa tài khoản thành công.';

        return $this->successResponse($account, $message, 200);
    }
}
