<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Resolver;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class LogoutController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $user = User::mustAuth();

        $guard = Resolver::resolveDatabaseTokenGuard($user->getTable());

        $guard->logout();

        return Resolver::resolveResponseFactory()->noContent();
    }
}
