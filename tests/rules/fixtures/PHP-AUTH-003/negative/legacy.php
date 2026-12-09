<?php
session_start();
$row = $db->query("SELECT id, pass FROM users")->fetch();
if ($row['pass'] === md5($_POST['pass'])) {
    $_SESSION['legacy_user'] = $row['id'];
    session_regenerate_id();
}
// Not a login: a counter, kept in its own function.
function count_visit()
{
    if ($_POST['n'] == 1) {
        $_SESSION['n'] = 1;
    }
}
