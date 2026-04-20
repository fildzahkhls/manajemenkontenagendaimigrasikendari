<?php
require_once "../includes/auth.php";
require_once "../includes/role.php";

require_role(['pegawai']);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Script Post</title>

    <link rel="stylesheet" href="../public/assets/css/newpostscript.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="newpost-body">

    <div class="form-container">

        <!-- Top Bar (kembali ke Script) -->
        <div class="form-header">
            <a href="script.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
            <h2>New Script Post</h2>
        </div>

        <!-- FORM -->
        <form action="newpostscript_proses.php" method="POST">

            <label>Judul Script</label>
            <input type="text" name="judul" required>

            <label>Isi Script</label>
            <textarea name="isi" rows="8" required></textarea>

            <button type="submit" name="submit" class="submit-btn">
                <i class="fa-solid fa-paper-plane"></i> Submit Script
            </button>
        </form>
    </div>

</body>

</html>