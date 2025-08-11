<?php
require_once __DIR__.'/../includes/config.php';
require_login();
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';
verify_csrf();

$attempt_id = (int)($_POST['attempt_id'] ?? 0);
$word_id = (int)($_POST['word_id'] ?? 0);
$response = $_POST['response'] ?? '';

if (!in_array($response, ['correct','incorrect','skipped'])) { exit; }

db_query('INSERT INTO attempt_items(attempt_id, word_id, response, created_at) VALUES(?,?,?,NOW())', 'iis', [$attempt_id, $word_id, $response]);
echo json_encode(['status' => 'ok']);
?>
