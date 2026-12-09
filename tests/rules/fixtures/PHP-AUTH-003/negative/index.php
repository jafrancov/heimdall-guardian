<?php
session_start();
$row = $db->query("SELECT id, pass FROM users")->fetch();
if (password_verify($_POST['pass'], $row['pass'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = $row['id'];
    $_SESSION['name'] = $row['name'];
}
