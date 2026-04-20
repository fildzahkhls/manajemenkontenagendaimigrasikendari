<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
require_once "../includes/status_guard.php";

$user_id   = $_SESSION['user_id'];
$role      = $_SESSION['role'];
$script_id = (int) ($_POST['script_id'] ?? 0);
$video_url = trim($_POST['video_url'] ?? '');

/* =========================
   VALIDASI DASAR
========================= */
if ($script_id <= 0 || $video_url === '') {
    die("Data tidak lengkap.");
}

/* =========================
   AMBIL SCRIPT
========================= */
$stmt = $pdo->prepare("SELECT * FROM scripts WHERE id = :id");
$stmt->execute(['id' => $script_id]);
$script = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$script) {
    die("Script tidak ditemukan");
}

/* =========================
   AMBIL VIDEO TERAKHIR
========================= */
$videoStmt = $pdo->prepare("
    SELECT *
    FROM videos
    WHERE script_id = :id
    ORDER BY created_at DESC
    LIMIT 1
");
$videoStmt->execute(['id' => $script_id]);
$video = $videoStmt->fetch(PDO::FETCH_ASSOC) ?: null;

/* =========================
   VALIDASI HAK UPLOAD
========================= */
if (!can_upload_video($role, $script, $video)) {
    die("Anda tidak berhak upload video.");
}

/* =========================
   VALIDASI LINK (YT / DRIVE)
========================= */
if (
    strpos($video_url, 'youtube.com') === false &&
    strpos($video_url, 'youtu.be') === false &&
    strpos($video_url, 'drive.google.com') === false
) {
    die("Hanya link YouTube atau Google Drive yang diizinkan.");
}

/* =========================
   KONVERSI KE EMBED URL
========================= */
function toEmbedUrl(string $url): string
{
    // YouTube watch?v=
    if (preg_match('/v=([a-zA-Z0-9_-]+)/', $url, $m)) {
        return "https://www.youtube.com/embed/" . $m[1];
    }

    // youtu.be/ID
    if (preg_match('#youtu\.be/([a-zA-Z0-9_-]+)#', $url, $m)) {
        return "https://www.youtube.com/embed/" . $m[1];
    }

    // youtube shorts
    if (preg_match('#youtube\.com/shorts/([a-zA-Z0-9_-]+)#', $url, $m)) {
        return "https://www.youtube.com/embed/" . $m[1];
    }

    // Google Drive
    if (preg_match('#/file/d/([^/]+)#', $url, $m)) {
        return "https://drive.google.com/file/d/{$m[1]}/preview";
    }

    die("Format link video tidak dikenali.");
}

$embedUrl = toEmbedUrl($video_url);

/* =========================
   INSERT / UPDATE VIDEO
========================= */
if ($video) {

    // UPDATE → status TIDAK diubah
    $pdo->prepare("
        UPDATE videos
        SET video_url = :url,
            updated_at = NOW()
        WHERE id = :id
    ")->execute([
        'url' => $embedUrl,
        'id'  => $video['id']
    ]);

    $logAction = 'replace_video';
} else {

    // INSERT baru
    $pdo->prepare("
        INSERT INTO videos (
            script_id,
            video_url,
            status,
            created_at,
            updated_at
        ) VALUES (
            :script_id,
            :url,
            'draft',
            NOW(),
            NOW()
        )
    ")->execute([
        'script_id' => $script_id,
        'url'       => $embedUrl
    ]);

    $logAction = 'upload_video';
}

/* =========================
   LOG AKTIVITAS
========================= */
$pdo->prepare("
    INSERT INTO konten_logs (script_id, user_id, action)
    VALUES (:script_id, :user_id, :action)
")->execute([
    'script_id' => $script_id,
    'user_id'   => $user_id,
    'action'    => $logAction
]);

header("Location: scriptview.php?id=" . $script_id);
exit;
