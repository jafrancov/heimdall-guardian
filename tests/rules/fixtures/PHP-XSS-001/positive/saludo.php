<?php
echo "Hola " . $_GET['nombre'];
$mensaje = $_POST['mensaje'];
print($mensaje);

// A text/html header does not make the output safe.
header('Content-Type: text/html; charset=utf-8');
echo $_GET['titulo'];

function sin_cabecera() {
    // json_encode does not escape "<" and no JSON header was sent.
    echo json_encode(array('q' => $_GET['q']));
}

// Wider request sources.
$q = filter_input(INPUT_GET, 'q');
echo "Busqueda: " . $q;
echo $_FILES['doc']['name'];
echo $_SERVER['HTTP_REFERER'];
echo $_SERVER['REQUEST_URI'];
$todas = getallheaders();
echo $todas['X-Forwarded-Host'];
echo file_get_contents('php://input');
