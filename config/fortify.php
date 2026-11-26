<?php

use Laravel\Fortify\Features;

return [
    'guard' => 'web',
    'middleware' => ['web'],
    'username' => 'email',
    'lowercase_usernames' => true,
    'home' => '/dashboard',
    'views' => true,
    'limiters' => ['login' => 'login', 'two-factor' => 'two-factor'],
    'features' => [
        Features::resetPasswords(),
        Features::twoFactorAuthentication(['confirm' => true, 'confirmPassword' => true, 'window' => 0]),
    ],
];
