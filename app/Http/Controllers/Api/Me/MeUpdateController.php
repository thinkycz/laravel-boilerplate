<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Me;

use App\Models\User;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Parser;
use Thinkycz\LaravelCore\Validation\AuthValidity;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class MeUpdateController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $user = User::mustAuth();

        $validated = $this->validate($request);

        $user->update($validated->toArray());

        return $user->meResource()->response();
    }

    /**
     * Validate the incoming request.
     */
    protected function validate(ApiFormRequest $request): Parser
    {
        $authValidity = AuthValidity::inject();

        $validated = $request->validate([
            'email' => $authValidity->email()->unique('users', 'email', User::mustAuth()->getKey())->nullable()->filled(),
            'locale' => $authValidity->locale()->nullable()->filled(),
        ]);

        $this->hit($this->limit());

        return $validated;
    }
}
