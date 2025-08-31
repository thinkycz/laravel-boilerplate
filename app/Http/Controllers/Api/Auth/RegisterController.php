<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Parser;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Validation\AuthValidity;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class RegisterController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $validated = $this->validate($request);

        $user = User::create($validated->merge([
            'password' => Resolver::resolveHasher()->make($validated->assertString('password')),
        ])->toArray());

        Resolver::resolveDatabaseTokenGuard()->login($user);

        $user->refresh();

        return $user->meResource()->response();
    }

    /**
     * Validate the incoming request.
     */
    protected function validate(ApiFormRequest $request): Parser
    {
        $authValidity = AuthValidity::inject();

        $validated = $request->validate([
            'email' => $authValidity->email()->unique('users', 'email')->required(),
            'password' => $authValidity->password()->required(),
            'locale' => $authValidity->locale()->required(),
        ]);

        $this->hit($this->limit());

        return $validated;
    }
}
