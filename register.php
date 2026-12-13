<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && verifyCSRFToken($_POST['csrf']??'')) {
    $name = sanitize($_POST['name']??'');
    $email = sanitize($_POST['email']??'');
    $dept = sanitize($_POST['department']??'');
    $pass = $_POST['password']??'';
    if ($name && $email && $pass && strlen($pass)>=6) {
        $db = getDB();
        $chk = $db->prepare("SELECT id FROM users WHERE email=?");
        $chk->execute([$email]);
        if (!$chk->fetch()) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $db->prepare("INSERT INTO users (full_name,email,department,password) VALUES (?,?,?,?)")->execute([$name,$email,$dept,$hash]);
            header('Location: login.php');
            exit;
        } else $error = 'Email already exists';
    } else $error = 'Fill all fields correctly';
}
$csrf = generateCSRFToken();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Register</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<nav class="navbar"><div class="nav-container"><a href="index.php" style="color:white;">DOS</a></div></nav>
<section class="section"><div class="container" style="max-width:450px;">
<h2 style="text-align:center;color:var(--navy);">Student Registration</h2>
<?php if($error) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
<form method="POST" style="background:var(--light);padding:25px;border-radius:12px;">
<input type="hidden" name="csrf" value="<?= $csrf ?>">
<input type="text" name="name" placeholder="Full Name *" required style="width:100%;padding:12px;margin-bottom:10px;border-radius:8px;border:1px solid #ccc;">
<input type="email" name="email" placeholder="Email *" required style="width:100%;padding:12px;margin-bottom:10px;border-radius:8px;border:1px solid #ccc;">
<select name="department" required style="width:100%;padding:12px;margin-bottom:10px;border-radius:8px;">
<option value="">Select Department</option><option>Accounting</option><option>German</option><option>Korean</option>
</select>
<input type="password" name="password" placeholder="Password *" required style="width:100%;padding:12px;margin-bottom:10px;border-radius:8px;border:1px solid #ccc;">
<button class="btn btn-primary" style="width:100%;">Register</button>
</form>
</div></section>
</body></html>
