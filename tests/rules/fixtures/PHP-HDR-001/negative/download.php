<?php
// Fixed headers, encoded or cleaned values, and redirects.
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="report.pdf"');
header('Content-Disposition: attachment; filename*=UTF-8\'\'' . rawurlencode($_POST['name']));
header('X-Report-Id: ' . intval($_GET['id']));
header('X-Report-Id: ' . (int) $_GET['id']);
$safe = preg_replace('/[^A-Za-z0-9_.-]/', '', $_POST['name']);
header('Content-Disposition: attachment; filename="' . $safe . '"');
// Redirects belong to the redirect rules.
header('Location: ' . $_GET['next']);
header("Location: $_GET[next]");
