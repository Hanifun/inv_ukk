<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}
include __DIR__ . '/../config/koneksi.php';

$error = '';
$nama = '';
$stok = '';
$harga = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $stok = intval($_POST['stok'] ?? 0);
    $harga = intval($_POST['harga'] ?? 0);

    if ($nama === '' || $stok <= 0 || $harga <= 0) {
        $error = 'Lengkapi semua data dengan benar.';
    } else {
        $stmt = $koneksi->prepare('INSERT INTO barang (nama_barang, stok, harga) VALUES (?, ?, ?)');
        $stmt->bind_param('sii', $nama, $stok, $harga);
        if ($stmt->execute()) {
            header('Location: tampil.php');
            exit;
        }
        $error = 'Gagal menyimpan data barang.';
    }
}

$page_title = 'Tambah Barang';
$activePage = 'barang';
$rootPath = '..';
include __DIR__ . '/../template/header.php';
?>
<div class="mt-4">
    <div class="mb-3">
        <h5>Tambah Barang</h5>
        <p class="form-note">Isi nama, stok, dan harga barang.</p>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo esc($error); ?></div>
    <?php endif; ?>
    <div class="card card-simple p-4">
        <form method="post" class="validate-form">
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama" class="form-control" value="<?php echo esc($nama); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?php echo esc($stok); ?>" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?php echo esc($harga); ?>" min="1" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="tampil.php" class="btn btn-white ms-2">Batal</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../template/footer.php';
