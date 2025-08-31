<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Me;

use App\Http\Controllers\Api\Me\MeUpdateController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class MeUpdateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_their_profile(): void
    {
        $me = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $response = $this->be($me)->post(Resolver::resolveUrlGenerator()->action(MeUpdateController::class), [
            'email' => $me->getEmail(),
            'locale' => 'en',
        ]);

        $response->assertOk();
    }

    public function test_unauthenticated_user_cannot_update_profile(): void
    {
        $response = $this->post(Resolver::resolveUrlGenerator()->action(MeUpdateController::class), [
            'email' => 'updated@example.com',
            'locale' => 'en',
        ]);

        $response->assertUnauthorized();
    }

    public function test_validation_fails_with_invalid_data(): void
    {
        $me = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $response = $this->be($me)->postJson(Resolver::resolveUrlGenerator()->action(MeUpdateController::class), [
            'email' => 'invalid-email',
            'locale' => 'invalid-locale',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'email',
            'locale',
        ]);
    }

    public function test_email_must_be_unique(): void
    {
        $me = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $existingUser = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $response = $this->be($me)->postJson(Resolver::resolveUrlGenerator()->action(MeUpdateController::class), [
            'email' => $existingUser->getEmail(),
        ]);

        $response->assertUnprocessable();
    }

    public function test_update_is_rate_limited_after_max_attempts(): void
    {
        $me = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $url = Resolver::resolveUrlGenerator()->action(MeUpdateController::class);

        for ($i = 0; $i < 5; ++$i) {
            $response = $this->be($me)->postJson($url, [
                'email' => "test{$i}@example.com",
                'locale' => 'en',
            ]);
            $response->assertOk();
        }

        $response = $this->be($me)->postJson($url, [
            'email' => 'throttled@example.com',
            'locale' => 'en',
        ]);

        $response->assertTooManyRequests();
    }
}
