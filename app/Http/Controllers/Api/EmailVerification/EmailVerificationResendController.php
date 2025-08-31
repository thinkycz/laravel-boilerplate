<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\EmailVerification;

use App\Models\User;
use Illuminate\Auth\Passwords\PasswordBroker;
use Thinkycz\LaravelCore\Http\ApiFormRequest;
use Thinkycz\LaravelCore\Routing\AutomaticController;
use Thinkycz\LaravelCore\Support\Parser;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Typer;
use Thinkycz\LaravelCore\Validation\AuthValidity;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class EmailVerificationResendController extends AutomaticController
{
    /**
     * Resend the email verification notification.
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

        $user->sendEmailVerificationNotification();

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
