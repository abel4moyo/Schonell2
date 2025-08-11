<?php
require_once __DIR__.'/config.php';

function db_connect() {
    static $conn;
    if ($conn === NULL) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$conn) {
            die('Database connection error: '.mysqli_connect_error());
        }
        mysqli_set_charset($conn, 'utf8mb4');
    }
    return $conn;
}

function db_query($sql, $types = '', $params = []) {
    $conn = db_connect();
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt === false) {
        error_log('Prepare failed: '.mysqli_error($conn));
        return false;
    }
    if ($types && $params) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    if (!mysqli_stmt_execute($stmt)) {
        error_log('Execute failed: '.mysqli_stmt_error($stmt));
        return false;
    }
    return $stmt;
}
?>
