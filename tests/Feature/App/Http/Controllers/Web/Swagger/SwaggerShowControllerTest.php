<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Web\Swagger;

use App\Http\Controllers\Web\Swagger\SwaggerShowController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Tests\TestCase;

class SwaggerShowControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_v1_spec(): void
    {
        $query = [];

        $response = $this->get(Resolver::resolveUrlGenerator()->action(SwaggerShowController::class, $query));

        $response->assertOk();

        $response->assertViewIs('swagger');
    }
}
