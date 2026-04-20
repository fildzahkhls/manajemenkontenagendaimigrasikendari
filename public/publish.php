<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: script.php");
    exit;
}

$video_id = (int) $_POST['video_id'];
$status   = $_POST['publish'];

if (!in_array($status, ['belum', 'sudah'])) {
    exit("Status tidak valid");
}

$stmt = $pdo->prepare("
    UPDATE videos
    SET publish = :status,
        updated_at = NOW()
    WHERE id = :id
");

$stmt->execute([
    'status' => $status,
    'id'     => $video_id
]);

header("Location: script.php");
exit;
