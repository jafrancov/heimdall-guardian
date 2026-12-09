<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', '1');
ini_set('session.use_strict_mode', true);
ini_set('session.use_only_cookies', 1);

session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_set_cookie_params(3600, '/', 'example.test', true, true);

setcookie('prefs', 'dark', time() + 3600, '/', 'example.test', true, true);
setcookie('prefs', 'dark', ['expires' => time() + 3600, 'httponly' => true]);
setcookie('session_token', $value, ['httponly' => true, 'secure' => true]);
setcookie('session_token', $value, time() + 3600, '/', 'example.test', true, true);
// Not a session cookie: a plain preference is out of scope without httponly.
setcookie('theme', 'dark');
