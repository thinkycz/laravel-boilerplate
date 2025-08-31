<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Password;

use App\Models\User;
use Illuminate\Contracts\Auth\PasswordBroker;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Parser;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Thinkycz\LaravelCore\Validation\AuthValidity;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class PasswordForgotController extends AutomaticController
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

        $token = $passwordBroker->createToken($user);

        $user->sendPasswordResetNotification($token);

        return Resolver::resolveResponseFactory()->noContent();
    }

    /**
     * Validate the incoming request.
     */
    protected function validate(ApiFormRequest $request): Parser
    {
        $authValidity = AuthValidity::inject();

        return $request->validate([
            'email' => $authValidity->email()->required(),
        ]);
    }
}
