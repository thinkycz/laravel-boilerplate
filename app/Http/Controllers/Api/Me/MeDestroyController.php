<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Me;

use App\Models\User;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Resolver;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class MeDestroyController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $user = User::mustAuth();

        $guard = Resolver::resolveDatabaseTokenGuard($user->getTable());

        $guard->logout();

        $user->delete();

        return Resolver::resolveResponseFactory()->noContent();
    }
}
