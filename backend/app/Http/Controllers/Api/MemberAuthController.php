<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\MemberResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class MemberAuthController extends Controller
{
    // POST /api/auth/register — Đăng ký thành viên
    public function register(RegisterRequest $request): JsonResponse
    {
        // role/status luôn do server gán, không nhận từ client; password tự băm nhờ cast 'hashed'
        $member = User::create([
            ...$request->validated(),
            'role' => User::ROLE_MEMBER,
            'status' => User::STATUS_ACTIVE,
        ])->refresh();

        return response()->json([
            'message' => 'Đăng ký thành công.',
            'token' => $member->createToken('member-token')->plainTextToken,
            'token_type' => 'Bearer',
            'member' => new MemberResource($member),
        ], 201);
    }

    // POST /api/auth/login — Đăng nhập
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $member = User::where('email', strtolower(trim($data['email'])))
            ->where('role', User::ROLE_MEMBER) // tài khoản admin không đăng nhập ở cổng thành viên
            ->first();

        // Không tiết lộ là sai email hay sai mật khẩu
        if (! $member || ! Hash::check($data['password'], $member->password)) {
            return response()->json(['message' => 'Email hoặc mật khẩu không đúng.'], 401);
        }

        if (! $member->isActive()) {
            return response()->json(['message' => 'Tài khoản đã bị khóa.'], 403);
        }

        $member->forceFill(['last_login_at' => now()])->save();

        return response()->json([
            'message' => 'Đăng nhập thành công.',
            'token' => $member->createToken('member-token')->plainTextToken,
            'token_type' => 'Bearer',
            'member' => new MemberResource($member),
        ]);
    }

    // POST /api/auth/logout — Đăng xuất: xóa token đang dùng (các thiết bị khác vẫn đăng nhập)
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['message' => 'Đã đăng xuất.']);
    }

    // GET /api/auth/me — Thông tin tài khoản đang đăng nhập
    public function me(Request $request): MemberResource
    {
        return new MemberResource($request->user());
    }

    // PUT /api/auth/profile — Sửa thông tin thành viên (họ tên, số điện thoại, địa chỉ, ảnh đại diện)
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $member = $request->user();
        // validated() chỉ chứa các khóa đã khai báo trong rules() -> không thể lách để sửa role/status/email
        $member->update($request->validated());

        return response()->json([
            'message' => 'Cập nhật thông tin thành công.',
            'member' => new MemberResource($member->refresh()),
        ]);
    }
}
