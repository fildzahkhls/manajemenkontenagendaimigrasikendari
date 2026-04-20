<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
$role = $_SESSION['role'] ?? '';




$active_page = 'dashboard';






$today = date('Y-m-d');

/* ============================
   SMALL CARD COUNTS
============================ */

// scripts
$scriptApproved = $pdo->query("SELECT COUNT(*) FROM scripts WHERE status = 'approved_kasi'")->fetchColumn();
$scriptRevision = $pdo->query("SELECT COUNT(*) FROM scripts WHERE status IN ('revision_kasubsi','revision_kasi','revision_kakanim')")->fetchColumn();
$scriptDraft    = $pdo->query("SELECT COUNT(*) FROM scripts WHERE status = 'draft'")->fetchColumn();

// videos
$videoApproved = $pdo->query("SELECT COUNT(*) FROM videos WHERE status = 'approved_kakanim'")->fetchColumn();
$videoRevision = $pdo->query("SELECT COUNT(*) FROM videos WHERE status IN ('revision_kasubsi','revision_kasi','revision_kakanim')")->fetchColumn();
$videoDraft    = $pdo->query("SELECT COUNT(*) FROM videos WHERE status = 'draft'")->fetchColumn();

/* ============================
   UPCOMING EVENTS (5 TERDEKAT)
============================ */
$upcomingStmt = $pdo->prepare("
    SELECT nama_event, tanggal, 'calendar' AS sumber
    FROM calender_events
    WHERE tanggal >= :t1

    UNION ALL

    SELECT nama_event, tanggal, 'agenda' AS sumber
    FROM agenda
    WHERE tanggal >= :t2

    ORDER BY tanggal ASC
    LIMIT 5
");
$upcomingStmt->execute([
    't1' => $today,
    't2' => $today
]);
$upcomingEvents = $upcomingStmt->fetchAll(PDO::FETCH_ASSOC);

/* ============================
   MINI CALENDAR
============================ */
$year  = date("Y");
$month = date("m");
$startDay  = date("N", strtotime("$year-$month-01"));
$totalDays = date("t");

$calStmt = $pdo->prepare("
    SELECT tanggal
    FROM calender_events
    WHERE MONTH(tanggal) = :bulan
      AND YEAR(tanggal) = :tahun
");
$calStmt->execute([
    'bulan' => $month,
    'tahun' => $year
]);

$eventDates = [];
foreach ($calStmt->fetchAll(PDO::FETCH_ASSOC) as $e) {
    $eventDates[] = date('j', strtotime($e['tanggal']));
}

/* ============================
   TODAY EVENTS
============================ */
$todayStmt = $pdo->prepare("
    SELECT nama_event, 'Hari Besar' AS label
    FROM calender_events
    WHERE tanggal = :d1

    UNION ALL

    SELECT nama_event, 'Kegiatan TIKIM' AS label
    FROM agenda
    WHERE tanggal = :d2
");
$todayStmt->execute([
    'd1' => $today,
    'd2' => $today
]);
$eventsToday = $todayStmt->fetchAll(PDO::FETCH_ASSOC);
include '../includes/header.php';

?>

<!-- ================= SMALL CARDS ================= -->
<div class="overview-cards">



    <?php if ($role !== 'kakanim'): ?>

        <!-- Script Draft -->
        <div class="small-card">
            <div class="circle-icon purple"><i class="fa-solid fa-file-pen"></i></div>
            <div>
                <p class="small-title">Script Draft</p>
                <h2 class="small-value"><?= $scriptDraft ?></h2>
            </div>
        </div>

        <!-- Scripts Revision -->
        <div class="small-card">
            <div class="circle-icon blue"><i class="fa-solid fa-rotate-left"></i></div>
            <div>
                <p class="small-title">Scripts Revision</p>
                <h2 class="small-value"><?= $scriptRevision ?></h2>
            </div>
        </div>

    <?php endif; ?>

    <!-- Scripts Approved (SEMUA ROLE) -->
    <div class="small-card">
        <div class="circle-icon orange"><i class="fa-solid fa-check"></i></div>
        <div>
            <p class="small-title">Scripts Approved</p>
            <h2 class="small-value"><?= $scriptApproved ?></h2>
        </div>
    </div>


    <?php if ($role !== 'kakanim'): ?>

        <!-- Videos Draft -->
        <div class="small-card">
            <div class="circle-icon pink"><i class="fa-solid fa-file-video"></i></div>
            <div>
                <p class="small-title">Videos Draft</p>
                <h2 class="small-value"><?= $videoDraft ?></h2>
            </div>
        </div>

        <!-- Videos Revision -->
        <div class="small-card">
            <div class="circle-icon indigo"><i class="fa-solid fa-circle-exclamation"></i></div>
            <div>
                <p class="small-title">Videos Revision</p>
                <h2 class="small-value"><?= $videoRevision ?></h2>
            </div>
        </div>



    <?php endif; ?>

    <!-- Videos Approved (SEMUA ROLE) -->
    <div class="small-card">
        <div class="circle-icon green"><i class="fa-solid fa-video"></i></div>
        <div>
            <p class="small-title">Videos Approved</p>
            <h2 class="small-value"><?= $videoApproved ?></h2>
        </div>
    </div>

</div>


<!-- ================= BOTTOM ================= -->
<div class="bottom">

    <!-- UPCOMING EVENTS -->
    <div class="box">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Event</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($upcomingEvents): ?>
                    <?php foreach ($upcomingEvents as $i => $ev): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($ev['nama_event']) ?></td>
                            <td><?= date('d M Y', strtotime($ev['tanggal'])) ?></td>
                            <td>
                                <?php if ($ev['sumber'] === 'calendar'): ?>
                                    <span class="badge badge-hari-besar">Hari Besar</span>
                                <?php else: ?>
                                    <span class="badge badge-agenda">Kegiatan TIKIM</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">Tidak ada kegiatan terdekat</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- TODAY + MINI CALENDAR -->
    <div class="today-box">

        <div class="mini-calendar">
            <div class="cal-header">
                <span class="cal-month"><?= date("F Y") ?></span>
            </div>

            <div class="cal-grid">
                <?php foreach (['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $d): ?>
                    <div class="cal-day"><?= $d ?></div>
                <?php endforeach; ?>

                <?php for ($i = 1; $i < $startDay; $i++): ?>
                    <div class="cal-empty"></div>
                <?php endfor; ?>

                <?php for ($d = 1; $d <= $totalDays; $d++):
                    $cls = [];
                    if ($d == date('j')) $cls[] = 'today-highlight';
                    if (in_array($d, $eventDates)) $cls[] = 'has-event';
                ?>
                    <div class="cal-date <?= implode(' ', $cls) ?>"><?= $d ?></div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="today-detail">
            <h2 class="today-big-date"><?= date("d M Y") ?></h2>
            <p class="today-day"><?= date("l") ?></p>

            <?php if ($eventsToday): ?>
                <?php foreach ($eventsToday as $e): ?>
                    <p class="today-event">
                        <strong><?= htmlspecialchars($e['nama_event']) ?></strong><br>
                        <small><?= $e['label'] ?></small>
                    </p>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="today-event">Tidak ada kegiatan hari ini</p>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php include_once "../includes/footer.php"; ?>