<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

$active_page = "kalender";
$show_notify = false;

$error = "";

// ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ambil data event
$stmt = $pdo->prepare("
    SELECT * FROM calender_events
    WHERE id = :id
");
$stmt->execute(['id' => $id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Data hari besar tidak ditemukan.");
}

// proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_event = trim($_POST['nama_event']);
    $tanggal    = $_POST['tanggal'];

    if ($nama_event === '') {
        $error = "Nama peristiwa wajib diisi.";
    } else {
        $update = $pdo->prepare("
            UPDATE calender_events
            SET nama_event = :nama_event,
                tanggal    = :tanggal
            WHERE id = :id
        ");
        $update->execute([
            'nama_event' => $nama_event,
            'tanggal'    => $tanggal,
            'id'         => $id
        ]);

        header("Location: kalender.php?bulan=" . date('n', strtotime($tanggal)) . "&tahun=" . date('Y', strtotime($tanggal)));
        exit;
    }
}



include_once "../includes/header.php";
?>



<div class="content-wrapper">
    <div class="card form-card" style="max-width:500px;margin:0 auto;">
        <div class="page-header page-header-flex">
            <div class="page-header-left">
                <a href="kalender.php?bulan=<?= date('n', strtotime($event['tanggal'])) ?>&tahun=<?= date('Y', strtotime($event['tanggal'])) ?>"
                    class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

                <h2 class="page-title-bold">Edit Hari Besar</h2>
            </div>
        </div>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label for="nama_event">Nama Peristiwa</label>
                <input
                    type="text"
                    id="nama_event"
                    name="nama_event"
                    class="form-control"
                    value="<?= htmlspecialchars($event['nama_event']) ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    class="form-control"
                    value="<?= htmlspecialchars($event['tanggal']) ?>"
                    required>
            </div>

            <div class="form-action">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i>
                    Simpan Perubahan
                </button>

                <a href="kalender.php?bulan=<?= date('n', strtotime($event['tanggal'])) ?>&tahun=<?= date('Y', strtotime($event['tanggal'])) ?>"
                    class="btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

<?php include_once "../includes/footer.php"; ?>