<?php
// Login that checks the password in a model call, then stores the user.
if (filter_input(INPUT_POST, 'login')) {
    $user = filter_input(INPUT_POST, 'user');
    $passwd = filter_input(INPUT_POST, 'password');
    $aUser = $USERS->get_permisions($user, $passwd);
    if ($aUser != false) {
        session_start();
        $_SESSION['iduser'] = $aUser['iduser'];
        $_SESSION['user'] = $aUser['user'];
    }
}

function sign_in($users)
{
    $account = $users->find($_POST['username'], $_POST['contrasena']);
    if ($account) {
        $_SESSION['account'] = $account['id'];
    }
}
