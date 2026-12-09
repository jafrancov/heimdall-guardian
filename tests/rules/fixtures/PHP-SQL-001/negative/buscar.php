<?php
$id = intval($_GET['id']);
$resultado = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id = " . $id);
$consulta = $pdo->prepare("SELECT * FROM pagos WHERE folio = ?");
$consulta->execute([$_POST['folio']]);
$todos = $pdo->query("SELECT * FROM pagos");

// Numeric filters and server keys that are not request-controlled.
$n = filter_input(INPUT_GET, 'n', FILTER_VALIDATE_INT);
mysqli_query($conexion, "SELECT * FROM t WHERE n = " . $n);
mysqli_query($conexion, "SELECT * FROM log WHERE host = '" . $_SERVER['SERVER_NAME'] . "'");
