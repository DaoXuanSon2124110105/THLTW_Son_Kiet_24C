<?php

namespace Tests\Feature\Api;

use App\Mail\PasswordOtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Bám theo các bảng kiểm thử trong bài giảng P3 (mục 5.6, 6.6, 7.5, 8).
 * Dùng token THẬT (đăng nhập qua API) thay vì Sanctum::actingAs để kiểm tra cả việc xóa token.
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function member(array $attrs = []): User
    {
        return User::factory()->create($attrs + ['email' => 'an@example.com', 'password' => '123456', 'role' => User::ROLE_MEMBER, 'status' => User::STATUS_ACTIVE]);
    }

    private function admin(array $attrs = []): User
    {
        return User::factory()->create($attrs + ['email' => 'admin@example.com', 'password' => '123456', 'role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
    }

    private function memberToken(string $email = 'an@example.com', string $password = '123456'): string
    {
        return $this->postJson('/api/auth/login', compact('email', 'password'))->assertOk()->json('token');
    }

    private function adminToken(string $email = 'admin@example.com', string $password = '123456'): string
    {
        return $this->postJson('/api/admin/login', compact('email', 'password'))->assertOk()->json('token');
    }

    /** Mỗi request mới phải bắt đầu "sạch", nếu không guard nhớ user của request trước. */
    private function as(string $token): static
    {
        $this->app['auth']->forgetGuards();

        return $this->withToken($token);
    }

    private function guest(): static
    {
        $this->app['auth']->forgetGuards();

        return $this->withToken('');
    }

    // ---------------------------------------------------------------- Thành viên (5.6)

    public function test_member_register(): void
    {
        $payload = ['name' => 'Nguyễn Văn An', 'email' => 'An@Example.com', 'password' => '123456', 'password_confirmation' => '123456'];

        $res = $this->postJson('/api/auth/register', $payload + ['role' => 'admin', 'status' => 'locked'])
            ->assertCreated()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('member.email', 'an@example.com')
            ->assertJsonPath('member.status', 'active')
            ->assertJsonMissingPath('member.password');
        $this->assertNotEmpty($res->json('token'));

        // role/status gửi lên bị bỏ qua; mật khẩu được băm
        $user = User::where('email', 'an@example.com')->first();
        $this->assertSame(User::ROLE_MEMBER, $user->role);
        $this->assertNotSame('123456', $user->password);
        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->postJson('/api/auth/register', $payload)->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->postJson('/api/auth/register', array_replace($payload, ['email' => 'b@example.com', 'password_confirmation' => 'x']))
            ->assertUnprocessable()->assertJsonValidationErrors('password');
    }

    public function test_member_login_me_logout(): void
    {
        $this->member();

        $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => 'sai'])->assertUnauthorized();
        $this->postJson('/api/auth/login', ['email' => 'khong@example.com', 'password' => '123456'])
            ->assertUnauthorized()->assertJsonPath('message', 'Email hoặc mật khẩu không đúng.'); // cùng thông báo, không lộ email
        $this->postJson('/api/auth/login', [])->assertUnprocessable();

        $token = $this->memberToken();
        $this->assertNotNull(User::first()->last_login_at);

        $this->as($token)->getJson('/api/auth/me')->assertOk()->assertJsonPath('data.email', 'an@example.com');
        $this->guest()->getJson('/api/auth/me')->assertUnauthorized();

        $this->as($token)->postJson('/api/auth/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->as($token)->getJson('/api/auth/me')->assertUnauthorized(); // token cũ vô hiệu
    }

    public function test_locked_member_cannot_login_and_old_token_is_rejected(): void
    {
        $user = $this->member();
        $token = $this->memberToken();

        $user->update(['status' => User::STATUS_LOCKED]);

        $this->as($token)->getJson('/api/auth/me')->assertForbidden()->assertJsonPath('message', 'Tài khoản đã bị khóa.');
        $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => '123456'])->assertForbidden();
    }

    public function test_login_is_throttled_after_5_attempts(): void
    {
        $this->member();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => 'sai'])->assertUnauthorized();
        }
        $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => 'sai'])->assertStatus(429);
    }

    public function test_throttle_buckets_are_independent_per_endpoint(): void
    {
        $this->member();
        $this->admin();

        // 3 lần đăng ký + 3 lần đăng nhập admin KHÔNG được làm cạn lượt đăng nhập member (5/phút)
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/auth/register', [])->assertUnprocessable();
            $this->postJson('/api/admin/login', ['email' => 'admin@example.com', 'password' => 'sai'])->assertUnauthorized();
        }
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => 'sai'])->assertUnauthorized();
        }
        $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => 'sai'])->assertStatus(429);
    }

    // ---------------------------------------------------------------- Quản trị (6.6)

    public function test_admin_login_me_logout(): void
    {
        $this->admin();
        $this->member();

        // Thành viên không đăng nhập được cổng quản trị, admin không đăng nhập được cổng thành viên
        $this->postJson('/api/admin/login', ['email' => 'an@example.com', 'password' => '123456'])->assertUnauthorized();
        $this->postJson('/api/auth/login', ['email' => 'admin@example.com', 'password' => '123456'])->assertUnauthorized();

        $token = $this->adminToken();
        $this->assertNotNull(User::where('role', 'admin')->first()->last_login_at);

        $this->as($token)->getJson('/api/admin/me')->assertOk()->assertJsonPath('data.role', 'admin')->assertJsonMissingPath('data.password');
        $this->as($token)->postJson('/api/admin/logout')->assertOk();
        $this->as($token)->getJson('/api/admin/me')->assertUnauthorized();
    }

    public function test_tokens_are_not_interchangeable_between_member_and_admin(): void
    {
        $this->admin();
        $this->member();
        $memberToken = $this->memberToken();
        $adminToken = $this->adminToken();

        $this->as($memberToken)->getJson('/api/admin/me')->assertForbidden();
        $this->as($adminToken)->getJson('/api/auth/me')->assertForbidden();
    }

    public function test_admin_can_create_another_admin_without_receiving_a_token(): void
    {
        $this->admin();
        $token = $this->adminToken();
        $payload = ['name' => 'Biên tập 1', 'email' => 'editor1@example.com', 'password' => '123456', 'password_confirmation' => '123456'];

        $res = $this->as($token)->postJson('/api/admin/register', $payload + ['role' => 'member'])
            ->assertCreated()
            ->assertJsonPath('data.role', 'admin')
            ->assertJsonPath('message', 'Tạo tài khoản quản trị thành công.')
            ->assertJsonMissingPath('token');

        $this->as($token)->postJson('/api/admin/register', $payload)->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->guest()->postJson('/api/admin/register', ['email' => 'x@example.com'] + $payload)->assertUnauthorized();

        $this->adminToken('editor1@example.com'); // tài khoản mới đăng nhập được
        $this->assertSame('admin', User::find($res->json('data.id'))->role);
    }

    public function test_member_cannot_create_admin(): void
    {
        $this->member();
        $token = $this->memberToken();

        $this->as($token)->postJson('/api/admin/register', [
            'name' => 'Hacker', 'email' => 'h@example.com', 'password' => '123456', 'password_confirmation' => '123456',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'h@example.com']);
    }

    public function test_locked_admin_old_token_is_rejected(): void
    {
        $admin = $this->admin();
        $token = $this->adminToken();

        $admin->update(['status' => User::STATUS_LOCKED]);

        $this->as($token)->getJson('/api/admin/brands')->assertForbidden()->assertJsonPath('message', 'Tài khoản đã bị khóa.');
        $this->postJson('/api/admin/login', ['email' => 'admin@example.com', 'password' => '123456'])->assertForbidden();
    }

    // ---------------------------------------------------------------- Bảo vệ CRUD (7.5)

    public function test_crud_is_protected_by_token_and_role(): void
    {
        $this->admin();
        $this->member();
        $memberToken = $this->memberToken();
        $adminToken = $this->adminToken();

        $this->guest()->getJson('/api/categories')->assertOk(); // API công khai không đổi
        $this->guest()->getJson('/api/admin/categories')->assertUnauthorized();
        $this->as($memberToken)->getJson('/api/admin/categories')->assertForbidden();
        $this->as($adminToken)->getJson('/api/admin/categories')->assertOk()->assertJsonStructure(['data', 'links', 'meta']);

        $id = $this->as($adminToken)->postJson('/api/admin/categories', ['name' => 'Đồng hồ', 'slug' => 'dong-ho'])->assertCreated()->json('data.id');
        $this->as($memberToken)->putJson("/api/admin/categories/{$id}", ['name' => 'X'])->assertForbidden();
        $this->guest()->deleteJson("/api/admin/categories/{$id}")->assertUnauthorized();
        $this->as($adminToken)->deleteJson("/api/admin/categories/{$id}")->assertSuccessful();
    }

    // ---------------------------------------------------------------- Đổi mật khẩu bằng OTP (mục 8)

    /** Yêu cầu OTP và lấy mã từ email đã (giả lập) gửi. */
    private function requestOtp(string $token, string $currentPassword = '123456'): string
    {
        Mail::fake();
        $this->as($token)->postJson('/api/auth/password/otp', ['current_password' => $currentPassword])->assertOk();

        return Mail::sent(PasswordOtpMail::class)->first()->otp;
    }

    public function test_otp_requires_correct_current_password(): void
    {
        $this->member();
        $token = $this->memberToken();
        Mail::fake();

        $this->as($token)->postJson('/api/auth/password/otp', ['current_password' => 'sai'])
            ->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->guest()->postJson('/api/auth/password/otp', ['current_password' => '123456'])->assertUnauthorized();

        Mail::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_change_password_with_otp_flow(): void
    {
        $this->member();
        $thisDevice = $this->memberToken();
        $otherDevice = $this->memberToken();

        $otp = $this->requestOtp($thisDevice);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp);
        $this->assertNotSame($otp, DB::table('password_reset_tokens')->value('token')); // OTP được băm, không lưu thô

        $this->as($thisDevice)->putJson('/api/auth/password', ['otp' => $otp, 'password' => '654321', 'password_confirmation' => 'khac'])
            ->assertUnprocessable()->assertJsonValidationErrors('password');

        $this->as($thisDevice)->putJson('/api/auth/password', ['otp' => $otp, 'password' => '654321', 'password_confirmation' => '654321'])
            ->assertOk();

        $this->assertDatabaseCount('password_reset_tokens', 0); // OTP dùng 1 lần
        $this->as($thisDevice)->getJson('/api/auth/me')->assertOk();          // thiết bị đang đổi vẫn đăng nhập
        $this->as($otherDevice)->getJson('/api/auth/me')->assertUnauthorized(); // thiết bị khác bị đăng xuất

        $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => '123456'])->assertUnauthorized();
        $this->postJson('/api/auth/login', ['email' => 'an@example.com', 'password' => '654321'])->assertOk();

        // dùng lại OTP cũ
        $this->as($thisDevice)->putJson('/api/auth/password', ['otp' => $otp, 'password' => '111111', 'password_confirmation' => '111111'])
            ->assertUnprocessable()->assertJsonValidationErrors('otp');
    }

    public function test_wrong_otp_is_rejected_and_locks_after_5_attempts(): void
    {
        $this->member();
        $token = $this->memberToken();
        $otp = $this->requestOtp($token);
        $wrong = $otp === '000000' ? '111111' : '000000';
        $body = ['password' => '654321', 'password_confirmation' => '654321'];

        for ($i = 0; $i < 5; $i++) {
            $this->as($token)->putJson('/api/auth/password', ['otp' => $wrong] + $body)->assertUnprocessable();
        }

        // Lần thứ 6: dù nhập ĐÚNG mã cũng bị hủy, phải xin mã mới
        $this->as($token)->putJson('/api/auth/password', ['otp' => $otp] + $body)->assertUnprocessable()->assertJsonValidationErrors('otp');
        $this->assertDatabaseCount('password_reset_tokens', 0);
        $this->assertTrue(\Hash::check('123456', User::first()->password)); // mật khẩu chưa đổi
    }

    public function test_expired_otp_is_rejected(): void
    {
        $this->member();
        $token = $this->memberToken();
        $otp = $this->requestOtp($token);

        $this->travel(11)->minutes();

        $this->as($token)->putJson('/api/auth/password', ['otp' => $otp, 'password' => '654321', 'password_confirmation' => '654321'])
            ->assertUnprocessable()->assertJsonValidationErrors('otp');
        $this->assertTrue(\Hash::check('123456', User::first()->password));
    }

    public function test_cannot_change_password_without_requesting_otp(): void
    {
        $this->member();
        $token = $this->memberToken();

        $this->as($token)->putJson('/api/auth/password', ['otp' => '123456', 'password' => '654321', 'password_confirmation' => '654321'])
            ->assertUnprocessable()->assertJsonValidationErrors('otp');
    }
}
