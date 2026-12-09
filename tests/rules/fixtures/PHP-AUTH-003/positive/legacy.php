<?php
session_start();
$row = $db->query("SELECT id, pass FROM users")->fetch();
// Legacy hash comparison.
if ($row['pass'] === md5($_POST['pass'])) {
    $_SESSION['legacy_user'] = $row['id'];
}
