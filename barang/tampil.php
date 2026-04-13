<?php
session_start();
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}
include __DIR__ . '/../config/koneksi.php';

$page_title = 'Data Barang';
$activePage = 'barang';
$rootPath = '..';
include __DIR__ . '/../template/header.php';

$barangRows = [];
$result = $koneksi->query('SELECT id, nama_barang, stok, harga FROM barang ORDER BY id DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $barangRows[] = $row;
    }
}
?>
<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5>Data Barang</h5>
            <p class="form-note mb-0">Kelola stok, harga, dan barang inventaris.</p>
        </div>
        <a href="tambah.php" class="btn btn-primary">Tambah Barang</a>
    </div>
    <div class="card card-simple">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($barangRows)): ?>
                        <tr><td colspan="5" class="text-center text-muted">Belum ada barang.</td></tr>
                    <?php else: ?>
                        <?php foreach ($barangRows as $index => $item): ?>
                            <tr>
                                <td><?php echo esc($index + 1); ?></td>
                                <td><?php echo esc($item['nama_barang']); ?></td>
                                <td><?php echo esc($item['stok']); ?></td>
                                <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo urlencode($item['id']); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="../transaksi/tambah.php?barang_id=<?php echo urlencode($item['id']); ?>" class="btn btn-sm btn-outline-success">Transaksi</a>
                                    <a href="hapus.php?id=<?php echo urlencode($item['id']); ?>" class="btn btn-sm btn-outline-danger btn-delete">Hapus</a>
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
