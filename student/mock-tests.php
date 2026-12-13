<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Mock Tests</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<nav class="navbar"><div class="nav-container"><a href="dashboard.php">Dashboard</a></div></nav>
<section class="section"><div class="container">
<h2 style="color:var(--navy);">Online Mock Tests</h2>
<div class="card-grid" style="margin-top:30px;">
<div class="card"><div class="card-body"><h3>Accounting Mock Test</h3><p>Random questions from question bank</p><a href="start-test.php?dept=Accounting" class="btn btn-primary">Start</a></div></div>
<div class="card"><div class="card-body"><h3>German Mock Test</h3><p>Random questions from question bank</p><a href="start-test.php?dept=German" class="btn btn-primary">Start</a></div></div>
<div class="card"><div class="card-body"><h3>Korean Mock Test</h3><p>Random questions from question bank</p><a href="start-test.php?dept=Korean" class="btn btn-primary">Start</a></div></div>
</div>
</div></section>
</body></html>
