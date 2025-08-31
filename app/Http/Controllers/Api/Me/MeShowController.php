<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Me;

use App\Models\User;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class MeShowController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $auth = User::mustAuth();

        return $auth->meResource()->response();
    }
}
