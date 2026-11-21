<?php

require_once __DIR__ . '/../config/helpers.php';

ensure_session();

$sessionName = session_name();
$cookieParams = session_get_cookie_params();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    setcookie($sessionName, '', [
        'expires' => time() - 42000,
        'path' => $cookieParams['path'] ?? '/',
        'domain' => $cookieParams['domain'] ?? '',
        'secure' => (bool) ($cookieParams['secure'] ?? false),
        'httponly' => (bool) ($cookieParams['httponly'] ?? true),
        'samesite' => $cookieParams['samesite'] ?? 'Lax',
    ]);
}

session_destroy();

redirect('../index.php');
