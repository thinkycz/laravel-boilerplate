<?php

declare(strict_types=1);

namespace Tests\Feature\App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\Auth\RegisterController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Thinkycz\LaravelCore\Support\Resolver;
use Tests\TestCase;

class RegisterControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_credentials(): void
    {
        $data = [
            'email' => 'test@example.com',
            'password' => 'password',
            'locale' => 'en',
        ];

        $response = $this->postJson(Resolver::resolveUrlGenerator()->action(RegisterController::class), $data);

        $response->assertOk();
    }

    public function test_registration_is_rate_limited_after_max_attempts(): void
    {
        $url = Resolver::resolveUrlGenerator()->action(RegisterController::class);

        for ($i = 0; $i < 5; ++$i) {
            $response = $this->postJson($url, [
                'email' => "test{$i}@example.com",
                'password' => 'password',
                'locale' => 'en',
            ]);

            $response->assertOk();
        }

        $response = $this->postJson($url, [
            'email' => 'throttled@example.com',
            'password' => 'password',
            'locale' => 'en',
        ]);

        $response->assertTooManyRequests();
    }
}
