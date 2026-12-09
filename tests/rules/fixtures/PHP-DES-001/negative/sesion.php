<?php
$carrito = json_decode($_COOKIE['carrito'], true);
$cache = unserialize(file_get_contents(__DIR__ . '/cache.bin'));

$n = unserialize(filter_input(INPUT_POST, 'estado', FILTER_VALIDATE_INT));
$s = unserialize($_SERVER['SERVER_SOFTWARE']);
