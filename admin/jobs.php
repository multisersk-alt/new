<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();
$success = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = sanitize($_POST['title']??'');
    $company = sanitize($_POST['company']??'');
    $desc = sanitize($_POST['description']??'');
    if ($title) {
        $db->prepare("INSERT INTO jobs (title,company,description) VALUES (?,?,?)")->execute([$title,$company,$desc]);
        $success = 'Job posted';
    }
}
$jobs = $db->query("SELECT * FROM jobs ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Jobs</title><link rel="stylesheet" href="../assets/css/style.css">
<style>.layout{display:grid;grid-template-columns:220px 1fr}.side{background:var(--navy);color:white;padding:20px 0}.side a{display:block;color:#cbd5e1;padding:12px 20px;text-decoration:none}.main{padding:30px}</style></head>
<body><div class="layout"><aside class="side"><a href="dashboard.php">Dashboard</a><a href="jobs.php">Jobs</a><a href="../logout.php">Logout</a></aside>
<main class="main"><h1>Job Portal</h1><?php if($success) echo "<p style='color:teal'>$success</p>"; ?>
<form method="POST" style="background:white;padding:20px;border-radius:12px;margin-bottom:20px;max-width:600px;">
<input type="text" name="title" placeholder="Job Title" required style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;">
<input type="text" name="company" placeholder="Company" style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;">
<textarea name="description" placeholder="Description" rows="3" style="width:100%;padding:10px;border-radius:8px;"></textarea>
<button class="btn btn-primary">Post Job</button></form>
<?php foreach($jobs as $j): ?>
<div class="card" style="margin:10px 0;"><div class="card-body"><strong><?= sanitize($j['title']) ?></strong> - <?= sanitize($j['company']) ?></div></div>
<?php endforeach; ?></main></div></body></html>
