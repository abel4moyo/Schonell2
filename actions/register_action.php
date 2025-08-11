<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/utils.php';
require_once __DIR__.'/../includes/csrf.php';
verify_csrf();

$username = trim($_POST['username'] ?? '');
$pass = $_POST['password'] ?? '';
$pass2 = $_POST['password2'] ?? '';

if ($pass !== $pass2) {
    flash('error', 'Passwords do not match');
    header('Location: ../public/index.php?p=register');
    exit;
}

$stmt = db_query('SELECT id FROM users WHERE username=?', 's', [$username]);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
    flash('error', 'Username already taken');
    header('Location: ../public/index.php?p=register');
    exit;
}
$hash = password_hash($pass, PASSWORD_DEFAULT);
db_query('INSERT INTO users(username, password_hash, role, created_at, updated_at) VALUES(?,?,"USER",NOW(),NOW())', 'ss', [$username, $hash]);
flash('success', 'Registration successful. Please login.');
log_event(mysqli_insert_id(db_connect()), 'register');
header('Location: ../public/index.php?p=login');
?>
