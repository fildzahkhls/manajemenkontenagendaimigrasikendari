<?php
require_once "../includes/auth.php";
require_once "../includes/role.php";
require_once "../config/db.php";

require_role(['pegawai']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_event = trim($_POST['nama_event']);
    $keterangan = trim($_POST['keterangan']);
    $tanggal    = $_POST['tanggal'];
    $status     = $_POST['status'];

    if ($nama_event === '' || $tanggal === '' || $status === '') {
        $error = "nama_event, deskripsi, dan status wajib diisi.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO agenda (nama_event, keterangan, tanggal, status)
            VALUES (:nama_event, :keterangan, :tanggal, :status)
        ");

        $stmt->execute([
            'nama_event' => $nama_event,
            'keterangan' => $keterangan,
            'tanggal'    => $tanggal,
            'status'     => $status
        ]);

        header("Location: agenda.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Agenda</title>
    <link rel="stylesheet" href="../public/assets/css/newagenda.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="newagenda-body">

    <div class="agenda-form-container">

        <div class="agenda-form-header">
            <a href="agenda.php" class="agenda-back-btn">
                <i class="fa-solid fa-chevron-left"></i> Kembali
            </a>
            <h2>Tambah Agenda</h2>
        </div>

        <?php if ($error): ?>
            <div class="alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">

            <label>Nama Event</label>
            <input type="text" name="nama_event" placeholder="Masukkan nama agenda" required>

            <label>Keterangan</label>
            <textarea name="keterangan" rows="4" placeholder="Masukkan keterangan agenda"></textarea>

            <label>Tanggal</label>
            <input type="date" name="tanggal" required>

            <label>Status</label>
            <select name="status" required>
                <option value="">-- Pilih Status --</option>
                <option value="mendatang">Mendatang</option>
                <option value="ditunda">Ditunda</option>
                <option value="selesai">Selesai</option>
                <option value="dibatalkan">Dibatalkan</option>
            </select>

            <button type="submit" class="agenda-submit-btn">
                <i class="fa-solid fa-save"></i> Simpan Agenda
            </button>

        </form>

    </div>

</body>

</html>