<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

$active_page = "agenda";

// ambil data agenda
$stmt = $pdo->query("
    SELECT *
    FROM agenda
    ORDER BY tanggal DESC
");
$agenda = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once "../includes/header.php";
?>

<link rel="stylesheet" href="../public/assets/css/style.css">

<div class="content">

    <!-- HEADER -->
    <div class="page-header page-header-flex">
        <h2>Agenda</h2>
        <?php if ($_SESSION['role'] === 'pegawai'): ?>
            <a href="agenda_new.php" class="btn-new">
                <i class="fa-solid fa-plus"></i> Tambah Agenda
            </a>
        <?php endif; ?>
    </div>

    <!-- TABLE -->
    <div class="table-card">
        <table class="agenda-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Event</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

                <?php if (empty($agenda)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada agenda
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($agenda as $i => $a): ?>
                        <?php
                        $statusMap = [
                            'mendatang' => ['label' => 'Mendatang', 'class' => 'mendatang'],
                            'ditunda'  => ['label' => 'Ditunda',   'class' => 'ditunda'],
                            'selesai'     => ['label' => 'Selesai',   'class' => 'selesai'],
                            'dibatalkan'   => ['label' => 'Dibatalkan', 'class' => 'dibatalkan'],
                        ];

                        $status = $statusMap[$a['status']] ?? [
                            'label' => 'Unknown',
                            'class' => 'unknown'
                        ];
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <a href="agenda_edit.php?id=<?= $a['id'] ?>" class="agenda-link">
                                    <?= htmlspecialchars($a['nama_event']) ?>
                                </a>
                            </td>

                            <td><?= htmlspecialchars($a['keterangan']) ?></td>

                            <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>

                            <td>
                                <span class="badge <?= $status['class'] ?>">
                                    <?= $status['label'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php include_once "../includes/footer.php"; ?>