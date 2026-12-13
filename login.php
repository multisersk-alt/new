<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = sanitize($_POST['email']??'');
    $pass = $_POST['password']??'';
    $stmt = getDB()->prepare("SELECT * FROM users WHERE email=? AND status='active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['full_name'];
        header('Location: '.($user['role']==='admin'?'admin/dashboard.php':'student/dashboard.php'));
        exit;
    } else $error = 'Invalid email or password';
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Login</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<nav class="navbar"><div class="nav-container"><a href="index.php" style="color:white;">DOS</a></div></nav>
<section class="section"><div class="container" style="max-width:400px;">
<h2 style="text-align:center;color:var(--navy);">Login</h2>
<?php if($error) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
<form method="POST" style="background:var(--light);padding:25px;border-radius:12px;margin-top:20px;">
<input type="email" name="email" placeholder="Email" required style="width:100%;padding:12px;margin-bottom:12px;border-radius:8px;border:1px solid #ccc;">
<input type="password" name="password" placeholder="Password" required style="width:100%;padding:12px;margin-bottom:12px;border-radius:8px;border:1px solid #ccc;">
<button class="btn btn-primary" style="width:100%;">Login</button>
</form>
<p style="text-align:center;margin-top:15px;"><a href="register.php">New student? Register</a></p>
</div></section>
</body></html>
