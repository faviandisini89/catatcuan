<?php
require_once 'includes/auth.php';
$page_title = 'Tambah Transaksi';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];
$errors = [];

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY jenis, nama_kategori");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $id_kategori = (int)($_POST['id_kategori'] ?? 0);
    $jumlah = $_POST['jumlah'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($tanggal === '') $errors[] = 'Tanggal wajib diisi.';
    if (!in_array($jenis, ['Pemasukan','Pengeluaran'])) $errors[] = 'Jenis transaksi tidak valid.';
    if ($id_kategori <= 0) $errors[] = 'Kategori wajib dipilih.';
    if ($jumlah === '' || !is_numeric($jumlah)) $errors[] = 'Jumlah harus berupa angka.';
    if (is_numeric($jumlah) && $jumlah < 0) $errors[] = 'Jumlah tidak boleh minus.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (id_user, id_kategori, tanggal, jenis, jumlah, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iissds", $id_user, $id_kategori, $tanggal, $jenis, $jumlah, $keterangan);
        mysqli_stmt_execute($stmt);
        header("Location: transaksi.php?status=tambah_success");
        exit;
    }
}
?>
<main class="container py-4">
    <div class="form-card reveal mx-auto" data-aos="zoom-in" data-aos-duration="800">
        <h3 class="fw-bold mb-2">Tambah Transaksi</h3>
        <p class="text-muted mb-4">Catat pemasukan atau pengeluaran baru.</p>
        <?php if ($errors): ?><div class="alert alert-danger"><?php foreach($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
        <form method="post" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= e($_POST['tanggal'] ?? date('Y-m-d')); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Jenis</label><select name="jenis" id="jenisTransaksi" class="form-select" required><option value="">Pilih Jenis</option><option value="Pemasukan" <?= ($_POST['jenis'] ?? '')==='Pemasukan'?'selected':''; ?>>Pemasukan</option><option value="Pengeluaran" <?= ($_POST['jenis'] ?? '')==='Pengeluaran'?'selected':''; ?>>Pengeluaran</option></select></div>
                <div class="col-md-6"><label class="form-label">Kategori</label><select name="id_kategori" id="kategoriSelect" class="form-select" required><option value="">Pilih Kategori</option><?php mysqli_data_seek($kategori,0); while($kat=mysqli_fetch_assoc($kategori)): ?><option value="<?= (int)$kat['id_kategori']; ?>" data-jenis="<?= e($kat['jenis']); ?>" <?= ((int)($_POST['id_kategori'] ?? 0)===(int)$kat['id_kategori'])?'selected':''; ?>><?= e($kat['nama_kategori']); ?> - <?= e($kat['jenis']); ?></option><?php endwhile; ?></select></div>
                <div class="col-md-6"><label class="form-label">Jumlah</label><input type="number" name="jumlah" min="0" step="100" class="form-control" value="<?= e($_POST['jumlah'] ?? ''); ?>" required></div>
                <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="4" placeholder="Contoh: makan siang, uang saku, bayar internet"><?= e($_POST['keterangan'] ?? ''); ?></textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button class="btn btn-primary rounded-pill px-4" type="submit">Simpan</button><a href="transaksi.php" class="btn btn-light rounded-pill px-4">Kembali</a></div>
        </form>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
