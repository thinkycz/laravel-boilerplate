<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\EmailVerification;

use App\Http\Controllers\Api\EmailVerification\EmailVerificationResendController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Thinkycz\LaravelCore\Notifications\EmailVerificationNotification;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class EmailVerificationResendControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @inheritDoc
     */
    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    public function test_email_verification_notification_can_be_resent(): void
    {
        $user = Typer::assertInstance(UserFactory::new()->unverified()->createOne(), User::class);

        $data = [
            'email' => $user->getEmail(),
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationResendController::class), $data);

        $response->assertNoContent();

        Notification::assertSentTo($user, EmailVerificationNotification::class);
    }

    public function test_email_verification_notification_not_resent_if_already_verified(): void
    {
        $user = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $data = [
            'email' => $user->getEmail(),
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationResendController::class), $data);

        $response->assertNoContent();

        Notification::assertNothingSent();
    }

    public function test_email_verification_requires_valid_email(): void
    {
        $data = [
            'email' => 'invalid-email',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationResendController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors(['email']);
    }

    public function test_email_verification_requires_existing_email(): void
    {
        $data = [
            'email' => 'nonexistent@example.com',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(EmailVerificationResendController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors(['email']);
    }
}
