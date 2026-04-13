<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: auth/login.php');
    exit;
}
include __DIR__ . '/config/koneksi.php';

$page_title = 'Dashboard';
$activePage = 'dashboard';
$rootPath = '.';
include __DIR__ . '/template/header.php';

$totalBarang = 0;
$totalStok = 0;
$totalTransaksi = 0;
$totalMasuk = 0;
$totalKeluar = 0;
$barangRows = [];

$result = $koneksi->query('SELECT COUNT(*) AS total, COALESCE(SUM(stok), 0) AS stok FROM barang');
if ($result) {
    $data = $result->fetch_assoc();
    $totalBarang = intval($data['total']);
    $totalStok = intval($data['stok']);
}

$result = $koneksi->query("SELECT COUNT(*) AS total, COALESCE(SUM(CASE WHEN tipe='masuk' THEN total_price ELSE 0 END),0) AS masuk, COALESCE(SUM(CASE WHEN tipe='keluar' THEN total_price ELSE 0 END),0) AS keluar FROM transaksi");
if ($result) {
    $data = $result->fetch_assoc();
    $totalTransaksi = intval($data['total']);
    $totalMasuk = intval($data['masuk']);
    $totalKeluar = intval($data['keluar']);
}

$result = $koneksi->query('SELECT id, nama_barang, stok, harga FROM barang ORDER BY id DESC LIMIT 5');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $barangRows[] = $row;
    }
}
?>
<div class="mt-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-simple p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Total Barang</div>
                        <h3><?php echo esc($totalBarang); ?></h3>
                    </div>
                    <i class="bi bi-box-seam fs-1 text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-simple p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Total Stok</div>
                        <h3><?php echo esc($totalStok); ?></h3>
                    </div>
                    <i class="bi bi-stack fs-1 text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-simple p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Transaksi</div>
                        <h3><?php echo esc($totalTransaksi); ?></h3>
                    </div>
                    <i class="bi bi-arrow-left-right fs-1 text-secondary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5>Barang Terbaru</h5>
                <p class="form-note mb-0">Data barang terbaru ditampilkan di sini.</p>
            </div>
            <div>
                <a href="barang/tambah.php" class="btn btn-primary btn-sm">Tambah Barang</a>
                <a href="barang/tampil.php" class="btn btn-white btn-sm">Lihat Semua</a>
            </div>
        </div>
        <div class="card card-simple">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($barangRows)): ?>
                            <tr><td colspan="4" class="text-center text-muted">Belum ada barang.</td></tr>
                        <?php else: ?>
                            <?php foreach ($barangRows as $item): ?>
                                <tr>
                                    <td><?php echo esc($item['nama_barang']); ?></td>
                                    <td><?php echo esc($item['stok']); ?></td>
                                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <a href="barang/edit.php?id=<?php echo urlencode($item['id']); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="transaksi/tambah.php?barang_id=<?php echo urlencode($item['id']); ?>" class="btn btn-sm btn-outline-success">Transaksi</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/template/footer.php';
