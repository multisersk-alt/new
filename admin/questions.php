<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();
$success = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $dept = sanitize($_POST['department']??'');
    $q = sanitize($_POST['question']??'');
    $o1 = sanitize($_POST['o1']??'');
    $o2 = sanitize($_POST['o2']??'');
    $correct = (int)($_POST['correct']??1);
    if ($q && $o1 && $o2) {
        $db->prepare("INSERT INTO questions (department,question_text) VALUES (?,?)")->execute([$dept,$q]);
        $qid = $db->lastInsertId();
        $db->prepare("INSERT INTO question_options (question_id,option_text,is_correct) VALUES (?,?,?)")->execute([$qid,$o1,$correct==1?1:0]);
        $db->prepare("INSERT INTO question_options (question_id,option_text,is_correct) VALUES (?,?,?)")->execute([$qid,$o2,$correct==2?1:0]);
        $success = 'Question added successfully';
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Question Bank</title><link rel="stylesheet" href="../assets/css/style.css">
<style>.layout{display:grid;grid-template-columns:220px 1fr}.side{background:var(--navy);color:white;padding:20px 0}.side a{display:block;color:#cbd5e1;padding:12px 20px;text-decoration:none}.main{padding:30px}</style></head>
<body><div class="layout"><aside class="side"><a href="dashboard.php">Dashboard</a><a href="questions.php">Questions</a><a href="../logout.php">Logout</a></aside>
<main class="main"><h1>Question Bank</h1><?php if($success) echo "<p style='color:teal'>$success</p>"; ?>
<form method="POST" style="background:white;padding:20px;border-radius:12px;max-width:700px;">
<select name="department" style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;"><option>Accounting</option><option>German</option><option>Korean</option></select>
<textarea name="question" placeholder="Question" required rows="3" style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;"></textarea>
<input type="text" name="o1" placeholder="Option 1" required style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;">
<input type="text" name="o2" placeholder="Option 2" required style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;">
<select name="correct" style="padding:10px;border-radius:8px;"><option value="1">Option 1 is correct</option><option value="2">Option 2 is correct</option></select>
<button class="btn btn-primary" style="margin-top:10px;">Add Question</button>
</form>
</main></div></body></html>
