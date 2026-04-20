<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: script.php");
    exit;
}

$script_id = intval($_POST['script_id'] ?? 0);
$komen     = trim($_POST['komen'] ?? '');
$user_id  = $_SESSION['user_id'];

if ($script_id <= 0 || $komen === '') {
    header("Location: scriptview.php?id=$script_id&error=empty");
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO skripkomen (script_id, user_id, komen, created_at)
    VALUES (:script_id, :user_id, :komen, NOW())
");

$stmt->execute([
    ':script_id' => $script_id,
    ':user_id'   => $user_id,
    ':komen'     => $komen
]);

header("Location: scriptview.php?id=$script_id#komentar");
exit;
