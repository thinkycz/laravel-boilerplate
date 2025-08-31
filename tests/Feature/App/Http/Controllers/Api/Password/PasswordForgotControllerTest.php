<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Password;

use App\Http\Controllers\Api\Password\PasswordForgotController;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Tests\TestCase;

class PasswordForgotControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_password_reset_link(): void
    {
        $user = UserFactory::new()->createOne([
            'email' => 'test@example.com',
        ]);

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordForgotController::class), [
            'email' => $user->getEmail(),
        ]);

        $response->assertNoContent();
    }

    public function test_password_reset_link_request_fails_with_invalid_email(): void
    {
        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordForgotController::class), [
            'email' => 'nonexistent@example.com',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('email');
    }

    public function test_password_reset_link_request_requires_email(): void
    {
        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordForgotController::class));

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('email');
    }
}
