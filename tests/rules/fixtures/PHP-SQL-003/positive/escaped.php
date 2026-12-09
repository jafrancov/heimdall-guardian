<?php
$n = mysqli_real_escape_string($c, $_POST['n']);
mysqli_query($c, "SELECT * FROM users WHERE name = '$n'");

class ModelUsers {
    public function find($x) {
        return $this->db->query("SELECT * FROM users WHERE name = '" . $this->esc($x) . "'");
    }

    public function by_code($code) {
        $q = addslashes($code);
        return $this->DB->query("SELECT * FROM t WHERE code = '" . $q . "'");
    }

    public function prepared_text($name) {
        $safe = $this->DB->real_escape_string($name);
        // The escaped value is pasted into the text of a prepared statement.
        return $this->DB->prepare("SELECT * FROM t WHERE name = '$safe' AND id = ?");
    }
}

function legacy($conn, $text) {
    $t = mysql_real_escape_string($text);
    $stmt = mysqli_prepare($conn, "SELECT * FROM t WHERE x = '" . $t . "'");
    return $stmt;
}
