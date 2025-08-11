<?php
require_login();
require_once __DIR__.'/../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db_query('SELECT a.*, t.name FROM attempts a JOIN tests t ON a.test_id=t.id WHERE a.id=? AND a.user_id=?', 'ii', [$id, $_SESSION['user_id']]);
$attempt = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$attempt) { die('Not found'); }

$stmt2 = db_query('SELECT ai.response, w.word FROM attempt_items ai JOIN words w ON ai.word_id=w.id WHERE ai.attempt_id=?', 'i', [$id]);
$items = mysqli_stmt_get_result($stmt2);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Attempt <?php echo e($attempt['id']); ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h1>Attempt <?php echo e($attempt['id']); ?></h1>
<p>Reading age: <?php echo e($attempt['reading_age_years']); ?></p>
<table>
<tr><th>Word</th><th>Response</th></tr>
<?php while ($row = mysqli_fetch_assoc($items)): ?>
<tr><td><?php echo e($row['word']); ?></td><td><?php echo e($row['response']); ?></td></tr>
<?php endwhile; ?>
</table>
<p><a href="index.php?p=dashboard">Back to dashboard</a></p>
</body>
</html>
