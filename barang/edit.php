<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}
include __DIR__ . '/../config/koneksi.php';

$error = '';
$id = intval($_GET['id'] ?? 0);
$nama = '';
$stok = 0;
$harga = 0;

if ($id <= 0) {
    header('Location: tampil.php');
    exit;
}

$stmt = $koneksi->prepare('SELECT nama_barang, stok, harga FROM barang WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($nama, $stok, $harga);
if (!$stmt->fetch()) {
    header('Location: tampil.php');
    exit;
}
$stmt->close();

$stok = intval($_POST['stok'] ?? 0);
$harga = intval($_POST['harga'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
  

$page_title = 'Edit Barang';
$activePage = 'barang';
$rootPath = '..';
include __DIR__ . '/../template/header.php';
?>
<div class="mt-4">
    <div class="mb-3">
        <h5>Edit Barang</h5>
        <p class="form-note">Perbarui nama, stok, atau harga barang.</p>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo esc($error); ?></div>
    <?php endif; ?>
    <div class="card card-simple p-4">
        <form method="post" class="validate-form" id="formEditBarang">
            <div class="mb-3">
                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control" 
                       value="<?php echo esc($nama); ?>" 
                       minlength="3" maxlength="100"
                       placeholder="Misal: Meja Kantor, Monitor LED, dll"
                       required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok" id="stok" class="form-control" 
                       value="<?php echo esc($stok); ?>" 
                       min="1" max="999999"
                       placeholder="Jumlah stok barang"
                       required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="harga" id="harga" class="form-control" 
                       value="<?php echo esc($harga); ?>" 
                       min="1" max="999999999"
                       placeholder="Harga per unit"
                       required>
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="tampil.php" class="btn btn-white ms-2">Kembali</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../template/footer.php';
