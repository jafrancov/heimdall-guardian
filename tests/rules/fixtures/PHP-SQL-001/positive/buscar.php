<?php
$id = $_GET['id'];
$resultado = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id = " . $id);
$filas = $pdo->query("SELECT * FROM pagos WHERE folio = '" . $_POST['folio'] . "'");
pg_query($db, "SELECT * FROM predios WHERE clave = '{$_REQUEST['clave']}'");

// Wider request sources.
$tipo = filter_input(INPUT_GET, 'tipo');
mysqli_query($conexion, "SELECT * FROM tipos WHERE clave = '" . $tipo . "'");
mysqli_query($conexion, "SELECT * FROM adjuntos WHERE nombre = '" . $_FILES['doc']['name'] . "'");
mysqli_query($conexion, "SELECT * FROM visitas WHERE agente = '" . $_SERVER['HTTP_USER_AGENT'] . "'");
$cabeceras = getallheaders();
mysqli_query($conexion, "SELECT * FROM tokens WHERE valor = '" . $cabeceras['X-Token'] . "'");
$crudo = file_get_contents('php://input');
mysqli_query($conexion, "SELECT * FROM cola WHERE cuerpo = '" . $crudo . "'");
