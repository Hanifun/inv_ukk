<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}
include __DIR__ . '/../config/koneksi.php';

$error = '';
$id = intval($_GET['id'] ?? 0);
$barang_id = 0;
$tipe = 'masuk';
$qty = 0;
$barangRows = [];
$selectedBarang = null;
$currentStok = 0;

if ($id <= 0) {
    header('Location: tampil.php');
    exit;
}

// Ambil data transaksi
$stmt = $koneksi->prepare('SELECT barang_id, tipe, qty FROM transaksi WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($barang_id, $tipe, $qty);
if (!$stmt->fetch()) {
    header('Location: tampil.php');
    exit;
}
$stmt->close();

$originalQty = $qty;

// Ambil data barang
$result = $koneksi->query('SELECT id, nama_barang, stok, harga FROM barang ORDER BY nama_barang ASC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $barangRows[] = $row;
        if (intval($row['id']) === $barang_id) {
            $selectedBarang = $row;
            $currentStok = intval($row['stok']);
        }
    }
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

    // Validasi qty
    if (!$selectedBarang) {
        $error = 'Barang tidak ditemukan.';
    } elseif ($qty <= 0) {
        $error = 'Jumlah transaksi harus lebih dari 0.';
    } elseif ($qty > 999999) {
        $error = 'Jumlah transaksi tidak boleh lebih dari 999999.';
    } else {
        // Hitung stok baru
        $stokAkhir = intval($selectedBarang['stok']);
        // Kembalikan stok lama
        if ($tipe === 'masuk') {
            $stokAkhir -= $originalQty;
        } else {
            $stokAkhir += $originalQty;
        }
        // Aplikasikan qty baru
        if ($tipe === 'masuk') {
            $stokAkhir += $qty;
        } else {
            $stokAkhir -= $qty;
        }

        if ($tipe === 'keluar' && $stokAkhir < 0) {
            $error = 'Stok tidak cukup untuk transaksi keluar.';
        } else {
            $koneksi->begin_transaction();
            try {
                $unitPrice = intval($selectedBarang['harga']);
                $totalPrice = $unitPrice * $qty;
                $stmt = $koneksi->prepare('UPDATE transaksi SET barang_id = ?, tipe = ?, qty = ?, unit_price = ?, total_price = ? WHERE id = ?');
                $stmt->bind_param('isiiii', $barang_id, $tipe, $qty, $unitPrice, $totalPrice, $id);
                $stmt->execute();
                $stmt->close();

                // Update stok barang
                $change = 0;
                if ($tipe === 'masuk') {
                    $change = $qty - $originalQty;
                } else {
                    $change = $originalQty - $qty;
                }
                $stmt = $koneksi->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
                $stmt->bind_param('ii', $change, $barang_id);
                $stmt->execute();
                $stmt->close();

                $koneksi->commit();
                header('Location: tampil.php');
                exit;
            } catch (Exception $e) {
                $koneksi->rollback();
                $error = 'Gagal memperbarui transaksi.';
            }
        }
    }
}

$page_title = 'Edit Transaksi';
$activePage = 'transaksi';
$rootPath = '..';
include __DIR__ . '/../template/header.php';
?>
<div class="mt-4">
    <div class="mb-3">
        <h5>Edit Transaksi</h5>
        <p class="form-note">Perbarui data transaksi barang masuk atau keluar.</p>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo esc($error); ?></div>
    <?php endif; ?>
    <div class="card card-simple p-4">
        <form method="post" class="validate-form" id="formEditTransaksi">
            <div class="mb-3">
                <label class="form-label">Barang <span class="text-danger">*</span></label>
                <select name="barang_id" id="barangSelect" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach ($barangRows as $item): ?>
                        <option value="<?php echo esc($item['id']); ?>" data-stok="<?php echo esc($item['stok']); ?>" 
                            <?php echo $selectedBarang && $selectedBarang['id'] === $item['id'] ? 'selected' : ''; ?>>
                            <?php echo esc($item['nama_barang']); ?> (stok: <?php echo esc($item['stok']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tipe Transaksi <span class="text-danger">*</span></label>
                <select name="tipe" id="tipeSelect" class="form-select" required>
                    <option value="masuk" <?php echo $tipe === 'masuk' ? 'selected' : ''; ?>>Masuk</option>
                    <option value="keluar" <?php echo $tipe === 'keluar' ? 'selected' : ''; ?>>Keluar</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                <input type="number" name="qty" id="qtyInput" class="form-control" 
                       value="<?php echo esc($qty); ?>" min="1" max="999999"
                       placeholder="Jumlah transaksi"
                       required>
                <small class="form-text text-muted">Maksimal 999999</small>
                <div id="stokWarning" class="alert alert-warning mt-2" style="display:none;"></div>
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="tampil.php" class="btn btn-white ms-2">Kembali</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../template/footer.php';
