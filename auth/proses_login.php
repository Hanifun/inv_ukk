<?php
session_start();
require_once '../config/koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    $_SESSION['login_error'] = 'Username dan password harus diisi.';
    header('Location: login.php');
    exit;
}

$stmt = $koneksi->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['user'] = $username;
        $_SESSION['user_id'] = $user['id'];
        header('Location: ../dashboard.php');
        exit;
    }
}

$_SESSION['login_error'] = 'Username atau password tidak valid.';
header('Location: login.php');
exit;
