<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

$id     = $_POST['id'];
$status = $_POST['desain'];

$stmt = $pdo->prepare("
    UPDATE calender_events
    SET desain = :status
    WHERE id = :id
");
$stmt->execute([
    'status' => $status,
    'id'     => $id
]);


$bulan   = $_POST['bulan'] ?? date('n');
$tahun   = $_POST['tahun'] ?? date('Y');
$tanggal = $_POST['tanggal'] ?? null;


$url = "kalender.php?bulan=$bulan&tahun=$tahun";
if ($tanggal) $url .= "&tanggal=$tanggal";

header("Location: $url");
exit;
