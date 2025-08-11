<?php
require_once __DIR__.'/db.php';

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
    }
    return null;
}

function paginator($total, $per_page, $page) {
    $total_pages = ceil($total / $per_page);
    return ['total_pages' => $total_pages, 'page' => $page];
}

function rate_limit_login($username) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $window = 15; // minutes
    $limit = 5;
    db_query('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL ? MINUTE)', 'i', [$window]);
    $stmt = db_query('SELECT COUNT(*) FROM login_attempts WHERE ip=? AND username=? AND success=0', 'ss', [$ip, $username]);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0] ?? 0;
    if ($count >= $limit) {
        return true;
    }
    return false;
}

function log_login_attempt($username, $success) {
    $ip = $_SERVER['REMOTE_ADDR'];
    db_query('INSERT INTO login_attempts(ip, username, attempted_at, success) VALUES(?,?,NOW(),?)', 'ssi', [$ip, $username, $success]);
}

function log_event($user_id, $event, $details = '') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    db_query('INSERT INTO audit_logs(user_id, event, details, ip, created_at) VALUES(?,?,?,?,NOW())', 'isss', [$user_id, $event, $details, $ip]);
}
?>
