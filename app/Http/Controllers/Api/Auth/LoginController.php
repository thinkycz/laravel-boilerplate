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

class LoginController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $validated = $this->validate($request);

        $password = $validated->assertString('password');

        $credentials = [
            'email' => $validated->assertString('email'),
        ];

        $user = Resolver::resolveEloquentUserProvider()->retrieveByCredentials($credentials);

        if ($user instanceof User === false) {
            $request->thrower()
                ->errors(\array_keys($credentials), 'auth.failed')
                ->throw();
        }

        $passwordMatches = Resolver::resolveHasher()->check($password, $user->getAuthPassword());

        if ($passwordMatches === false) {
            $request->thrower()
                ->error('password', 'auth.password')
                ->throw();
        }

        Resolver::resolveDatabaseTokenGuard()->login($user);

        return $user->meResource()->response();
    }

    /**
     * Validate the incoming request.
     */
    protected function validate(ApiFormRequest $request): Parser
    {
        $authValidity = AuthValidity::inject();

        return $request->validate([
            'email' => $authValidity->email()->required(),
            'password' => $authValidity->password()->required(),
        ]);
    }
}
