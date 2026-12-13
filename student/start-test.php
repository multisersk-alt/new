<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$dept = sanitize($_GET['dept'] ?? 'Accounting');
$db = getDB();
$user_id = $_SESSION['user_id'];

$db->prepare("INSERT INTO test_attempts (user_id, department, total_questions) VALUES (?,?,10)")->execute([$user_id, $dept]);
$attempt = $db->lastInsertId();

$qs = $db->prepare("SELECT id FROM questions WHERE department=? AND status='active' ORDER BY RAND() LIMIT 10");
$qs->execute([$dept]);
$_SESSION['attempt'] = $attempt;
$_SESSION['questions'] = $qs->fetchAll(PDO::FETCH_COLUMN);
$_SESSION['dept'] = $dept;
header('Location: take-test.php');
exit;
?>
