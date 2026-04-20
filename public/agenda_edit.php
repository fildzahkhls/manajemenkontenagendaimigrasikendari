<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

$active_page = "agenda";
$show_notify = false;

// ambil id
if (!isset($_GET['id'])) {
    header("Location: agenda.php");
    exit;
}

$id = (int) $_GET['id'];

// ambil data agenda
$stmt = $pdo->prepare("
    SELECT *
    FROM agenda
    WHERE id = :id
");
$stmt->execute(['id' => $id]);
$agenda = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$agenda) {
    die("Agenda tidak ditemukan");
}

$error = "";

/* =====================
   UPDATE AGENDA
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {

    $nama_event = trim($_POST['nama_event']);
    $keterangan = trim($_POST['keterangan']);
    $tanggal    = $_POST['tanggal'];
    $status     = $_POST['status'];

    if ($nama_event === '' || $tanggal === '' || $status === '') {
        $error = "Nama event, tanggal, dan status wajib diisi.";
    } else {
        $update = $pdo->prepare("
            UPDATE agenda
            SET nama_event = :nama,
                keterangan = :ket,
                tanggal = :tgl,
                status = :status
            WHERE id = :id
        ");
        $update->execute([
            'nama'   => $nama_event,
            'ket'    => $keterangan,
            'tgl'    => $tanggal,
            'status' => $status,
            'id'     => $id
        ]);

        header("Location: agenda.php");
        exit;
    }
}

/* =====================
   HAPUS AGENDA
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {

    $del = $pdo->prepare("
        DELETE FROM agenda
        WHERE id = :id
    ");
    $del->execute(['id' => $id]);

    header("Location: agenda.php");
    exit;
}

include_once "../includes/header.php";
?>

<link rel="stylesheet" href="../public/assets/css/style.css">

<div class="card form-card" style="max-width:500px;margin:0 auto;">
    <div class="page-header page-header-flex">
        <div class="page-header-left">

            <a href="agenda.php" class="btn-back"> ← Kembali </a>

            <h2 class="page-title-bold">Edit Hari Besar</h2>
        </div>
    </div>

    <form method="POST">

        <div class="form-group">
            <label>Nama Event</label>
            <input type="text" name="nama_event" value="<?= htmlspecialchars($agenda['nama_event']) ?>" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="4"><?= htmlspecialchars($agenda['keterangan']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= $agenda['tanggal'] ?>" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="ditunda" <?= $agenda['status'] == 'ditunda' ? 'selected' : '' ?>>Ditunda</option>
                <option value="selesai" <?= $agenda['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>

        <div class="form-action">
            <button type="submit" name="save" class="btn-primary">
                Simpan Perubahan
            </button>

            <button type="submit" name="delete" class="btn-danger"
                onclick="return confirm('Yakin hapus agenda ini?')">
                Hapus
            </button>
        </div>

    </form>

</div>

<?php include_once "../includes/footer.php"; ?>