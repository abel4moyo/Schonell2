<?php
require_login();
$message = flash('error');
$success = flash('success');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Profile</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h1>Change Password</h1>
<?php if ($message): ?><div class="flash error"><?php echo e($message); ?></div><?php endif; ?>
<?php if ($success): ?><div class="flash success"><?php echo e($success); ?></div><?php endif; ?>
<form method="post" action="../actions/profile_action.php">
    <?php echo csrf_field(); ?>
    <label>New Password <input type="password" name="password"></label><br>
    <label>Confirm Password <input type="password" name="password2"></label><br>
    <button type="submit">Change</button>
</form>
<p><a href="index.php?p=dashboard">Back</a></p>
</body>
</html>
