<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\EmailVerification;

use App\Http\Controllers\Api\EmailVerification\EmailVerificationVerifyController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Services\EmailBrokerService;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class EmailVerificationVerifyControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_can_be_verified_with_valid_token(): void
    {
        $user = Typer::assertInstance(UserFactory::new()->unverified()->createOne(), User::class);

        $token = EmailBrokerService::inject()->store($user->getTable(), $user->getEmailForVerification());

        $data = [
            'email' => $user->getEmail(),
            'token' => $token,
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationVerifyController::class), $data);

        $response->assertNoContent();

        $user->refresh();

        static::assertTrue($user->hasVerifiedEmail());
    }

    public function test_already_verified_email_returns_no_content(): void
    {
        $user = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $token = EmailBrokerService::inject()->store($user->getTable(), $user->getEmailForVerification());

        $data = [
            'email' => $user->getEmail(),
            'token' => $token,
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationVerifyController::class), $data);

        $response->assertNoContent();

        $user->refresh();

        static::assertTrue($user->hasVerifiedEmail());
    }

    public function test_verification_fails_with_invalid_token(): void
    {
        $user = Typer::assertInstance(UserFactory::new()->unverified()->createOne(), User::class);

        $data = [
            'email' => $user->getEmail(),
            'token' => 'invalid-token',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationVerifyController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors(['token']);

        $user->refresh();

        static::assertFalse($user->hasVerifiedEmail());
    }

    public function test_verification_requires_valid_email(): void
    {
        $data = [
            'email' => 'invalid-email',
            'token' => 'any-token',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationVerifyController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors(['email']);
    }

    public function test_verification_requires_token(): void
    {
        $data = [
            'email' => 'test@example.com',
            'token' => '',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationVerifyController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors(['token']);
    }
}
