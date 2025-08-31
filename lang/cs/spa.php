<?php

declare(strict_types=1);

use Thinkycz\LaravelCore\Support\Config;

$config = Config::inject();

$url = $config->assertString('spa.url.cs');

return [
    'url' => $url,
    'register_url' => "{$url}/registrace",
    'password_init_url' => "{$url}/nastaveni-hesla",
    'password_reset_url' => "{$url}/obnoveni-hesla",
    'email_verification_url' => "{$url}/overeni-emailu",
];
