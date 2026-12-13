<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();
$success = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = sanitize($_POST['title']??'');
    $content = sanitize($_POST['content']??'');
    if ($title && $content) {
        $db->prepare("INSERT INTO notices (title,content) VALUES (?,?)")->execute([$title,$content]);
        $success = 'Notice added';
    }
}
if (isset($_GET['del'])) { $db->prepare("DELETE FROM notices WHERE id=?")->execute([(int)$_GET['del']]); header('Location: notices.php'); exit; }
$notices = $db->query("SELECT * FROM notices ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Notices</title><link rel="stylesheet" href="../assets/css/style.css">
<style>.layout{display:grid;grid-template-columns:220px 1fr}.side{background:var(--navy);color:white;padding:20px 0}.side a{display:block;color:#cbd5e1;padding:12px 20px;text-decoration:none}.main{padding:30px}</style></head>
<body><div class="layout"><aside class="side"><a href="dashboard.php">Dashboard</a><a href="notices.php">Notices</a><a href="../logout.php">Logout</a></aside>
<main class="main"><h1>Notices</h1><?php if($success) echo "<p style='color:teal'>$success</p>"; ?>
<form method="POST" style="background:white;padding:20px;border-radius:12px;margin-bottom:20px;max-width:600px;">
<input type="text" name="title" placeholder="Title" required style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;">
<textarea name="content" placeholder="Content" required rows="4" style="width:100%;padding:10px;border-radius:8px;"></textarea>
<button class="btn btn-primary">Add Notice</button></form>
<?php foreach($notices as $n): ?>
<div class="card" style="margin:10px 0;"><div class="card-body"><strong><?= sanitize($n['title']) ?></strong> <a href="?del=<?= $n['id'] ?>" style="color:red;float:right;">Delete</a></div></div>
<?php endforeach; ?></main></div></body></html>
