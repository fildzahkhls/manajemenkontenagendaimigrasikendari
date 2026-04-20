<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
require_once "../includes/status_guard.php";

// hanya POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: script.php");
    exit;
}

$script_id = (int) ($_POST['script_id'] ?? 0);
$action    = $_POST['action'] ?? '';
$user_id  = $_SESSION['user_id'];
$role     = $_SESSION['role'];
$komen = trim($_POST['komen'] ?? '');

if ($action === 'approve' && $komen === '') {
    $komen = 'Disetujui.';
}


// ambil data script
$stmt = $pdo->prepare("SELECT * FROM scripts WHERE id = :id");
$stmt->execute(['id' => $script_id]);
$script = $stmt->fetch();

if (!$script) {
    die("Script tidak ditemukan");
}

/* =========================
   VALIDASI AKSI
========================= */
if (!can_approve_script($role, $script)) {
    die("Anda tidak berhak melakukan aksi ini.");
}

if (!in_array($action, ['approve', 'revision'])) {
    die("Aksi tidak valid.");
}

if ($action === 'revision' && $komen === '') {
    die("Komentar wajib diisi saat revisi.");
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


if (!$newStatus) {
    die("Transisi status tidak valid.");
}

/* =========================
   UPDATE SCRIPT
========================= */

if ($action === 'revision') {

    // REVISI → set revision_at
    $pdo->prepare("
        UPDATE scripts
        SET status = :status,
            revision_at = NOW(),
            updated_at = NOW()
        WHERE id = :id
    ")->execute([
        'status' => $newStatus,
        'id'     => $script_id,
    ]);
} else {

    // APPROVE → cukup update status
    $pdo->prepare("
        UPDATE scripts
        SET status = :status,
            updated_at = NOW()
        WHERE id = :id
    ")->execute([
        'status' => $newStatus,
        'id'     => $script_id,
    ]);
}

/* =========================
   SIMPAN KOMENTAR
========================= */
if ($komen !== '') {
    $stmt = $pdo->prepare("
        INSERT INTO skripkomen (script_id, user_id, komen, created_at)
        VALUES (:script_id, :user_id, :komen, NOW())
    ");

    $stmt->execute([
        'script_id' => $script_id,
        'user_id'   => $user_id,
        'komen'     => $komen,
    ]);
}




/* =========================
   SIMPAN LOG
========================= */
$log = $pdo->prepare("
    INSERT INTO konten_logs (script_id, user_id, action)
    VALUES (:script_id, :user_id, :action)
");

$log->execute([
    'script_id' => $script_id,
    'user_id'   => $_SESSION['user_id'],
    'action'    => $action
]);



/* =========================
   REDIRECT KEMBALI
========================= */
header("Location: scriptview.php?id=" . $script_id);
exit;
