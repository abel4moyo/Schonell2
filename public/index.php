<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/utils.php';
require_once __DIR__.'/../includes/csrf.php';

$p = $_GET['p'] ?? 'dashboard';

switch ($p) {
    case 'login':
        require 'login.php';
        break;
    case 'register':
        require 'register.php';
        break;
    case 'dashboard':
        require_login();
        require 'dashboard.php';
        break;
    case 'take_test':
        require_login();
        require 'take_test.php';
        break;
    default:
        echo 'Page not found';
}
?>
