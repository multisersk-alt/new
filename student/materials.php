<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$db = getDB();
$user = $db->prepare("SELECT department FROM users WHERE id=?");
$user->execute([$_SESSION['user_id']]);
$dept = $user->fetchColumn() ?? '';

$materials = $db->prepare("SELECT * FROM materials WHERE status='active' AND (department=? OR department='All') ORDER BY created_at DESC");
$materials->execute([$dept]);
$materials = $materials->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Study Materials</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<nav class="navbar"><div class="nav-container"><a href="dashboard.php">Dashboard</a></div></nav>
<section class="section"><div class="container">
<h2 style="color:var(--navy);">Study Materials</h2>
<p>Materials for: <strong><?= sanitize($dept) ?></strong></p>
<div class="card-grid" style="margin-top:25px;">
<?php if($materials): foreach($materials as $m): ?>
<div class="card"><div class="card-body">
<h3><?= sanitize($m['title']) ?></h3>
<p><?= sanitize($m['description']) ?></p>
<small><?= strtoupper($m['file_type']) ?> • <?= date('d M Y', strtotime($m['created_at'])) ?></small><br>
<a href="../uploads/<?= sanitize($m['file_path']) ?>" class="btn btn-primary" style="margin-top:10px;" target="_blank">Download</a>
</div></div>
<?php endforeach; else: ?>
<p>No materials available for your department yet.</p>
<?php endif; ?>
</div>
</div></section>
</body></html>
