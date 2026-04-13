<?php
// config/koneksi.php
// Pastikan gunakan PHP 8.2+ dan MySQLi.
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'inventaris';

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($koneksi->connect_error) {
    die('Koneksi database gagal: ' . $koneksi->connect_error);
}
$koneksi->set_charset('utf8mb4');

function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
