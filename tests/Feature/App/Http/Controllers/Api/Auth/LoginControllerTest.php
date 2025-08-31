<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\Auth\LoginController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login(): void
    {
        $me = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $data = [
            'email' => $me->getEmail(),
            'password' => UserFactory::$password,
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(LoginController::class), $data);

        $response->assertOk();

        $response->assertCookie(Resolver::resolveDatabaseTokenGuard($me->getTable())->cookieName());

        $this->assertAuthenticatedAs($me);
    }
}
