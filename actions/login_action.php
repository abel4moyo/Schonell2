<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/csrf.php';
verify_csrf();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$user = login($username, $password);
if ($user) {
    if ($user['force_password_change']) {
        header('Location: ../public/profile.php');
    } else {
        header('Location: ../public/index.php?p=dashboard');
    }
    exit;
} else {
    header('Location: ../public/index.php?p=login');
    exit;
}
?>
