<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

$active_page = "kalender";

// ============================
// BULAN & TAHUN DINAMIS
// ============================
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('n');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

if ($bulan < 1) {
    $bulan = 12;
    $tahun--;
} elseif ($bulan > 12) {
    $bulan = 1;
    $tahun++;
}

// info kalender
$firstDay   = date('N', strtotime("$tahun-$bulan-01")); // 1 = Senin
$totalDays = date('t', strtotime("$tahun-$bulan-01"));
$namaBulan = date('F', strtotime("$tahun-$bulan-01"));

// ============================
// AMBIL EVENT DB
// ============================
$stmt = $pdo->prepare("
    SELECT *
    FROM calender_events
    WHERE MONTH(tanggal) = :bulan
      AND YEAR(tanggal) = :tahun
    ORDER BY tanggal ASC
");
$stmt->execute([
    'bulan' => $bulan,
    'tahun' => $tahun
]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// mapping event per tanggal
$eventMap = [];
foreach ($events as $e) {
    $day = date('j', strtotime($e['tanggal']));
    $eventMap[$day][] = $e;
}

// filter tanggal jika diklik
$tanggalFilter = $_GET['tanggal'] ?? null;
$filteredEvents = $events;
if ($tanggalFilter) {
    $filteredEvents = array_filter($events, function ($e) use ($tanggalFilter) {
        return date('j', strtotime($e['tanggal'])) == $tanggalFilter;
    });
}

$isPegawai = ($_SESSION['role'] === 'pegawai');

include_once "../includes/header.php";
?>

<div class="calendar-page">

    <!-- ================= LEFT : MINI CALENDAR ================= -->
    <div class="calendar-left card">

        <div class="calendar-header">
            <a href="?bulan=<?= $bulan - 1 ?>&tahun=<?= $tahun ?>" class="nav-btn">&lt;</a>
            <h3><?= $namaBulan ?> <?= $tahun ?></h3>
            <a href="?bulan=<?= $bulan + 1 ?>&tahun=<?= $tahun ?>" class="nav-btn">&gt;</a>
        </div>

        <div class="mini-calendar-event">
            <?php
            $days = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
            foreach ($days as $d) {
                echo "<div class='day-name'>$d</div>";
            }

            // spasi sebelum tanggal 1
            for ($i = 1; $i < $firstDay; $i++) {
                echo "<div></div>";
            }

            // render tanggal
            for ($d = 1; $d <= $totalDays; $d++):
                $class = [];
                if (isset($eventMap[$d])) $class[] = 'has-event';
                if (
                    $d == date('j') &&
                    $bulan == date('n') &&
                    $tahun == date('Y')
                ) $class[] = 'today';

                if ($tanggalFilter == $d) $class[] = 'active';

                $cls = implode(' ', $class);
            ?>
                <a
                    href="?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&tanggal=<?= $d ?>"
                    class="day <?= $cls ?>">
                    <?= $d ?>
                </a>
            <?php endfor; ?>
        </div>

        <small class="legend">
            <span class="dot"></span> Ada Hari Besar
        </small>

    </div>

    <!-- ================= RIGHT : TABLE EVENT ================= -->
    <div class="table-card calendar-right card">

        <div class="table-header">
            <h3>
                Hari Besar - <?= $namaBulan ?> <?= $tahun ?>
                <?php if ($tanggalFilter): ?>
                    (Tanggal <?= $tanggalFilter ?>)
                <?php endif; ?>
            </h3>

            <?php if ($_SESSION['role'] === 'pegawai'): ?>
                <a href="kalender_add.php" class="btn-new">
                    <i class="fa-solid fa-plus"></i> Tambah Hari Besar
                </a>
            <?php endif; ?>

        </div>

        <table class="event-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Nama Hari Besar</th>
                    <th>Desain</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($filteredEvents): ?>
                    <?php foreach ($filteredEvents as $e): ?>
                        <tr>
                            <td><?= date('d F', strtotime($e['tanggal'])) ?></td>
                            <td><?= date('l', strtotime($e['tanggal'])) ?></td>

                            <td>
                                <a href="kalender_edit.php?id=<?= $e['id'] ?>" class="agenda-link">
                                    <?= htmlspecialchars($e['nama_event']) ?>
                                </a>
                            </td>

                            <td>
                                <form method="post" action="kalender_update_desain.php">
                                    <input type="hidden" name="id" value="<?= $e['id'] ?>">
                                    <input type="hidden" name="bulan" value="<?= $bulan ?>">
                                    <input type="hidden" name="tahun" value="<?= $tahun ?>">
                                    <input type="hidden" name="tanggal" value="<?= $tanggalFilter ?>">
                                    <select name="desain"
                                        class="desain <?= htmlspecialchars($e['desain']) ?> <?= $isPegawai ? '' : 'readonly' ?>"
                                        <?= $isPegawai ? 'onchange="this.form.submit()"' : 'disabled' ?>>

                                        <option value="Belum" <?= $e['desain'] === 'Belum' ? 'selected' : '' ?>>
                                            Belum
                                        </option>

                                        <option value="Sudah" <?= $e['desain'] === 'Sudah' ? 'selected' : '' ?>>
                                            Sudah
                                        </option>
                                    </select>

                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center;color:#888">
                            Tidak ada event
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>


            </tbody>
        </table>

    </div>

</div>

<?php include_once "../includes/footer.php"; ?>