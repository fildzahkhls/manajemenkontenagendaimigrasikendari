<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

$active_page = "script";

/* =========================
   VALIDASI ROLE
========================= */
if ($_SESSION['role'] !== 'pegawai') {
    die("Akses ditolak.");
}

/* =========================
   AMBIL ID SCRIPT
========================= */
if (!isset($_GET['id'])) {
    header("Location: script.php");
    exit;
}

$script_id = (int) $_GET['id'];

/* =========================
   AMBIL DATA SCRIPT
========================= */
$stmt = $pdo->prepare("
    SELECT *
    FROM scripts
    WHERE id = :id
");
$stmt->execute(['id' => $script_id]);
$script = $stmt->fetch();

if (!$script) {
    die("Script tidak ditemukan.");
}

/* =========================
   VALIDASI PEMILIK & STATUS
========================= */
$status_boleh_edit = ['draft', 'revision_kasubsi', 'revision_kasi'];

if (
    $script['created_by'] != $_SESSION['user_id'] ||
    !in_array($script['status'], $status_boleh_edit)
) {
    die("Anda tidak berhak mengedit script ini.");
}

/* =========================
   PROSES SIMPAN
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul']);
    $isi   = trim($_POST['isi']);

    if ($judul === '' || $isi === '') {
        $error = "Judul dan isi tidak boleh kosong.";
    } else {

        $status_baru = $script['status'];

        // update script
        $update = $pdo->prepare("
            UPDATE scripts
            SET judul = :judul,
                isi = :isi,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ");
        $update->execute([
            'judul'  => $judul,
            'isi'    => $isi,
            'status' => $status_baru,
            'id'     => $script_id
        ]);

        $aksi = match ($script['status']) {
            'revision_kasubsi' => 'pegawai_revisi_kasubsi',
            'revision_kasi'    => 'pegawai_revisi_kasi',
            default            => 'pegawai_edit_draft'
        };


        $log = $pdo->prepare("
            INSERT INTO konten_logs (script_id, user_id, action)
            VALUES (:script_id, :user_id, :action)
        ");
        $log->execute([
            'script_id' => $script_id,
            'user_id'   => $_SESSION['user_id'],
            'action'    => $aksi
        ]);

        header("Location: scriptview.php?id=" . $script_id);
        exit;
    }
}

include_once "../includes/header.php";
?>

<link rel="stylesheet" href="../public/assets/css/style.css">

<div class="page-header">
    <a href="scriptview.php?id=<?= $script_id ?>" class="btn-back">
        ← Kembali
    </a>
</div>

<div class="card">
    <h2>Edit Script</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="script-form">
        <label>Judul Script</label>
        <input
            type="text"
            name="judul"
            value="<?= htmlspecialchars($script['judul']) ?>"
            required>

        <label>Isi Script</label>
        <textarea
            name="isi"
            rows="14"
            required><?= htmlspecialchars($script['isi']) ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn-approve">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?php include_once "../includes/footer.php"; ?>