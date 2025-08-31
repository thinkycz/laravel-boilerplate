<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Me;

use App\Http\Controllers\Api\Me\MeShowController;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Tests\TestCase;

class MeShowControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_their_profile(): void
    {
        $me = Typer::assertInstance(UserFactory::new()->createOne(), User::class);

        $response = $this->be($me)->getJson(Resolver::resolveUrlGenerator()->action(MeShowController::class));

        $response->assertOk();
    }

    public function test_unauthenticated_user_cannot_view_profile(): void
    {
        $response = $this->getJson(Resolver::resolveUrlGenerator()->action(MeShowController::class));

        $response->assertUnauthorized();
    }
}
