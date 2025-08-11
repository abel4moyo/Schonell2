<?php
if (isset($_SESSION['user_id'])) {
    header('Location: index.php?p=dashboard');
    exit;
}
$message = flash('error');
$success = flash('success');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h1>Register</h1>
<?php if ($message): ?>
<div class="flash error"><?php echo e($message); ?></div>
<?php endif; ?>
<?php if ($success): ?>
<div class="flash success"><?php echo e($success); ?></div>
<?php endif; ?>
<form method="post" action="../actions/register_action.php">
    <?php echo csrf_field(); ?>
    <label>Username <input type="text" name="username"></label><br>
    <label>Password <input type="password" name="password"></label><br>
    <label>Confirm Password <input type="password" name="password2"></label><br>
    <button type="submit">Register</button>
</form>
<p><a href="index.php?p=login">Login</a></p>
</body>
</html>
