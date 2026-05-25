<?php
define('DB_HOST', 'sm_mysql');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'db_office_smart');

function getConnection() {
    $c = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($c->connect_error) {
        die(json_encode([
            'success' => false,
            'message' => 'DB error: ' . $c->connect_error
        ]));
    }
    $c->set_charset('utf8mb4');
    return $c;
}
?>
