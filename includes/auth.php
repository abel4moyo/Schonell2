<?php
require_once __DIR__.'/db.php';
require_once __DIR__.'/utils.php';
require_once __DIR__.'/csrf.php';

function find_user_by_username($username) {
    $stmt = db_query('SELECT * FROM users WHERE username=?', 's', [$username]);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function login($username, $password) {
    if (rate_limit_login($username)) {
        flash('error', 'Too many login attempts. Please try again later.');
        return false;
    }
    $user = find_user_by_username($username);
    $success = 0;
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $success = 1;
        log_event($user['id'], 'login_success');
        log_login_attempt($username, 1);
        return $user;
    }
    log_event($user ? $user['id'] : null, 'login_failure');
    log_login_attempt($username, 0);
    flash('error', 'Invalid credentials');
    return false;
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'ADMIN') {
        header('Location: dashboard.php');
        exit;
    }
}

function logout() {
    session_destroy();
}
?>
