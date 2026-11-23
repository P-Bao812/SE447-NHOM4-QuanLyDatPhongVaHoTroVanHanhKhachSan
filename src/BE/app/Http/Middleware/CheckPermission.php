<?php

namespace App\Http\Middleware;

use App\Models\Vai_Tro;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Kiểm tra người dùng có quyền thực hiện chức năng theo RBAC (UC12 / BR08.14 & BR08.15).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'status'  => 401,
                'message' => 'Chưa đăng nhập hoặc phiên làm việc đã hết hạn.',
            ], 401);
        }

        $userRole = $user->vaiTro;
        if (empty($userRole)) {
            return response()->json([
                'success' => false,
                'status'  => 403,
                'message' => 'Tài khoản chưa được gán vai trò hợp lệ trong hệ thống.',
            ], 403);
        }

        // Cache 60 giây và bị xóa ngay lập tức khi Admin cập nhật quyền (BR08.15)
        $cacheKey = 'role_permissions_' . md5($userRole);
        $permissions = Cache::remember($cacheKey, 60, function () use ($userRole) {
            $role = Vai_Tro::where('tenVaiTro', $userRole)->with('quyen')->first();
            if (!$role) {
                return [];
            }
            return $role->quyen->pluck('tenQuyen')->toArray();
        });

        if (!in_array($permission, $permissions, true)) {
            return response()->json([
                'success' => false,
                'status'  => 403,
                'message' => "Bạn không có quyền thực hiện chức năng này. Quyền yêu cầu: {$permission}.",
            ], 403);
        }

        return $next($request);
    }
}
