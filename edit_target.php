<?php
require_once 'includes/auth.php';
$page_title = 'Edit Target';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];
$id_target = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT * FROM target_tabungan WHERE id_target = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "ii", $id_target, $id_user);
mysqli_stmt_execute($stmt);
$target = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<main class="container py-4">
    <div class="form-card reveal mx-auto" data-aos="zoom-in" data-aos-duration="800">
        <h3 class="fw-bold mb-2">Edit Target Tabungan</h3>
        <p class="text-muted mb-4">Status akan dihitung ulang otomatis setelah update.</p>
        <?php if (!$target): ?>
            <div class="alert alert-warning">Data target tidak tersedia atau bukan milik akun ini.</div><a href="target_tabungan.php" class="btn btn-primary rounded-pill">Kembali</a>
        <?php else: ?>
        <form method="post" action="update_target.php">
            <input type="hidden" name="id_target" value="<?= (int)$target['id_target']; ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Target</label><input type="text" name="nama_target" class="form-control" value="<?= e($target['nama_target']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Deadline</label><input type="date" name="deadline" class="form-control" value="<?= e($target['deadline']); ?>"></div>
                <div class="col-md-6"><label class="form-label">Target Nominal</label><input type="number" name="target_nominal" min="0" step="100" class="form-control" value="<?= e($target['target_nominal']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Nominal Terkumpul</label><input type="number" name="nominal_terkumpul" min="0" step="100" class="form-control" value="<?= e($target['nominal_terkumpul']); ?>" required></div>
                <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="4"><?= e($target['keterangan']); ?></textarea></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button class="btn btn-primary rounded-pill px-4" type="submit">Update</button><a href="target_tabungan.php" class="btn btn-light rounded-pill px-4">Kembali</a></div>
        </form>
        <?php endif; ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
