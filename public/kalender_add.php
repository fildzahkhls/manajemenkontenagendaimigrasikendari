<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

$active_page = "kalender";
$show_notify = false;

// ambil tanggal dari URL (opsional)
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_event = trim($_POST['nama_event']);
    $tanggal    = $_POST['tanggal'];

    if ($nama_event === '') {
        $error = "Nama peristiwa wajib diisi.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO calender_events (nama_event, tanggal)
            VALUES (:nama_event, :tanggal)
        ");
        $stmt->execute([
            'nama_event' => $nama_event,
            'tanggal'    => $tanggal
        ]);

        header(
            "Location: kalender.php?bulan=" .
                date('n', strtotime($tanggal)) .
                "&tahun=" .
                date('Y', strtotime($tanggal))
        );
        exit;
    }
}

include_once "../includes/header.php";

?>

<div class="page-header">
    <h2 class="page-title">Tambah Hari Besar</h2>
</div>

<div class="content-wrapper">

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card form-card">
        <form method="POST">

            <div class="form-group">
                <label for="nama_event">Nama Peristiwa</label>
                <input
                    type="text"
                    id="nama_event"
                    name="nama_event"
                    class="form-control"
                    placeholder="Contoh: Hari Pahlawan"
                    value="<?= htmlspecialchars($_POST['nama_event'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    class="form-control"
                    value="<?= htmlspecialchars($tanggal) ?>"
                    required>
            </div>

            <div class="form-action">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i>
                    Simpan
                </button>

                <a href="kalender.php" class="btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>

</div>

<?php include_once "../includes/footer.php"; ?>