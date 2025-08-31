<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Password;

use App\Http\Controllers\Api\Password\PasswordUpdateController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class PasswordUpdateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_password(): void
    {
        $user = Typer::assertInstance(
            UserFactory::new()->createOne([
                'password' => 'old_password',
            ]),
            User::class,
        );

        $data = [
            'password' => 'old_password',
            'new_password' => 'new_password',
        ];

        $response = $this->be($user)->postJson(Resolver::resolveUrlGenerator()->action(PasswordUpdateController::class), $data);

        $response->assertNoContent();

        $user->refresh();

        static::assertTrue(Resolver::resolveHasher()->check('new_password', $user->getAuthPassword()));
    }

    public function test_password_update_fails_with_incorrect_current_password(): void
    {
        $user = Typer::assertInstance(
            UserFactory::new()->createOne([
                'password' => 'old_password',
            ]),
            User::class,
        );

        $data = [
            'current_password' => 'wrong_password',
            'new_password' => 'new_password',
        ];

        $response = $this->be($user)->postJson(Resolver::resolveUrlGenerator()->action(PasswordUpdateController::class), $data);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('current_password');
    }

    public function test_password_update_requires_valid_data(): void
    {
        $user = Typer::assertInstance(
            UserFactory::new()->createOne(),
            User::class,
        );
        $response = $this->be($user)->postJson(Resolver::resolveUrlGenerator()->action(PasswordUpdateController::class));

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'password',
            'new_password',
        ]);
    }

    public function test_unauthenticated_user_cannot_update_password(): void
    {
        $data = [
            'current_password' => 'old_password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(PasswordUpdateController::class), $data);

        $response->assertUnauthorized();
    }
}
