<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Me;

use App\Http\Controllers\Api\Me\MeDestroyController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class MeDestroyControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_delete_their_account(): void
    {
        $me = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $response = $this->be($me)->postJson(Resolver::resolveUrlGenerator()->action(MeDestroyController::class));

        $response->assertNoContent();

        $this->assertDatabaseMissing('users', ['id' => $me->getKey()]);
    }

    public function test_unauthenticated_user_cannot_delete_account(): void
    {
        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(MeDestroyController::class));

        $response->assertUnauthorized();
    }
}
