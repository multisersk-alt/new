<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$aid = $_SESSION['attempt'] ?? 0;
if (!$aid) { header('Location: mock-tests.php'); exit; }
$db = getDB();
$score = $db->prepare("SELECT COUNT(*) FROM test_answers WHERE attempt_id=? AND is_correct=1");
$score->execute([$aid]); $correct = $score->fetchColumn();
$db->prepare("UPDATE test_attempts SET score=?, status='completed' WHERE id=?")->execute([$correct, $aid]);
unset($_SESSION['attempt'], $_SESSION['questions']);
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Result</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<section class="section"><div class="container" style="max-width:400px;text-align:center;">
<div class="card"><div class="card-body">
<h2 style="color:var(--navy);">Test Complete</h2>
<h1 style="font-size:3rem;color:var(--teal);"><?= $correct ?> / 10</h1>
<a href="dashboard.php" class="btn btn-primary">Dashboard</a>
</div></div>
</div></section>
</body></html>
