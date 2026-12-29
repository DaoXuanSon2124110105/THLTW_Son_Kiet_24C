<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserType
{
    /**
     * Dùng trong route: ->middleware('user.type:admin') hoặc ->middleware('user.type:member')
     * $type nhận giá trị viết sau dấu hai chấm. Luôn chạy SAU auth:sanctum.
     *
     * Dự án dùng 1 bảng users, nên "loại tài khoản" chính là cột role.
     */
    public function handle(Request $request, Closure $next, string $type): Response
    {
        $roles = [
            'admin' => User::ROLE_ADMIN,
            'member' => User::ROLE_MEMBER,
        ];

        $user = $request->user();

        // Sai loại tài khoản (hoặc tham số middleware không hợp lệ) -> 403
        if (! $user || ! isset($roles[$type]) || $user->role !== $roles[$type]) {
            return response()->json(['message' => 'Bạn không có quyền truy cập chức năng này.'], 403);
        }

        // Tài khoản bị khóa sau khi đã đăng nhập và đang giữ token -> 403
        if (! $user->isActive()) {
            return response()->json(['message' => 'Tài khoản đã bị khóa.'], 403);
        }

        return $next($request);
    }
}
