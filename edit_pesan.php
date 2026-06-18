<?php
require_once 'includes/auth.php';
$page_title = 'Edit Pesan';
include 'includes/header.php';
include 'includes/navbar.php';

$id_pesan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_pesan) {
    header("Location: kontak.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$stmt = mysqli_prepare($koneksi, "SELECT * FROM pesan WHERE id_pesan = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "ii", $id_pesan, $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pesan = mysqli_fetch_assoc($result);

if (!$pesan) {
    header("Location: kontak.php");
    exit;
}

$pesan_error = $_SESSION['pesan_error'] ?? '';
unset($_SESSION['pesan_error']);
?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 reveal" data-aos="zoom-in" data-aos-duration="800">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">Edit Pesan</h3>
                    <a href="kontak.php" class="btn btn-light rounded-pill"><i class="bi bi-arrow-left"></i> Kembali</a>
                </div>
                
                <?php if ($pesan_error): ?>
                    <div class="alert alert-danger mb-3"><?= e($pesan_error); ?></div>
                <?php endif; ?>

                <form method="post" action="update_pesan.php">
                    <input type="hidden" name="id_pesan" value="<?= (int)$pesan['id_pesan']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control text-muted" value="<?= e($_SESSION['nama']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control text-muted" value="<?= e($_SESSION['email']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subjek</label>
                        <input type="text" name="subjek" class="form-control" value="<?= e($pesan['subjek']); ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Isi Pesan</label>
                        <textarea name="isi_pesan" rows="6" class="form-control" required><?= e($pesan['isi_pesan']); ?></textarea>
                    </div>
                    
                    <button class="btn btn-primary rounded-pill px-4" type="submit">
                        <i class="bi bi-check-circle"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
