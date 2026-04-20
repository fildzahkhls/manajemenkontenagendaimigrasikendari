<?php
session_start();
require_once __DIR__ . "/../config/db.php";


if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        header("Location: login.php?error=empty");
        exit;
    }

    $stmt = $pdo->prepare(
        "SELECT id, username, password, role 
         FROM user 
         WHERE username = :username"
    );

    $stmt->execute([
        ':username' => $username
    ]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        header("Location: index.php");
        exit;
    }

    header("Location: login.php?error=invalid");
    exit;
}
