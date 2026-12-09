<?php
$r = mysqli_query($c, "SELECT 1") or die("Error: " . mysqli_error($c));
echo "Failed: " . mysql_error();
print("DB said " . $DB->error);
echo json_encode(array('ok' => false, 'detail' => $DB->errorInfo()));

try {
    run();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

try {
    run();
} catch (PDOException $ex) {
    echo json_encode(['error' => $ex->getMessage(), 'trace' => $ex->getTraceAsString()]);
}

try {
    run();
} catch (Throwable $t) {
    printf("Oops %s", $t->getTrace());
    exit($t->getMessage());
}

try {
    run();
} catch (Exception $err) {
    var_dump($err);
}

phpinfo();
debug_print_backtrace();
