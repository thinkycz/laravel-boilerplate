<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Password;

use App\Models\User;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Parser;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Validation\AuthValidity;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class PasswordUpdateController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $user = User::mustAuth();

        $validated = $this->validate($request);

        $hasher = Resolver::resolveHasher();

        $passwordMatches = $hasher->check($validated->assertString('password'), $user->getAuthPassword());

        if ($passwordMatches === false) {
            $request->thrower()
                ->error('password', 'auth.password')
                ->throw();
        }

        $user->update([
            'password' => $hasher->make($validated->assertString('new_password')),
        ]);

        return Resolver::resolveResponseFactory()->noContent();
    }

    /**
     * Validate the incoming request.
     */
    protected function validate(ApiFormRequest $request): Parser
    {
        $authValidity = AuthValidity::inject();

        return $request->validate([
            'password' => $authValidity->password()->required(),
            'new_password' => $authValidity->password()->required(),
        ]);
    }
}
