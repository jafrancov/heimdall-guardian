<?php
function find_bound($c, $name) {
    $stmt = $c->prepare("SELECT * FROM users WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    return $stmt->get_result();
}

function find_pdo($pdo, $x) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE name = :n");
    $stmt->execute([':n' => $x]);
    return $stmt->fetchAll();
}

function by_id($c, $id) {
    $id = (int) $id;
    return mysqli_query($c, "SELECT * FROM users WHERE id = " . $id);
}

function by_number($c, $v) {
    return mysqli_query($c, "SELECT * FROM t WHERE v = " . intval(mysqli_real_escape_string($c, $v)));
}

function constant_query($c) {
    return mysqli_query($c, "SELECT COUNT(*) FROM users");
}

function escaped_for_html($s) {
    // Escaping for output, not for SQL.
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

class Connections {
    private $mysqli_esc;

    public function warm() {
        // The property name contains "esc" but the call is not an escaping function.
        $this->mysqli_esc->query("SET collation_connection = 'utf8mb4_spanish_ci'");
    }
}
