<?php
require_once 'includes/auth.php';
$page_title = 'Tambah Target';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_target = trim($_POST['nama_target'] ?? '');
    $target_nominal = $_POST['target_nominal'] ?? '';
    $nominal_terkumpul = $_POST['nominal_terkumpul'] ?? 0;
    $deadline = $_POST['deadline'] ?: null;
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($nama_target === '') $errors[] = 'Nama target wajib diisi.';
    if ($target_nominal === '' || !is_numeric($target_nominal)) $errors[] = 'Target nominal harus angka.';
    if (is_numeric($target_nominal) && $target_nominal < 0) $errors[] = 'Target nominal tidak boleh minus.';
    if ($nominal_terkumpul === '' || !is_numeric($nominal_terkumpul)) $errors[] = 'Nominal terkumpul harus angka.';
    if (is_numeric($nominal_terkumpul) && $nominal_terkumpul < 0) $errors[] = 'Nominal terkumpul tidak boleh minus.';

    if (empty($errors)) {
        $status = hitung_status_target($nominal_terkumpul, $target_nominal);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO target_tabungan (id_user, nama_target, target_nominal, nominal_terkumpul, deadline, keterangan, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isddsss", $id_user, $nama_target, $target_nominal, $nominal_terkumpul, $deadline, $keterangan, $status);
        mysqli_stmt_execute($stmt);
        header("Location: target_tabungan.php?status=tambah_success");
        exit;
    }
}
?>
<main class="container py-4">
    <div class="form-card reveal mx-auto" data-aos="zoom-in" data-aos-duration="800">
        <h3 class="fw-bold mb-2">Tambah Target Tabungan</h3>
        <p class="text-muted mb-4">Buat target seperti beli laptop, bayar UKT, atau dana darurat.</p>
        <?php if ($errors): ?><div class="alert alert-danger"><?php foreach($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Target</label><input type="text" name="nama_target" class="form-control" value="<?= e($_POST['nama_target'] ?? ''); ?>" placeholder="Contoh: Bayar UKT" required></div>
                <div class="col-md-6"><label class="form-label">Deadline</label><input type="date" name="deadline" class="form-control" value="<?= e($_POST['deadline'] ?? ''); ?>"></div>
                <div class="col-md-6"><label class="form-label">Target Nominal</label><input type="number" name="target_nominal" min="0" step="100" class="form-control" value="<?= e($_POST['target_nominal'] ?? ''); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Nominal Terkumpul</label><input type="number" name="nominal_terkumpul" min="0" step="100" class="form-control" value="<?= e($_POST['nominal_terkumpul'] ?? '0'); ?>" required></div>
                <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="4"><?= e($_POST['keterangan'] ?? ''); ?></textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button class="btn btn-primary rounded-pill px-4" type="submit">Simpan</button><a href="target_tabungan.php" class="btn btn-light rounded-pill px-4">Kembali</a></div>
        </form>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
