<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}
include __DIR__ . '/../config/koneksi.php';

$page_title = 'Riwayat Transaksi';
$activePage = 'transaksi';
$rootPath = '..';
include __DIR__ . '/../template/header.php';

$transaksiRows = [];
$result = $koneksi->query('SELECT t.id, b.nama_barang AS barang_nama, t.tipe, t.qty, t.total_price, DATE_FORMAT(t.created_at, "%d/%m/%Y %H:%i") AS waktu FROM transaksi t LEFT JOIN barang b ON t.barang_id = b.id ORDER BY t.id DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $transaksiRows[] = $row;
    }
}
?>
<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5>Riwayat Transaksi</h5>
            <p class="form-note mb-0">Semua transaksi masuk dan keluar.</p>
        </div>
        <a href="tambah.php" class="btn btn-primary">Tambah Transaksi</a>
    </div>
    <div class="card card-simple">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Barang</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transaksiRows)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada transaksi.</td></tr>
                    <?php else: ?>
                        <?php foreach ($transaksiRows as $index => $item): ?>
                            <tr>
                                <td><?php echo esc($index + 1); ?></td>
                                <td><?php echo esc($item['barang_nama'] ?: 'Barang dihapus'); ?></td>
                                <td><?php echo esc(ucfirst($item['tipe'])); ?></td>
                                <td><?php echo esc($item['qty']); ?></td>
                                <td>Rp <?php echo number_format($item['total_price'], 0, ',', '.'); ?></td>
                                <td><?php echo esc($item['waktu']); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo esc($item['id']); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="hapus.php?id=<?php echo esc($item['id']); ?>" class="btn btn-sm btn-outline-danger btn-delete">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../template/footer.php';
