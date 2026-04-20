<?php
require_once "../config/db.php";
require_once "../includes/auth.php";

$active_page = "script";

/* ================= QUERY ================= */
// $sql = "
// SELECT 
//     s.*,
//     u.username,
//     v.status AS video_status
// FROM scripts s
// JOIN user u ON s.created_by = u.id
// LEFT JOIN videos v ON v.script_id = s.id
// WHERE 1
// ";
$sql = "
SELECT 
    s.*,
    u.username,
    v.id AS video_id,
    v.status AS video_status,
    v.publish
FROM scripts s
JOIN user u ON s.created_by = u.id
LEFT JOIN videos v ON v.id = (
    SELECT v2.id
    FROM videos v2
    WHERE v2.script_id = s.id
    ORDER BY v2.created_at DESC
    LIMIT 1
)
WHERE 1
";

$role = $_SESSION['role'];

/* =============================
   FILTER KHUSUS KAKANIM
============================= */
if ($role === 'kakanim') {
    $sql .= "
        AND s.status = 'approved_kasi'
        AND v.status IN (
            'approved_kasi',
            'revision_kakanim',
            'approved_kakanim'
        )
    ";
}







$params = [];

// filter pengirim
if (!empty($_GET['created_by'])) {
    $sql .= " AND s.created_by = :created_by";
    $params[':created_by'] = $_GET['created_by'];
}

// filter status
if (!empty($_GET['status'])) {
    $sql .= " AND s.status = :status";
    $params[':status'] = $_GET['status'];
}

// filter tanggal
if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $sql .= " AND DATE(s.created_at) BETWEEN :start AND :end";
    $params[':start'] = $_GET['start_date'];
    $params[':end']   = $_GET['end_date'];
}

// sort
$order = ($_GET['sort'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
$sql .= " ORDER BY s.created_at $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$scripts = $stmt->fetchAll();


include_once "../includes/header.php";
?>

<!-- ================= HEADER ================= -->
<div class="page-header page-header-flex">
    <h2>Manajemen Konten</h2>

    <?php if ($_SESSION['role'] === 'pegawai'): ?>
        <a href="newpostscript.php" class="btn-new">
            <i class="fa-solid fa-plus"></i> New Post
        </a>
    <?php endif; ?>
</div>


<form method="GET" class="filter-bar">
    <select name="created_by">
        <option value="">Semua Pengirim</option>
        <?php
        $users = $pdo->query("SELECT id, username FROM user")->fetchAll();
        foreach ($users as $u):
        ?>
            <option value="<?= $u['id'] ?>"
                <?= ($_GET['created_by'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($u['username']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php
    $statuses = [
        'draft',
        'revision_kasubsi',
        'approved_kasubsi',
        'revision_kasi',
        'approved_kasi',
    ];
    ?>

    <select name="status">
        <option value="">Semua Status</option>
        <?php foreach ($statuses as $st): ?>
            <option value="<?= $st ?>"
                <?= ($_GET['status'] ?? '') === $st ? 'selected' : '' ?>>
                <?= ucfirst(str_replace('_', ' ', $st)) ?>
            </option>
        <?php endforeach; ?>
    </select>


    <input type="date" name="start_date" value="<?= $_GET['start_date'] ?? '' ?>">
    <input type="date" name="end_date" value="<?= $_GET['end_date'] ?? '' ?>">

    <select name="sort">
        <option value="desc">Terbaru</option>
        <option value="asc" <?= ($_GET['sort'] ?? '') === 'asc' ? 'selected' : '' ?>>
            Terlama
        </option>
    </select>

    <button type="submit" class="btn-filter">
        <i class="fa-solid fa-filter"></i> Filter
    </button>
</form>


<!-- ================= TABLE ================= -->
<div class="table-card">
    <table class="script-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Script</th>
                <th>Pengirim</th>
                <th>Tanggal Dikirim</th>
                <th>Status Script</th>
                <th>Status Video</th>
                <th>Publish</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($scripts): ?>
                <?php foreach ($scripts as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>

                        <td>
                            <a href="scriptview.php?id=<?= $row['id'] ?>" class="script-link">
                                <?= htmlspecialchars($row['judul']) ?>
                            </a>
                        </td>


                        <td><?= htmlspecialchars($row['username']) ?></td>

                        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>

                        <td>
                            <span class="status <?= $row['status'] ?>">
                                <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty($row['video_status'])): ?>
                                <span class="status video <?= $row['video_status'] ?>">
                                    <?= ucfirst(str_replace('_', ' ', $row['video_status'])) ?>
                                </span>
                            <?php else: ?>
                                <span class="status muted">Belum ada video</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['video_status'] === 'approved_kakanim'): ?>

                                <?php
                                $isPegawai = ($_SESSION['role'] === 'pegawai');
                                ?>

                                <form method="POST" action="publish.php">
                                    <input type="hidden" name="video_id" value="<?= $row['video_id'] ?>">

                                    <select
                                        name="publish"
                                        class="publish-select <?= $isPegawai ? '' : 'readonly' ?>"
                                        <?= $isPegawai ? 'onchange="this.form.submit()"' : 'disabled' ?>>
                                        <option value="belum"
                                            <?= ($row['publish'] ?? 'belum') === 'belum' ? 'selected' : '' ?>>
                                            Belum
                                        </option>

                                        <option value="sudah"
                                            <?= ($row['publish'] ?? '') === 'sudah' ? 'selected' : '' ?>>
                                            Sudah
                                        </option>
                                    </select>
                                </form>

                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>

                        </td>




                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;color:#888;">
                        Belum ada data script
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once "../includes/footer.php"; ?>