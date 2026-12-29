<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRegisterRequest;
use App\Http\Resources\AdminResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    // POST /api/admin/login
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::where('email', strtolower(trim($data['email'])))
            ->where('role', User::ROLE_ADMIN) // thành viên thường không đăng nhập được ở cổng quản trị
            ->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            return response()->json(['message' => 'Email hoặc mật khẩu không đúng.'], 401);
        }

        if (! $admin->isActive()) {
            return response()->json(['message' => 'Tài khoản quản trị đã bị vô hiệu hóa.'], 403);
        }

        $admin->forceFill(['last_login_at' => now()])->save();

        return response()->json([
            'message' => 'Đăng nhập thành công.',
            'token' => $admin->createToken('admin-token')->plainTextToken,
            'token_type' => 'Bearer',
            'admin' => new AdminResource($admin),
        ]);
    }

    // POST /api/admin/logout
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['message' => 'Đã đăng xuất.']);
    }

    // GET /api/admin/me
    public function me(Request $request): AdminResource
    {
        return new AdminResource($request->user());
    }

    // POST /api/admin/register — admin đang đăng nhập tạo tài khoản quản trị mới (không trả token)
    public function register(AdminRegisterRequest $request): JsonResponse
    {
        $admin = User::create([
            ...$request->validated(),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ])->refresh();

        return (new AdminResource($admin))
            ->additional(['message' => 'Tạo tài khoản quản trị thành công.'])
            ->response()
            ->setStatusCode(201);
    }
}
