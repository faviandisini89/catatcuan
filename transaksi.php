<?php
require_once 'includes/auth.php';
$page_title = 'Transaksi';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];

$jenis = $_GET['jenis'] ?? '';
$bulan = $_GET['bulan'] ?? '';
$cari = trim($_GET['cari'] ?? '');

$sql = "SELECT t.*, k.nama_kategori FROM transaksi t JOIN kategori k ON t.id_kategori = k.id_kategori WHERE t.id_user = ?";
$params = [$id_user];
$types = "i";

if (in_array($jenis, ['Pemasukan', 'Pengeluaran'])) {
    $sql .= " AND t.jenis = ?";
    $params[] = $jenis;
    $types .= "s";
}
if ($bulan !== '') {
    $sql .= " AND DATE_FORMAT(t.tanggal, '%Y-%m') = ?";
    $params[] = $bulan;
    $types .= "s";
}
if ($cari !== '') {
    $sql .= " AND t.keterangan LIKE ?";
    $params[] = "%$cari%";
    $types .= "s";
}
$sql .= " ORDER BY t.tanggal DESC, t.id_transaksi DESC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);
?>
<main class="container py-4">
    <div class="page-heading reveal" data-aos="fade-down" data-aos-duration="700"><div><h2 class="fw-bold">Transaksi Keuangan</h2><p class="text-muted">Kelola pemasukan dan pengeluaran pribadimu.</p></div><a href="tambah_transaksi.php" class="btn btn-primary rounded-pill"><i class="bi bi-plus-circle"></i> Tambah Transaksi</a></div>
    <div class="content-card reveal mb-4" data-aos="fade-up" data-aos-duration="700">
        <form class="row g-3" method="get">
            <div class="col-md-3"><label class="form-label">Jenis</label><select name="jenis" class="form-select"><option value="">Semua</option><option value="Pemasukan" <?= $jenis==='Pemasukan'?'selected':''; ?>>Pemasukan</option><option value="Pengeluaran" <?= $jenis==='Pengeluaran'?'selected':''; ?>>Pengeluaran</option></select></div>
            <div class="col-md-3"><label class="form-label">Bulan</label><input type="month" name="bulan" class="form-control" value="<?= e($bulan); ?>"></div>
            <div class="col-md-4"><label class="form-label">Cari Keterangan</label><input type="text" name="cari" class="form-control" placeholder="Contoh: makan siang" value="<?= e($cari); ?>"></div>
            <div class="col-md-2 d-flex align-items-end gap-2"><button class="btn btn-primary w-100" type="submit">Filter</button><a href="transaksi.php" class="btn btn-light">Reset</a></div>
        </form>
    </div>
    <div class="content-card reveal" data-aos="fade-up" data-aos-delay="150" data-aos-duration="800">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>No</th><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Jumlah</th><th>Keterangan</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $no=1; if (mysqli_num_rows($data)>0): while($row=mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= e(date('d M Y', strtotime($row['tanggal']))); ?></td>
                        <td><span class="badge <?= $row['jenis']==='Pemasukan'?'text-bg-success':'text-bg-danger'; ?>"><?= e($row['jenis']); ?></span></td>
                        <td><?= e($row['nama_kategori']); ?></td>
                        <td class="fw-semibold"><?= rupiah($row['jumlah']); ?></td>
                        <td><?= e($row['keterangan']); ?></td>
                        <td><a href="edit_transaksi.php?id=<?= (int)$row['id_transaksi']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a> <a href="hapus_transaksi.php?id=<?= (int)$row['id_transaksi']; ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data transaksi.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
