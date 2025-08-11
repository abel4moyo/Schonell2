<?php
require_login();
$message = flash('success');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h1>Dashboard</h1>
<nav>
    <a href="index.php?p=dashboard">Dashboard</a> |
    <a href="index.php?p=take_test">Take Test</a> |
    <a href="profile.php">Profile</a> |
    <a href="../actions/logout.php">Logout</a>
</nav>
<?php if ($message): ?>
<div class="flash success"><?php echo e($message); ?></div>
<?php endif; ?>
<p>Welcome!</p>
<p><a href="index.php?p=take_test">Start Test</a></p>
</body>
</html>
