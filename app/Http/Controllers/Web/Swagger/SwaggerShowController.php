<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Swagger;

use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class SwaggerShowController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): SymfonyResponse
    {
        $route = Resolver::resolveRoute();

        $url = Typer::assertString($route->parameter('url'));

        return Resolver::resolveResponseFactory()->view('swagger', [
            'url' => $url,
        ]);
    }
}
