<?php
require_once 'includes/auth.php';
$page_title = 'Edit Transaksi';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];
$id_transaksi = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_user);
mysqli_stmt_execute($stmt);
$transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY jenis, nama_kategori");
?>
<main class="container py-4">
    <div class="form-card reveal mx-auto" data-aos="zoom-in" data-aos-duration="800">
        <h3 class="fw-bold mb-2">Edit Transaksi</h3>
        <p class="text-muted mb-4">User hanya bisa mengedit transaksi miliknya sendiri.</p>
        <?php if (!$transaksi): ?>
            <div class="alert alert-warning">Data transaksi tidak tersedia atau bukan milik akun ini.</div>
            <a href="transaksi.php" class="btn btn-primary rounded-pill">Kembali</a>
        <?php else: ?>
        <form method="post" action="update_transaksi.php">
            <input type="hidden" name="id_transaksi" value="<?= (int)$transaksi['id_transaksi']; ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= e($transaksi['tanggal']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Jenis</label><select name="jenis" id="jenisTransaksi" class="form-select" required><option value="Pemasukan" <?= $transaksi['jenis']==='Pemasukan'?'selected':''; ?>>Pemasukan</option><option value="Pengeluaran" <?= $transaksi['jenis']==='Pengeluaran'?'selected':''; ?>>Pengeluaran</option></select></div>
                <div class="col-md-6"><label class="form-label">Kategori</label><select name="id_kategori" id="kategoriSelect" class="form-select" required><?php while($kat=mysqli_fetch_assoc($kategori)): ?><option value="<?= (int)$kat['id_kategori']; ?>" data-jenis="<?= e($kat['jenis']); ?>" <?= ((int)$transaksi['id_kategori']===(int)$kat['id_kategori'])?'selected':''; ?>><?= e($kat['nama_kategori']); ?> - <?= e($kat['jenis']); ?></option><?php endwhile; ?></select></div>
                <div class="col-md-6"><label class="form-label">Jumlah</label><input type="number" name="jumlah" min="0" step="100" class="form-control" value="<?= e($transaksi['jumlah']); ?>" required></div>
                <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="4"><?= e($transaksi['keterangan']); ?></textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button class="btn btn-primary rounded-pill px-4" type="submit">Update</button><a href="transaksi.php" class="btn btn-light rounded-pill px-4">Kembali</a></div>
        </form>
        <?php endif; ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
