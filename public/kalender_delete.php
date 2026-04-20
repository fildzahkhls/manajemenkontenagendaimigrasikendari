<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

// validasi ID
if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    header("Location: kalender.php");
    exit;
}

$id = (int) $_GET['id'];

// hapus data
$stmt = $pdo->prepare("
    DELETE FROM calender_events
    WHERE id = :id
");
$stmt->execute(['id' => $id]);

header("Location: kalender.php");
exit;
