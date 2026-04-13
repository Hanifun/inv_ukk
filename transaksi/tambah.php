<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}
include __DIR__ . '/../config/koneksi.php';

$error = '';
$barang_id = intval($_GET['barang_id'] ?? 0);
$tipe = 'masuk';
$qty = 1;
$barangRows = [];
$selectedBarang = null;

$result = $koneksi->query('SELECT id, nama_barang, stok, harga FROM barang ORDER BY nama_barang ASC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $barangRows[] = $row;
        if ($barang_id && intval($row['id']) === $barang_id) {
            $selectedBarang = $row;
        }
    }
}

if (empty($selectedBarang) && !empty($barangRows)) {
    $selectedBarang = $barangRows[0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barang_id = intval($_POST['barang_id'] ?? 0);
    $tipe = $_POST['tipe'] === 'keluar' ? 'keluar' : 'masuk';
    $qty = intval($_POST['qty'] ?? 0);

    $stmt = $koneksi->prepare('SELECT id, nama_barang, stok, harga FROM barang WHERE id = ?');
    $stmt->bind_param('i', $barang_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $selectedBarang = $result->fetch_assoc();
    $stmt->close();

    if (!$selectedBarang || $qty <= 0) {
        $error = 'Pilih barang valid dan jumlah transaksi lebih dari 0.';
    } elseif ($tipe === 'keluar' && $qty > intval($selectedBarang['stok'])) {
        $error = 'Stok tidak cukup untuk transaksi keluar.';
    } else {
        $change = $tipe === 'masuk' ? $qty : -$qty;
        $totalPrice = intval($selectedBarang['harga']) * $qty;

        $koneksi->begin_transaction();
        try {
            $stmt = $koneksi->prepare('INSERT INTO transaksi (barang_id, tipe, qty, unit_price, total_price, keterangan, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
            $unitPrice = intval($selectedBarang['harga']);
            $keterangan = ''; // bisa ditambahkan input untuk keterangan
            $stmt->bind_param('isiiis', $barang_id, $tipe, $qty, $unitPrice, $totalPrice, $keterangan);
            $stmt->execute();
            $stmt->close();

            $stmt = $koneksi->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
            $stmt->bind_param('ii', $change, $barang_id);
            $stmt->execute();
            $stmt->close();

            $koneksi->commit();
            header('Location: tampil.php');
            exit;
        } catch (Exception $e) {
            $koneksi->rollback();
            $error = 'Gagal menyimpan transaksi.';
        }
    }
}

$page_title = 'Tambah Transaksi';
$activePage = 'transaksi';
$rootPath = '..';
include __DIR__ . '/../template/header.php';
?>
<div class="mt-4">
    <div class="mb-3">
        <h5>Tambah Transaksi</h5>
        <p class="form-note">Pilih barang lalu tentukan jenis transaksi masuk atau keluar.</p>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo esc($error); ?></div>
    <?php endif; ?>
    <div class="card card-simple p-4">
        <form method="post" class="validate-form">
            <div class="mb-3">
                <label class="form-label">Barang</label>
                <select name="barang_id" class="form-select" required>
                    <?php foreach ($barangRows as $item): ?>
                        <option value="<?php echo esc($item['id']); ?>" <?php echo $selectedBarang && $selectedBarang['id'] === $item['id'] ? 'selected' : ''; ?>>
                            <?php echo esc($item['nama_barang']); ?> (stok: <?php echo esc($item['stok']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tipe Transaksi</label>
                <select name="tipe" class="form-select">
                    <option value="masuk" <?php echo $tipe === 'masuk' ? 'selected' : ''; ?>>Masuk</option>
                    <option value="keluar" <?php echo $tipe === 'keluar' ? 'selected' : ''; ?>>Keluar</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="qty" class="form-control" value="<?php echo esc($qty); ?>" min="1" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
            <a href="tampil.php" class="btn btn-white ms-2">Batal</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../template/footer.php';
