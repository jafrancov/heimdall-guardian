<?php
// Session cookie settings that weaken the cookie.
ini_set('session.cookie_httponly', 0);
ini_set('session.cookie_secure', 'off');
ini_set("session.use_strict_mode", false);
ini_set('session.use_only_cookies', '0');

// Options array without 'httponly'.
session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'secure' => true,
]);
// Options array with 'httponly' => false.
session_set_cookie_params(['lifetime' => 0, 'httponly' => false]);

// Positional form: fifth argument (httponly) false.
session_set_cookie_params(3600, '/', 'example.test', true, false);
// Positional form: httponly omitted.
session_set_cookie_params(3600, '/', 'example.test', true);

// Seven positional arguments, httponly false.
setcookie('prefs', 'dark', time() + 3600, '/', 'example.test', true, false);
// Options array with 'httponly' => false.
setcookie('prefs', 'dark', ['expires' => time() + 3600, 'httponly' => false]);
// Session-like cookie name without HttpOnly.
setcookie('session_token', $value, time() + 3600, '/');
setcookie('remember_me', $value);
