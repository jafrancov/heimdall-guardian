<?php
// Function-level login.
function login($pdo, $user, $pass)
{
    $row = $pdo->query("SELECT id, hash FROM users WHERE name = 'x'")->fetch();
    if (password_verify($pass, $row['hash'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        return true;
    }
    return false;
}

class Auth
{
    public function attempt($row, $pass)
    {
        $ok = password_verify($pass, $row['hash']);
        if ($ok) {
            $_SESSION['uid'] = $row['id'];
        }
        return $ok;
    }
}
