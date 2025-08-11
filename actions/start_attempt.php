<?php
require_once __DIR__.'/../includes/config.php';
require_login();
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';
verify_csrf();

$test_id = (int)($_POST['test_id'] ?? 0);
db_query('INSERT INTO attempts(user_id, test_id, started_at) VALUES(?,?,NOW())', 'ii', [$_SESSION['user_id'], $test_id]);
$id = mysqli_insert_id(db_connect());
echo json_encode(['attempt_id' => $id]);
?>
