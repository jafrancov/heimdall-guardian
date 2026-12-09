<?php
if (filter_input(INPUT_POST, 'login')) {
    $user = filter_input(INPUT_POST, 'user');
    $passwd = filter_input(INPUT_POST, 'password');
    $aUser = $USERS->get_permisions($user, $passwd);
    if ($aUser != false) {
        session_start();
        session_regenerate_id(true);
        $_SESSION['iduser'] = $aUser['iduser'];
        $_SESSION['user'] = $aUser['user'];
    }
}

function sign_in($users)
{
    $account = $users->find($_POST['username'], $_POST['contrasena']);
    if ($account) {
        session_regenerate_id(true);
        $_SESSION['account'] = $account['id'];
    }
}

// No password read: a language preference.
function set_language()
{
    $_SESSION['lang'] = filter_input(INPUT_POST, 'lang');
}
