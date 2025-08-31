<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Password;

use App\Models\User;
use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Support\Str;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Parser;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Thinkycz\LaravelCore\Validation\AuthValidity;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class PasswordResetController extends AutomaticController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
        $passwordBroker = Resolver::resolvePasswordBroker();

        $userProvider = Resolver::resolveEloquentUserProvider();

        $validated = $this->validate($request);

        $user = Typer::assertNullableInstance($userProvider->retrieveByCredentials([
            'email' => $validated->assertString('email'),
        ]), User::class);

        if ($user === null) {
            $request->thrower()
                ->error('email', PasswordBroker::INVALID_USER)
                ->throw();
        }

        $tokenExists = $passwordBroker->tokenExists($user, $validated->assertString('token'));

        if ($tokenExists === false) {
            $request->thrower()
                ->error('token', PasswordBroker::INVALID_TOKEN)
                ->throw();
        }

        $user->update([
            'password' => Resolver::resolveHasher()->make($validated->assertString('password')),
        ]);

        if ($user->getRememberToken() !== '') {
            $userProvider->updateRememberToken($user, Str::random(60));
        }

        $user->databaseTokens()->getQuery()->delete();

        $passwordBroker->deleteToken($user);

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
            'token' => $authValidity->passwordResetToken()->required(),
            'email' => $authValidity->email()->required(),
            'password' => $authValidity->password()->required(),
        ]);
    }
}
