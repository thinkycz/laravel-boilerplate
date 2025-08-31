<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\Auth\LogoutController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class LogoutControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_logout(): void
    {
        $user = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $response = $this->be($user)->postJson(Resolver::resolveUrlGenerator()->action(LogoutController::class));

        $response->assertNoContent();

        $this->assertGuest();
    }

    public function test_unauthenticated_user_can_not_access_logout(): void
    {
        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(LogoutController::class));

        $response->assertUnauthorized();

        $this->assertGuest();
    }
}
