<?php

declare(strict_types=1);

use Thinkycz\LaravelCore\Support\Resolver;

Resolver::resolveRouteRegistrar()
    ->get('api/v1/spec', App\Http\Controllers\Web\Swagger\SwaggerShowController::class)
    ->defaults('url', Resolver::resolveUrlGenerator()->asset('docs/openapi_v1.json'));
