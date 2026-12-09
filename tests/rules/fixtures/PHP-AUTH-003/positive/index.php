<?php
session_start();
$row = $db->query("SELECT id, pass FROM users")->fetch();
// Script-level login.
if (password_verify($_POST['pass'], $row['pass'])) {
    $_SESSION['user'] = $row['id'];
    $_SESSION['name'] = $row['name'];
    header('Location: /home');
}
