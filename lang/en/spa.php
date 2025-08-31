<?php

declare(strict_types=1);

use Thinkycz\LaravelCore\Support\Config;

$config = Config::inject();

$url = $config->assertString('spa.url.en');

return [
    'url' => $url,
    'register_url' => "{$url}/register",
    'password_init_url' => "{$url}/password-init",
    'password_reset_url' => "{$url}/password-reset",
    'email_verification_url' => "{$url}/email-verification",
];
