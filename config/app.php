<?php

use App\Core\EnvLoader;

EnvLoader::load(__DIR__ . '/../.env');

$appUrl   = EnvLoader::get('APP_URL', '');
$appEnv   = EnvLoader::get('APP_ENV', 'production');
$appDebug = EnvLoader::bool('APP_DEBUG', false);

// BASE_URL derivada del entorno; fallback al valor legacy si APP_URL no está definida
$baseUrl = $appUrl
    ? rtrim($appUrl, '/') . '/'
    : '/MDEGestorPracs/public/';

define('BASE_URL', $baseUrl);

// CORS: origen permitido derivado de APP_URL
$allowedOrigin = '*';
if ($appUrl) {
    $parsed = parse_url($appUrl);
    if (!empty($parsed['scheme']) && !empty($parsed['host'])) {
        $allowedOrigin = $parsed['scheme'] . '://' . $parsed['host']
            . (isset($parsed['port']) ? ':' . $parsed['port'] : '');
    }
}

return [
    'env'      => $appEnv,
    'debug'    => $appDebug,
    'url'      => $appUrl,
    'base_url' => BASE_URL,

    'cors' => [
        'allowed_origin'  => $allowedOrigin,
        'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'Authorization', 'X-CSRF-Token'],
    ],

    'session' => [
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'httponly' => true,
        'samesite' => 'Strict',
    ],
];
