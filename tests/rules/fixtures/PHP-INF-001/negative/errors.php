<?php
$r = mysqli_query($c, "SELECT 1");
if (!$r) {
    error_log("query failed: " . mysqli_error($c));
    echo 'Internal error';
}

try {
    run();
} catch (Exception $e) {
    error_log($e->getMessage());
    write_log($e->getTraceAsString());
    echo 'Internal error';
    http_response_code(500);
}

try {
    run();
} catch (Exception $e) {
    echo json_encode(['error' => 'Request failed', 'code' => $e->getCode()]);
}

error_reporting(E_ALL);
ini_set('display_errors', '0');
var_dump($config);
print_r($_SERVER['SERVER_NAME']);
