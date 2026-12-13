<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$db = getDB();
$user = $db->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$_SESSION['user_id']]);
$user = $user->fetch();
$notices = $db->query("SELECT * FROM notices WHERE status='published' ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Student Dashboard</title><link rel="stylesheet" href="../assets/css/style.css">
<style>.layout{display:grid;grid-template-columns:200px 1fr}.side{background:var(--navy);color:white;padding:20px 0}.side a{display:block;color:#cbd5e1;padding:12px 20px;text-decoration:none}.main{padding:30px}</style></head>
<body>
<nav class="navbar"><div class="nav-container"><span>Welcome, <?= sanitize($user['full_name']) ?></span><a href="../logout.php" class="btn">Logout</a></div></nav>
<div class="layout">
<aside class="side">
<a href="dashboard.php">Dashboard</a>
<a href="materials.php">Materials</a>
<a href="mock-tests.php">Mock Tests</a>
<a href="history.php">History</a>
<a href="../jobs/">Jobs</a>
</aside>
<main class="main">
<h1 style="color:var(--navy);">Student Dashboard</h1>
<p>Department: <strong><?= sanitize($user['department']??'') ?></strong></p>
<h3 style="margin-top:25px;">Notices</h3>
<?php foreach($notices as $n): ?>
<div class="card" style="margin:10px 0;"><div class="card-body"><strong><?= sanitize($n['title']) ?></strong></div></div>
<?php endforeach; ?>
</main>
</div>
</body></html>
