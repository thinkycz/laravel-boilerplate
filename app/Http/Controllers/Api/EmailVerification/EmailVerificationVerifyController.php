<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\EmailVerification;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Passwords\PasswordBroker;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Services\EmailBrokerService;
use Thinkycz\LaravelCore\Support\Parser;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Thinkycz\LaravelCore\Validation\AuthValidity;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class EmailVerificationVerifyController extends AutomaticController
{
    /**
     * Mark the user's email address as verified.
     */
    public function __invoke(ApiFormRequest $request): SymfonyResponse
    {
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

        if ($user->hasVerifiedEmail()) {
            return Resolver::resolveResponseFactory()->noContent();
        }

        $tokenExists = EmailBrokerService::inject()->validate($user->getTable(), $user->getEmailForVerification(), $validated->assertString('token'));

        if ($tokenExists === false) {
            $request->thrower()
                ->error('token', PasswordBroker::INVALID_TOKEN)
                ->throw();
        }

        $user->markEmailAsVerified();

        Resolver::resolveEventDispatcher()->dispatch(new Verified($user));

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
            'token' => $authValidity->emailVerificationToken()->required(),
        ]);
    }
}
