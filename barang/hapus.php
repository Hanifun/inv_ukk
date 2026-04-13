<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}
include __DIR__ . '/../config/koneksi.php';

$rootPath = '..';
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $koneksi->prepare('DELETE FROM barang WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: tampil.php');
exit;
