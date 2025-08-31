<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Password;

use App\Http\Controllers\Api\Password\PasswordResetController;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Tests\TestCase;

class PasswordResetControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_reset_password(): void
    {
        $user = UserFactory::new()->createOne([
            'email' => 'test@example.com',
            'password' => 'old_password',
        ]);

        $token = Resolver::resolvePasswordBroker()->createToken($user);

        $data = [
            'token' => $token,
            'email' => $user->getEmail(),
            'password' => 'new_password',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordResetController::class), $data);

        $response->assertOk();

        $response->assertCookie(Resolver::resolveDatabaseTokenGuard($user->getTable())->cookieName());

        $this->assertAuthenticatedAs($user);

        $user->refresh();

        static::assertTrue(Resolver::resolveHasher()->check('new_password', $user->getAuthPassword()));
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $user = UserFactory::new()->createOne([
            'email' => 'test@example.com',
            'password' => 'old_password',
        ]);

        $data = [
            'token' => 'invalid_token',
            'email' => $user->getEmail(),
            'password' => 'new_password',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordResetController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('token');
    }

    public function test_password_reset_fails_with_invalid_email(): void
    {
        $data = [
            'token' => 'invalid_token',
            'email' => 'nonexistent@example.com',
            'password' => 'new_password',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordResetController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('email');
    }

    public function test_password_reset_requires_valid_data(): void
    {
        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordResetController::class));

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors(['token', 'email', 'password']);
    }
}
