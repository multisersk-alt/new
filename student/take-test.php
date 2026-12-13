<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
if (empty($_SESSION['questions'])) { header('Location: mock-tests.php'); exit; }
$idx = (int)($_GET['q'] ?? 0);
$qs = $_SESSION['questions'];
if ($idx >= count($qs)) { header('Location: finish-test.php'); exit; }
$db = getDB();
$qid = $qs[$idx];
$q = $db->prepare("SELECT * FROM questions WHERE id=?"); $q->execute([$qid]); $question = $q->fetch();
$opts = $db->prepare("SELECT * FROM question_options WHERE question_id=?"); $opts->execute([$qid]); $options = $opts->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $sel = (int)($_POST['opt'] ?? 0);
    $correct = 0;
    foreach ($options as $o) if ($o['id']==$sel && $o['is_correct']) $correct=1;
    $db->prepare("INSERT INTO test_answers (attempt_id,question_id,selected_option_id,is_correct) VALUES (?,?,?,?)")->execute([$_SESSION['attempt'],$qid,$sel,$correct]);
    header('Location: take-test.php?q='.($idx+1)); exit;
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Test</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div style="max-width:700px;margin:40px auto;background:white;padding:30px;border-radius:12px;">
<h3>Question <?= $idx+1 ?> of <?= count($qs) ?></h3>
<p style="margin:20px 0;"><?= sanitize($question['question_text']) ?></p>
<form method="POST">
<?php foreach($options as $o): ?>
<label style="display:block;padding:12px;margin:8px 0;background:#f8fafc;border-radius:8px;">
<input type="radio" name="opt" value="<?= $o['id'] ?>" required> <?= sanitize($o['option_text']) ?>
</label>
<?php endforeach; ?>
<button class="btn btn-primary" style="margin-top:15px;">Next</button>
</form>
</div>
</body></html>
