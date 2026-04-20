<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
require_once "../includes/status_guard.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: script.php");
    exit;
}

$video_id  = (int)($_POST['video_id'] ?? 0);
$script_id = (int)($_POST['script_id'] ?? 0);
$action    = $_POST['action'] ?? '';
$role      = $_SESSION['role'];
$komen = trim($_POST['komen'] ?? '');

if ($action === 'revision' && $komen === '') {
    die("Komentar wajib diisi saat revisi video.");
}


/* =========================
   AMBIL VIDEO
========================= */
$stmt = $pdo->prepare("SELECT * FROM videos WHERE id = :id");
$stmt->execute(['id' => $video_id]);
$video = $stmt->fetch();

if (!$video) {
    die("Video tidak ditemukan.");
}

if (!can_approve_video($role, $video)) {
    die("Anda tidak berhak melakukan aksi ini.");
}

/* =========================
   STATUS BARU
========================= */
$newStatus = null;

if ($role === 'kasubsi') {
    $newStatus = $action === 'approve'
        ? 'approved_kasubsi'
        : 'revision_kasubsi';
}

if ($role === 'kasi') {
    $newStatus = $action === 'approve'
        ? 'approved_kasi'
        : 'revision_kasi';
}
if ($role === 'kakanim') {
    $newStatus = $action === 'approve'
        ? 'approved_kakanim'
        : 'revision_kakanim';
}

if (!$newStatus) {
    die("Transisi status tidak valid.");
}

/* =========================
   UPDATE VIDEO
========================= */
$pdo->prepare("
    UPDATE videos
    SET status = :status,
        revision_at = IF(:action = 'revision', NOW(), revision_at),
        updated_at = NOW()
    WHERE id = :id
")->execute([
    'status' => $newStatus,
    'action' => $action,
    'id'     => $video_id
]);

if ($komen !== '') {
    $stmt = $pdo->prepare("
        INSERT INTO skripkomen (script_id, user_id, komen, created_at)
        VALUES (:script_id, :user_id, :komen, NOW())
    ");
    $stmt->execute([
        'script_id' => $script_id,
        'user_id'   => $_SESSION['user_id'],
        'komen'     => '[VIDEO] ' . $komen
    ]);
}

if ($action === 'approve' && $komen === '') {
    $komen = 'Video disetujui.';
}

/* =========================
   LOG
========================= */
$pdo->prepare("
    INSERT INTO konten_logs (script_id, user_id, action)
    VALUES (:script_id, :user_id, :action)
")->execute([
    'script_id' => $script_id,
    'user_id'   => $_SESSION['user_id'],
    'action'    => 'video_' . $action
]);

header("Location: scriptview.php?id=" . $script_id);
exit;
