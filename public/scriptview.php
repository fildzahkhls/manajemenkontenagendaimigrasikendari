<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
require_once "../includes/role.php";
require_once "../includes/status_guard.php";

$active_page = "script";

if (!isset($_GET['id'])) {
    header("Location: script.php");
    exit;
}

$script_id = (int) $_GET['id'];

/* SCRIPT */
$stmt = $pdo->prepare("
    SELECT s.*, u.username
    FROM scripts s
    JOIN user u ON s.created_by = u.id
    WHERE s.id = :id
");
$stmt->execute(['id' => $script_id]);
$script = $stmt->fetch();

if (!$script) {
    die("Script tidak ditemukan");
}

/* VIDEO */
$videoStmt = $pdo->prepare("
    SELECT *
    FROM videos
    WHERE script_id = :id
    ORDER BY created_at DESC
    LIMIT 1
");
$videoStmt->execute(['id' => $script_id]);
$video = $videoStmt->fetch();


/* HISTORY */
$logStmt = $pdo->prepare("
    SELECT l.*, u.username, u.role
    FROM konten_logs l
    JOIN user u ON l.user_id = u.id
    WHERE l.script_id = :id
    ORDER BY l.created_at ASC

");
$logStmt->execute(['id' => $script_id]);
$logs = $logStmt->fetchAll();

/* KOMENTAR */
$komenStmt = $pdo->prepare("
    SELECT k.*, u.username
    FROM skripkomen k
    JOIN user u ON k.user_id = u.id
    WHERE k.script_id = :id
    ORDER BY k.created_at ASC
");
$komenStmt->execute(['id' => $script_id]);
$komentar = $komenStmt->fetchAll();

$bolehEdit =
    $_SESSION['role'] === 'pegawai' &&
    $_SESSION['user_id'] === $script['created_by'] &&
    in_array($script['status'], ['draft', 'revision_kasubsi', 'revision_kasi']);



function formatLogAction(array $log): string
{
    $role   = $log['role'];
    $action = $log['action'];

    return match ($action) {

        // =====================
        // SCRIPT
        // =====================
        'submit' => 'mengirim script',

        'edit' => 'mengedit script',

        'revision' => match ($role) {
            'kasubsi', 'kasi' => 'memberikan revisi script',
            default          => 'melakukan revisi script',
        },

        'approve' => match ($role) {
            'kasubsi', 'kasi' => 'menyetujui script',
            default          => 'menyetujui script',
        },

        // =====================
        // VIDEO
        // =====================
        'upload_video'  => 'mengunggah video',
        'replace_video' => 'mengganti video',

        'video_revision' => match ($role) {
            'kasubsi', 'kasi' => 'memberikan revisi video',
            default          => 'merevisi video',
        },

        'video_approve' => match ($role) {
            'kasubsi', 'kasi' => 'menyetujui video',
            default          => 'menyetujui video',
        },

        // =====================
        // FALLBACK
        // =====================
        default => 'mengedit script',
    };
}



include_once "../includes/header.php";
?>

<link rel="stylesheet" href="../public/assets/css/style.css">

<div class="page-header page-header-flex">

    <div class="page-header-left">
        <a href="script.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <span class="page-title-bold">
            <?= htmlspecialchars($script['judul']) ?>
        </span>
    </div>

    <?php if ($bolehEdit): ?>
        <div class="action-bar">
            <a href="script_edit.php?id=<?= $script['id'] ?>" class="btn-edit">
                ✏ Edit Script
            </a>
        </div>
    <?php endif; ?>

</div>


<div class="script-layout">

    <!-- KIRI -->
    <div class="script-main">

        <div class="card">
            <div class="script-meta">
                <span><strong>Pengirim:</strong> <?= htmlspecialchars($script['username']) ?></span>
                <span><strong>Tanggal:</strong> <?= date('d M Y', strtotime($script['created_at'])) ?></span>
                <span class="badge <?= $script['status'] ?>">
                    <?= ucfirst(str_replace('_', ' ', $script['status'])) ?>
                </span>
            </div>

            <div class="script-content">
                <?= nl2br(htmlspecialchars($script['isi'])) ?>
            </div>

            <?php if (can_approve_script($_SESSION['role'], $script)): ?>
                <div class="action-bar">
                    <form action="scriptapproved_proses.php" method="POST" class="approval-form">

                        <input type="hidden" name="script_id" value="<?= $script['id'] ?>">

                        <textarea
                            name="komen"
                            placeholder="Tulis catatan (wajib jika revisi)"
                            rows="5"
                            cols="100"></textarea>

                        <div class="action-bar">
                            <button
                                type="submit"
                                name="action"
                                value="approve"
                                class="btn-approve">
                                Approve
                            </button>

                            <button
                                type="submit"
                                name="action"
                                value="revision"
                                class="btn-revision">
                                Revisi
                            </button>
                        </div>

                    </form>

                </div>
            <?php endif; ?>
        </div>

        <?php if ($video): ?>
            <div class="card video-preview-card">
                <h3>Preview Video</h3>

                <iframe
                    src="<?= htmlspecialchars($video['video_url']) ?>"
                    width="100%"
                    height="400"
                    allow="autoplay"
                    allowfullscreen>
                </iframe>

                <p class="muted" style="margin-top:8px;">
                    Status Video:
                    <strong><?= ucfirst(str_replace('_', ' ', $video['status'])) ?></strong>
                </p>
            </div>
        <?php endif; ?>





        <?php if ($video && can_approve_video($_SESSION['role'], $video)): ?>
            <div class="card">
                <h3>Aksi Video</h3>

                <form action="videoapproved_proses.php" method="POST" class="approval-form">

                    <input type="hidden" name="video_id" value="<?= $video['id'] ?>">
                    <input type="hidden" name="script_id" value="<?= $script['id'] ?>">

                    <textarea
                        name="komen"
                        placeholder="Tulis catatan (wajib jika revisi video)"
                        rows="5"
                        cols="100">
                    </textarea>

                    <div class="action-bar">
                        <button
                            type="submit"
                            name="action"
                            value="approve"
                            class="btn-approve">
                            Approve Video
                        </button>

                        <button
                            type="submit"
                            name="action"
                            value="revision"
                            class="btn-revision">
                            Revisi Video
                        </button>
                    </div>

                </form>

            </div>
        <?php endif; ?>



        <?php $video = $videoStmt->fetch(PDO::FETCH_ASSOC);
        $video = $video ?: null;
        if (can_upload_video($_SESSION['role'], $script, $video)): ?>
            <div class="card video-upload-card">
                <h3>Upload Video</h3>
                <form action="video_upload.php" method="POST">
                    <input type="hidden" name="script_id" value="<?= $script['id'] ?>">

                    <label>Link YouTube</label>
                    <input
                        type="url"
                        name="video_url"
                        placeholder="https://www.youtube.com/watch?v=xxxx"
                        required>

                    <button type="submit" class="btn-primary">
                        Simpan Video
                    </button>
                </form>

            </div>
        <?php endif; ?>





        <!-- KOMENTAR -->
        <div class="card comment-card">
            <h3>Komentar</h3>

            <?php if (empty($komentar)): ?>
                <p class="muted">Belum ada komentar.</p>
            <?php else: ?>
                <?php foreach ($komentar as $c): ?>
                    <div class="comment-item">
                        <div class="comment-header">
                            <strong><?= htmlspecialchars($c['username']) ?></strong>
                            <span><?= date('d M Y H:i', strtotime($c['created_at'])) ?></span>
                        </div>
                        <p><?= nl2br(htmlspecialchars($c['komen'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

    </div>

    <!-- KANAN -->
    <div class="script-history">
        <div class="card">
            <h3>History Perubahan</h3>

            <?php if (empty($logs)): ?>
                <p class="muted">Belum ada riwayat.</p>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                    <div class="history-item">
                        <div class="history-text">
                            <strong><?= htmlspecialchars($log['username']) ?></strong><br>
                            <span><?= formatLogAction($log) ?></span>
                        </div>
                        <small class="history-time">
                            <?= date('d M Y H:i', strtotime($log['created_at'])) ?>
                        </small>
                    </div>
                <?php endforeach; ?>


            <?php endif; ?>
        </div>
    </div>

</div>

<?php include_once "../includes/footer.php"; ?>