<?php
// Request data copied into response headers.
header('Content-Disposition: attachment; filename="' . $_POST['name'] . '"');
header("Content-Type: " . $_GET['type']);
header('X-Report-Owner: ' . $_COOKIE['owner']);
$h = getallheaders();
header('X-Forwarded-Name: ' . $h['X-Name']);
$name = $_REQUEST['report'];
header("Content-Disposition: inline; filename=$name.pdf");
