<?php
require_once __DIR__.'/../includes/config.php';
require_login();
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/utils.php';
require_once __DIR__.'/../includes/csrf.php';
verify_csrf();

$pass = $_POST['password'] ?? '';
$pass2 = $_POST['password2'] ?? '';
if ($pass !== $pass2) {
    flash('error', 'Passwords do not match');
    header('Location: ../public/profile.php');
    exit;
}
$hash = password_hash($pass, PASSWORD_DEFAULT);
db_query('UPDATE users SET password_hash=?, force_password_change=0, updated_at=NOW() WHERE id=?', 'si', [$hash, $_SESSION['user_id']]);
flash('success', 'Password updated');
header('Location: ../public/profile.php');
?>
