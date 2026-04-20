<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | TIKIM Imigrasi Kendari</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="login-body">

    <div class="login-wrapper">

        <!-- LEFT -->
        <div class="login-left">
            <img src="assets/img/logoimig.png" alt="Login Illustration">
            <h2>TIKIM Imigrasi Kendari</h2>
            <p>Sistem Internal Manajemen Konten dan Agenda</p>
        </div>

        <!-- RIGHT -->
        <div class="login-right">
            <h3>Member Login</h3>

            <form action="loginproses.php" method="POST">
                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required>
                </div>

                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <div class="login-alert error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <?php
                        if ($_GET['error'] === 'invalid') {
                            echo "Username atau password salah.";
                        } elseif ($_GET['error'] === 'empty') {
                            echo "Username dan password wajib diisi.";
                        }
                        ?>
                    </div>
                <?php endif; ?>


                <button class="login-btn" name="login">
                    Login
                </button>

                <div class="login-footer">
                    <a href="#">Lupa password?</a>
                </div>
            </form>
        </div>

    </div>

</body>

</html>