<?php
require_once __DIR__.'/../includes/config.php';
require_login();
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/scoring.php';
require_once __DIR__.'/../includes/csrf.php';
verify_csrf();

$attempt_id = (int)($_POST['attempt_id'] ?? 0);

// Fetch attempt and test
$stmt = db_query('SELECT a.test_id, t.base, t.multiplier FROM attempts a JOIN tests t ON a.test_id=t.id WHERE a.id=? AND a.user_id=?', 'ii', [$attempt_id, $_SESSION['user_id']]);
$attempt = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$attempt) { die('Invalid attempt'); }

// Count responses
$stmt2 = db_query('SELECT response, COUNT(*) as c FROM attempt_items WHERE attempt_id=? GROUP BY response', 'i', [$attempt_id]);
$correct = $incorrect = 0;
$result = mysqli_stmt_get_result($stmt2);
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['response'] === 'correct') $correct = $row['c'];
    if ($row['response'] === 'incorrect') $incorrect = $row['c'];
}
$reading_age = compute_reading_age($attempt['base'], $attempt['multiplier'], $correct);

db_query('UPDATE attempts SET completed_at=NOW(), total_correct=?, total_incorrect=?, reading_age_years=? WHERE id=?', 'iidi', [$correct, $incorrect, $reading_age, $attempt_id]);
log_event($_SESSION['user_id'], 'attempt_finished', 'attempt_id='.$attempt_id);
echo json_encode(['attempt_id' => $attempt_id]);
?>
