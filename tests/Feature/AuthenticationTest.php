<?php

namespace Tests\Feature;

use App\Mail\SignInCode;
use App\Models\LoginCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_existing_users_receive_a_code_and_it_is_hashed(): void
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'michel@example.test']);
        $this->post(route('login.send'), ['email' => 'MICHEL@example.test'])->assertRedirect(route('login.verify'));
        Mail::assertSent(SignInCode::class, function ($mail) use ($user): bool {
            return $mail->hasTo($user->email) && Hash::check($mail->code, LoginCode::first()->code_hash);
        });
        $this->post(route('login.send'), ['email' => 'unknown@example.test'])->assertRedirect(route('login.verify'));
        Mail::assertSentCount(1);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_code_is_single_use_and_login_sets_six_month_remember_cookie(): void
    {
        $user = User::factory()->create();
        LoginCode::create(['user_id' => $user->id, 'code_hash' => Hash::make('123456'), 'expires_at' => now()->addMinutes(10)]);
        $response = $this->withSession(['login_email' => $user->email])->post(route('login.check'), ['code' => '123456']);
        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('login_codes', 0);
        $remember = collect($response->headers->getCookies())->first(fn ($cookie) => str_starts_with($cookie->getName(), 'remember_web_'));
        $this->assertNotNull($remember);
        $this->assertEqualsWithDelta(now()->timestamp + config('flipit.remember_minutes') * 60, $remember->getExpiresTime(), 5);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
        $this->withSession(['login_email' => $user->email])->post(route('login.check'), ['code' => '123456'])->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_expired_codes_and_codes_after_five_wrong_attempts_are_rejected(): void
    {
        $user = User::factory()->create();
        $code = LoginCode::create(['user_id' => $user->id, 'code_hash' => Hash::make('123456'), 'expires_at' => now()->subMinute()]);
        $this->withSession(['login_email' => $user->email])->post(route('login.check'), ['code' => '123456'])->assertSessionHasErrors('code');
        $code->update(['expires_at' => now()->addMinutes(10)]);
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.check'), ['code' => '654321'])->assertSessionHasErrors('code');
        }
        $this->post(route('login.check'), ['code' => '123456'])->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_requesting_another_code_is_rate_limited(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $this->post(route('login.send'), ['email' => $user->email])->assertRedirect(route('login.verify'));
        $this->post(route('login.send'), ['email' => $user->email])->assertSessionHasErrors('email');
        Mail::assertSentCount(1);
    }

    public function test_local_code_is_not_exposed_in_testing_or_production(): void
    {
        config(['flipit.local_code' => true, 'mail.default' => 'log']);
        $this->withSession(['login_email' => 'test@example.test', 'local_code' => '123456'])->get(route('login.verify'))->assertOk()->assertDontSee('123456');
    }
}
