<?php
// Function-level login, id renewed before storing the user.
function login($pdo, $user, $pass)
{
    $row = $pdo->query("SELECT id, hash FROM users WHERE name = 'x'")->fetch();
    if (password_verify($pass, $row['hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $row['id'];
        return true;
    }
    return false;
}

// Renewed after storing the user.
function login_after($row, $pass)
{
    if (password_verify($pass, $row['hash'])) {
        $_SESSION['user_id'] = $row['id'];
        session_regenerate_id(true);
    }
}

// No password check: just saving a preference.
function remember_theme($theme)
{
    $_SESSION['theme'] = $theme;
}
