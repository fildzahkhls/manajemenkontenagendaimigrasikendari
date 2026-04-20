<?php
require_once "../includes/auth.php";
require_once "../config/db.php";

if (!isset($_POST['submit'])) {
    header("Location: script.php");
    exit;
}

$judul = trim($_POST['judul']);
$isi   = trim($_POST['isi']);
$user_id = $_SESSION['user_id'];

if ($judul === '' || $isi === '') {
    header("Location: newpostscript.php?error=empty");
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO scripts (judul, isi, status, created_by, created_at)
    VALUES (:judul, :isi, 'draft', :created_by, NOW())
");

$stmt->execute([
    'judul'       => $judul,
    'isi'         => $isi,
    'created_by'  => $_SESSION['user_id'],
]);


header("Location: script.php?success=created");
exit;
