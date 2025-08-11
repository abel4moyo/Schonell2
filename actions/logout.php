<?php
require_once __DIR__.'/../includes/config.php';
logout();
header('Location: ../public/index.php?p=login');
?>
