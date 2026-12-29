<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordWithOtpRequest;
use App\Mail\PasswordOtpMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Đổi mật khẩu thành viên bằng OTP gửi qua email.
 * OTP được băm rồi lưu ở bảng password_reset_tokens có sẵn của Laravel (khóa là email).
 */
class MemberPasswordController extends Controller
{
    private const OTP_MINUTES = 10;

    private const MAX_ATTEMPTS = 5;

    // POST /api/auth/password/otp — kiểm tra mật khẩu hiện tại, sinh OTP, gửi email
    public function sendOtp(Request $request): JsonResponse
    {
        $data = $request->validate(['current_password' => ['required', 'string']]);
        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages(['current_password' => ['Mật khẩu hiện tại không đúng.']]);
        }

        // random_int an toàn hơn rand()/mt_rand() cho dữ liệu bảo mật
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // 1 email chỉ có 1 OTP còn hiệu lực: yêu cầu mã mới thì mã cũ mất hiệu lực
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($otp), 'created_at' => now()],
        );
        Cache::forget($this->attemptsKey($user->id));

        Mail::to($user->email)->send(new PasswordOtpMail($otp, self::OTP_MINUTES, $user->name));

        return response()->json([
            'message' => 'Đã gửi mã OTP đến email của bạn. Mã có hiệu lực '.self::OTP_MINUTES.' phút.',
        ]);
    }

    // PUT /api/auth/password — xác nhận OTP và đặt mật khẩu mới
    public function update(ChangePasswordWithOtpRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $record = DB::table('password_reset_tokens')->where('email', $user->email)->first();

        if (! $record || now()->diffInMinutes($record->created_at, true) > self::OTP_MINUTES) {
            $this->forgetOtp($user->email, $user->id);

            throw ValidationException::withMessages(['otp' => ['Mã OTP không tồn tại hoặc đã hết hạn. Vui lòng yêu cầu mã mới.']]);
        }

        // Chặn dò mã 6 số: sai quá 5 lần thì hủy mã
        $attempts = (int) Cache::get($this->attemptsKey($user->id), 0);
        if ($attempts >= self::MAX_ATTEMPTS) {
            $this->forgetOtp($user->email, $user->id);

            throw ValidationException::withMessages(['otp' => ['Bạn đã nhập sai quá nhiều lần. Vui lòng yêu cầu mã mới.']]);
        }

        if (! Hash::check($data['otp'], $record->token)) {
            Cache::put($this->attemptsKey($user->id), $attempts + 1, now()->addMinutes(self::OTP_MINUTES));

            throw ValidationException::withMessages(['otp' => ['Mã OTP không đúng.']]);
        }

        DB::transaction(function () use ($user, $data) {
            $user->forceFill(['password' => $data['password']])->save(); // cast 'hashed' tự băm
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            // Đổi mật khẩu xong: đăng xuất các thiết bị khác, giữ lại thiết bị đang dùng
            $current = $user->currentAccessToken();
            $user->tokens()
                ->when($current instanceof PersonalAccessToken, fn ($q) => $q->whereKeyNot($current->id))
                ->delete();
        });
        Cache::forget($this->attemptsKey($user->id));

        return response()->json(['message' => 'Đổi mật khẩu thành công.']);
    }

    private function forgetOtp(string $email, int $userId): void
    {
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        Cache::forget($this->attemptsKey($userId));
    }

    private function attemptsKey(int $userId): string
    {
        return "password-otp-attempts:{$userId}";
    }
}
