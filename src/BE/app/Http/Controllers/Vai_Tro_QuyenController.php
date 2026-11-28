<?php

namespace App\Http\Controllers;

use App\Http\Requests\Vai_Tro_QuyenRequest;
use App\Models\Quyen;
use App\Models\Vai_Tro;
use App\Models\Vai_Tro_Quyen;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Vai_Tro_QuyenController extends Controller
{
    use ApiResponseTrait;

    /**
     * Lấy danh sách vai trò, danh mục quyền và ma trận phân quyền hiện tại (UC12).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user || $user->vaiTro !== 'Quản lý') {
            return $this->errorResponse('Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được xem danh sách phân quyền.', 403);
        }

        $rolesQuery = Vai_Tro::with('quyen');

        // Hỗ trợ lọc theo mã vai trò cụ thể
        if ($request->filled('maVaiTro')) {
            $rolesQuery->where('id', $request->input('maVaiTro'));
        }

        $roles = $rolesQuery->get()->map(function ($role) {
            return [
                'id'        => $role->id,
                'tenVaiTro' => $role->tenVaiTro,
                'moTa'      => $role->moTa,
                'maQuyen'   => $role->quyen->pluck('id')->values()->all(),
                'quyen'     => $role->quyen,
            ];
        });

        $permissions = Quyen::all();

        return $this->successResponse([
            'roles'       => $roles,
            'permissions' => $permissions,
        ], 'Lấy danh sách vai trò và phân quyền thành công.', 200);
    }

    /**
     * Cập nhật toàn bộ tập quyền được gán cho một vai trò cụ thể (UC12).
     *
     * @param Vai_Tro_QuyenRequest $request
     * @return JsonResponse
     */
    public function update(Vai_Tro_QuyenRequest $request): JsonResponse
    {
        $maVaiTro = (int)$request->input('maVaiTro');
        $maQuyen  = array_map('intval', $request->input('maQuyen', []));

        // 1. Kiểm tra sự tồn tại của vai trò (trả về 404 nếu không tìm thấy)
        $vaiTro = Vai_Tro::find($maVaiTro);
        if (!$vaiTro) {
            return $this->errorResponse('Không tìm thấy vai trò trong hệ thống.', 404);
        }

        // 2. Chặn tự hạ quyền hoặc gỡ bỏ quyền quản trị của vai trò Quản lý (409 Conflict)
        $isManagerRole = ($vaiTro->tenVaiTro === 'Quản lý' || $vaiTro->id === 1);
        if ($isManagerRole) {
            // Không được để tập quyền rỗng cho Quản lý
            if (empty($maQuyen)) {
                return $this->errorResponse('Không thể gỡ bỏ toàn bộ quyền của vai trò Quản lý nhằm đảm bảo an toàn hệ thống.', 409);
            }

            // Không được gỡ bỏ quyền quản trị cốt lõi AUTH_MANAGE
            $authManagePerm = Quyen::where('tenQuyen', 'AUTH_MANAGE')->first();
            if ($authManagePerm && !in_array((int)$authManagePerm->id, $maQuyen, true)) {
                return $this->errorResponse('Không thể tự hạ quyền hoặc xóa bỏ quyền quản trị hệ thống (AUTH_MANAGE) của vai trò Quản lý.', 409);
            }
        }

        // 3. Thực hiện cập nhật trong Database Transaction với Pessimistic Locking
        DB::beginTransaction();
        try {
            $lockedRole = Vai_Tro::where('id', $maVaiTro)->lockForUpdate()->first();
            if (!$lockedRole) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy vai trò trong hệ thống.', 404);
            }

            // Ghi nhận tập quyền trước khi thay đổi phục vụ Security Audit
            $oldPermissions = Vai_Tro_Quyen::where('maVaiTro', $maVaiTro)->pluck('maQuyen')->toArray();

            // Xóa các liên kết quyền cũ
            Vai_Tro_Quyen::where('maVaiTro', $maVaiTro)->delete();

            // Gán tập quyền mới atomically
            $records = [];
            foreach ($maQuyen as $permId) {
                $records[] = [
                    'maVaiTro' => $maVaiTro,
                    'maQuyen'  => $permId,
                ];
            }

            if (!empty($records)) {
                Vai_Tro_Quyen::insert($records);
            }

            // Xóa cache quyền để có hiệu lực tức thời cho các request tiếp theo (BR08.15)
            Cache::forget('role_permissions_' . md5($lockedRole->tenVaiTro));

            // Ghi Security Audit Log (BR08.16)
            Log::info('Security Audit: Cập nhật phân quyền vai trò (UC12)', [
                'actor_id'         => $request->user()?->id,
                'actor_username'   => $request->user()?->tenDangNhap,
                'actor_role'       => $request->user()?->vaiTro,
                'target_role_id'   => $maVaiTro,
                'target_role_name' => $lockedRole->tenVaiTro,
                'old_permissions'  => $oldPermissions,
                'new_permissions'  => $maQuyen,
                'ip_address'       => $request->ip(),
                'timestamp'        => now()->toIso8601String(),
            ]);

            DB::commit();

            $lockedRole->load('quyen');

            return $this->successResponse([
                'vaiTro'    => $lockedRole,
                'maQuyen'   => $maQuyen,
                'tongQuyen' => count($maQuyen),
            ], 'Cập nhật phân quyền cho vai trò thành công.', 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi cập nhật phân quyền (UC12): ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return $this->errorResponse('Cập nhật phân quyền không thành công do lỗi hệ thống.', 500);
        }
    }
}
