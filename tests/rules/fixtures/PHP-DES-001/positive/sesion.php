<?php
$carrito = unserialize($_COOKIE['carrito']);
$datos = base64_decode($_POST['datos']);
$objeto = unserialize($datos);

$a = unserialize(filter_input(INPUT_POST, 'estado'));
$b = unserialize($_SERVER['HTTP_X_STATE']);
$c = unserialize(file_get_contents('php://input'));
$d = unserialize(base64_decode($_FILES['dump']['name']));
