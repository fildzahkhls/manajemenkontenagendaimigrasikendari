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
    <title>Upload Video Baru | TIKIM Imigrasi Kendari</title>

    <!-- CSS GLOBAL -->
    <link rel="stylesheet" href="../public/assets/css/style.css">

    <!-- CSS HALAMAN NEW VIDEO -->
    <link rel="stylesheet" href="../public/assets/css/newpostvideo.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="newvideo-body">

    <div class="video-form-container">

        <div class="video-form-header">
            <a href="video.php" class="video-back-btn">
                <i class="fa-solid fa-chevron-left"></i> Back
            </a>
            <h2>Upload Video Baru</h2>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data">

            <label>Judul Video</label>
            <input type="text" name="title" placeholder="Masukkan judul video..." required>

            <label>Deskripsi</label>
            <textarea name="description" placeholder="Masukkan deskripsi video..." required></textarea>

            <label>Upload Video (MP4)</label>
            <input type="file" name="video_file" accept="video/mp4" required>

            <button type="submit" class="video-submit-btn">
                <i class="fa-solid fa-upload"></i> Upload Video
            </button>

        </form>

    </div>

</body>

</html>