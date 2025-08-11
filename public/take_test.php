<?php
require_login();
require_once __DIR__.'/../includes/db.php';

// Fetch active test and words
$stmt = db_query("SELECT * FROM tests WHERE is_active=1 LIMIT 1");
$test = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$test) { die('No active test'); }

$stmt2 = db_query("SELECT id, word FROM words WHERE test_id=? ORDER BY grade_level ASC, order_index ASC", 'i', [$test['id']]);
$words = [];
$result = mysqli_stmt_get_result($stmt2);
while ($row = mysqli_fetch_assoc($result)) { $words[] = $row; }
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Take Test</title>
<link rel="stylesheet" href="assets/css/style.css">
<script>
let words = <?php echo json_encode($words); ?>;
let attemptId = null;
let current = 0;
let consecutiveIncorrect = 0;
const stopRule = <?php echo (int)$test['stop_rule_consecutive_errors']; ?>;

async function startAttempt() {
    const fd = new FormData();
    fd.append('test_id', '<?php echo $test['id']; ?>');
    fd.append('csrf_token', '<?php echo csrf_token(); ?>');
    const res = await fetch('../actions/start_attempt.php', {method:'POST', body: fd});
    const data = await res.json();
    attemptId = data.attempt_id;
    showWord();
}

async function sendResponse(resp) {
    const word = words[current];
    const fd = new FormData();
    fd.append('attempt_id', attemptId);
    fd.append('word_id', word.id);
    fd.append('response', resp);
    fd.append('csrf_token', '<?php echo csrf_token(); ?>');
    await fetch('../actions/save_response.php', {method:'POST', body: fd});
    if (resp === 'incorrect') {
        consecutiveIncorrect++;
    } else {
        consecutiveIncorrect = 0;
    }
    current++;
    if (consecutiveIncorrect >= stopRule || current >= words.length) {
        finishAttempt();
    } else {
        showWord();
    }
}

function showWord() {
    document.getElementById('word').textContent = words[current].word;
    document.getElementById('progress').textContent = (current+1) + '/' + words.length;
}

async function finishAttempt() {
    const fd = new FormData();
    fd.append('attempt_id', attemptId);
    fd.append('csrf_token', '<?php echo csrf_token(); ?>');
    const res = await fetch('../actions/finish_attempt.php', {method:'POST', body: fd});
    const data = await res.json();
    window.location = 'attempt.php?id=' + data.attempt_id;
}

document.addEventListener('keydown', e => {
    if (e.key === 'c' || e.key === 'C') sendResponse('correct');
    if (e.key === 'i' || e.key === 'I') sendResponse('incorrect');
    if (e.key === 's' || e.key === 'S') sendResponse('skipped');
});

window.onload = startAttempt;
</script>
</head>
<body>
<h1>Schonell Test</h1>
<div id="progress"></div>
<div id="word" style="font-size:48px;"></div>
<div>
    <button onclick="sendResponse('correct')">Correct (C)</button>
    <button onclick="sendResponse('incorrect')">Incorrect (I)</button>
    <button onclick="sendResponse('skipped')">Skip (S)</button>
</div>
</body>
</html>
