<?php
if (isset($_SESSION['user_id'])) {
    header('Location: index.php?p=dashboard');
    exit;
}
$message = flash('error');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h1>Login</h1>
<?php if ($message): ?>
<div class="flash error"><?php echo e($message); ?></div>
<?php endif; ?>
<form method="post" action="../actions/login_action.php">
    <?php echo csrf_field(); ?>
    <label>Username <input type="text" name="username"></label><br>
    <label>Password <input type="password" name="password"></label><br>
    <button type="submit">Login</button>
</form>
<p><a href="index.php?p=register">Register</a></p>
</body>
</html>
