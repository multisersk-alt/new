<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();
$total = $db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$acc = $db->query("SELECT COUNT(*) FROM users WHERE department='Accounting'")->fetchColumn();
$ger = $db->query("SELECT COUNT(*) FROM users WHERE department='German'")->fetchColumn();
$kor = $db->query("SELECT COUNT(*) FROM users WHERE department='Korean'")->fetchColumn();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/css/style.css">
<style>.layout{display:grid;grid-template-columns:220px 1fr;min-height:100vh}.side{background:var(--navy);color:white;padding:20px 0}.side a{display:block;color:#cbd5e1;padding:12px 20px;text-decoration:none}.main{padding:30px;background:#f1f5f9}.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:15px}.stat{background:white;padding:20px;border-radius:12px;text-align:center}</style></head>
<body>
<div class="layout">
<aside class="side">
<h3 style="padding:0 20px 15px;color:#60a5fa;">Admin</h3>
<a href="dashboard.php">Dashboard</a>
<a href="students.php">Students</a>
<a href="notices.php">Notices</a>
<a href="questions.php">Question Bank</a>
<a href="jobs.php">Jobs</a>
<a href="materials.php">Materials</a>
<a href="materials.php">Materials</a>
<a href="jobs.php">Jobs</a>
<a href="../logout.php">Logout</a>
</aside>
<main class="main">
<h1 style="color:var(--navy);">Admin Dashboard</h1>
<div class="stats" style="margin:20px 0;">
<div class="stat"><h2><?= $total ?></h2><p>Students</p></div>
<div class="stat"><h2><?= $acc ?></h2><p>Accounting</p></div>
<div class="stat"><h2><?= $ger ?></h2><p>German</p></div>
<div class="stat"><h2><?= $kor ?></h2><p>Korean</p></div>
</div>
<p>Manage students, notices, questions, materials and jobs from the sidebar.</p>
</main>
</div>
</body></html>
