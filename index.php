<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$db = getDB();
$notices = $db->query("SELECT * FROM notices WHERE status='published' ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DOS Multi Services | Learn Skills. Build Careers.</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-container">
      <strong>DOS Multi Services</strong>
      <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="programs.php">Programs</a></li>
        <?php if(isLoggedIn()): ?>
          <li><a href="<?= isAdmin()?'admin/dashboard.php':'student/dashboard.php' ?>" class="btn btn-primary">Dashboard</a></li>
        <?php else: ?>
          <li><a href="login.php" class="btn btn-primary">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <section class="hero">
    <div class="container">
      <h1>Learn Skills.<br>Build Careers.</h1>
      <p>Premium Accounting, German & Korean EPS training in Butwal</p>
      <a href="programs.php" class="btn btn-primary">Explore Courses</a>
      <a href="contact.php" class="btn" style="background:white;color:var(--navy);margin-left:10px;">Contact</a>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-title"><h2>Our Departments</h2></div>
      <div class="card-grid">
        <div class="card"><div class="card-img" style="background-image:url('assets/images/image-3.jpg')"></div><div class="card-body"><h3>Professional Accounting</h3><p>NFRS, Tally, Excel, Taxation</p></div></div>
        <div class="card"><div class="card-img" style="background-image:url('assets/images/image-2.jpg')"></div><div class="card-body"><h3>German A1–B2</h3><p>Goethe exam preparation</p></div></div>
        <div class="card"><div class="card-img" style="background-image:url('assets/images/image-4.jpg')"></div><div class="card-body"><h3>Korean EPS/UBT</h3><p>EPS-TOPIK preparation</p></div></div>
      </div>
    </div>
  </section>

  <?php if($notices): ?>
  <section class="section" style="background:var(--light);">
    <div class="container">
      <div class="section-title"><h2>Latest Notices</h2></div>
      <?php foreach($notices as $n): ?>
        <div class="card" style="margin-bottom:15px;"><div class="card-body"><h3><?= sanitize($n['title']) ?></h3><p><?= sanitize(substr($n['content'],0,120)) ?>...</p></div></div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <footer class="footer"><p>&copy; <?= date('Y') ?> DOS Multi Services Pvt. Ltd. | Butwal, Nepal</p></footer>
</body>
</html>
