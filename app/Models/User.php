<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Carbon;
use Thinkycz\LaravelCore\Http\JsonApi\JsonApiResource;
use Thinkycz\LaravelCore\Http\JsonApi\ModelResource;
use Thinkycz\LaravelCore\Models\BaseUser;

class User extends BaseUser implements MustVerifyEmail
{
    /**
     * Email getter.
     */
    public function getEmail(): string
    {
        return $this->assertString('email');
    }

    /**
     * Locale getter.
     */
    public function getLocale(): string
    {
        return $this->assertString('locale');
    }

    /**
     * EmailVerifiedAt getter.
     */
    public function getEmailVerifiedAt(): Carbon|null
    {
        return $this->assertNullableCarbon('email_verified_at');
    }

    /**
     * Me resource.
     */
    public function meResource(): JsonApiResource
    {
        return new ModelResource(
            $this,
            static fn(self $resource): array => [
                'email' => $resource->getEmail(),
                'locale' => $resource->getLocale(),
                'email_verified_at' => $resource->getEmailVerifiedAt(),
                'created_at' => $resource->getCreatedAt(),
            ],
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
