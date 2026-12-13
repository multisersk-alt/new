<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = sanitize($_POST['title']??'');
    $dept = sanitize($_POST['department']??'');
    $desc = sanitize($_POST['description']??'');

    if ($title && isset($_FILES['file']) && $_FILES['file']['error']===0) {
        $allowed = ['pdf','doc','docx','xls','xlsx','ppt','pptx','mp3','mp4','jpg','png'];
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed) && $_FILES['file']['size'] < 20*1024*1024) {
            $filename = 'mat_'.time().'_'.preg_replace('/[^a-zA-Z0-9._-]/','',$_FILES['file']['name']);
            $path = __DIR__.'/../uploads/'.$filename;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $path)) {
                $db->prepare("INSERT INTO materials (department,title,description,file_path,file_type) VALUES (?,?,?,?,?)")->execute([$dept,$title,$desc,$filename,$ext]);
                $success = 'Material uploaded successfully';
            } else $error = 'Upload failed';
        } else $error = 'Invalid file type or too large (max 20MB)';
    } else $error = 'Please fill title and select file';
}

if (isset($_GET['del'])) {
    $db->prepare("DELETE FROM materials WHERE id=?")->execute([(int)$_GET['del']]);
    header('Location: materials.php'); exit;
}

$materials = $db->query("SELECT * FROM materials ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Study Materials</title><link rel="stylesheet" href="../assets/css/style.css">
<style>.layout{display:grid;grid-template-columns:220px 1fr}.side{background:var(--navy);color:white;padding:20px 0}.side a{display:block;color:#cbd5e1;padding:12px 20px;text-decoration:none}.main{padding:30px}</style></head>
<body><div class="layout"><aside class="side"><a href="dashboard.php">Dashboard</a><a href="materials.php">Materials</a><a href="../logout.php">Logout</a></aside>
<main class="main"><h1>Study Materials</h1>
<?php if($success) echo "<p style='color:teal'>$success</p>"; ?>
<?php if($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST" enctype="multipart/form-data" style="background:white;padding:20px;border-radius:12px;margin-bottom:25px;max-width:650px;">
<input type="text" name="title" placeholder="Material Title *" required style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;">
<select name="department" style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;">
<option>Accounting</option><option>German</option><option>Korean</option><option>All</option>
</select>
<textarea name="description" placeholder="Short description" rows="2" style="width:100%;padding:10px;margin-bottom:10px;border-radius:8px;"></textarea>
<input type="file" name="file" required style="margin-bottom:10px;">
<button class="btn btn-primary">Upload</button>
</form>

<?php foreach($materials as $m): ?>
<div class="card" style="margin:10px 0;"><div class="card-body">
<strong><?= sanitize($m['title']) ?></strong> (<?= strtoupper($m['file_type']) ?>) - <?= sanitize($m['department']) ?>
<a href="../uploads/<?= sanitize($m['file_path']) ?>" target="_blank" style="margin-left:15px;">Download</a>
<a href="?del=<?= $m['id'] ?>" style="color:red;margin-left:10px;" onclick="return confirm('Delete?')">Delete</a>
</div></div>
<?php endforeach; ?>
</main></div></body></html>
