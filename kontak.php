<?php
require_once 'includes/auth.php';
$page_title = 'Kontak';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_SESSION['nama'];
    $email = $_SESSION['email'];
    $subjek = trim($_POST['subjek'] ?? '');
    $isi_pesan = trim($_POST['isi_pesan'] ?? '');

    if ($subjek === '') $errors[] = 'Subjek wajib diisi.';
    if ($isi_pesan === '') $errors[] = 'Isi pesan wajib diisi.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO pesan (id_user, nama, email, subjek, isi_pesan) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issss", $id_user, $nama, $email, $subjek, $isi_pesan);
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Pesan berhasil dikirim dan tersimpan sebagai riwayat pribadi.';
        } else {
            $errors[] = 'Pesan gagal dikirim.';
        }
    }
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM pesan WHERE id_user = ? ORDER BY id_pesan DESC");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$pesan = mysqli_stmt_get_result($stmt);
?>
<main class="container py-4">
    <div class="row g-4">
        <div class="col-lg-5 reveal">
            <div class="content-card h-100">
                <h3 class="fw-bold mb-2">Form Komunikasi</h3>
                <p class="text-muted">Kirim pesan, saran, atau catatan. Riwayat pesan hanya terlihat oleh akunmu.</p>
                <?php if ($success): ?><div class="alert alert-success"><?= e($success); ?></div><?php endif; ?>
                <?php if ($errors): ?><div class="alert alert-danger"><?php foreach($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
                <form method="post">
                    <div class="mb-3"><label class="form-label">Nama</label><input type="text" class="form-control" value="<?= e($_SESSION['nama']); ?>" readonly></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= e($_SESSION['email']); ?>" readonly></div>
                    <div class="mb-3"><label class="form-label">Subjek</label><input type="text" name="subjek" class="form-control" value="<?= e($_POST['subjek'] ?? ''); ?>" required></div>
                    <div class="mb-4"><label class="form-label">Isi Pesan</label><textarea name="isi_pesan" rows="5" class="form-control" required><?= e($_POST['isi_pesan'] ?? ''); ?></textarea></div>
                    <button class="btn btn-primary rounded-pill w-100" type="submit"><i class="bi bi-send"></i> Kirim Pesan</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7 reveal">
            <div class="content-card h-100">
                <h4 class="fw-bold mb-3">Riwayat Pesan Pribadi</h4>
                <?php if (mysqli_num_rows($pesan) > 0): while($row = mysqli_fetch_assoc($pesan)): ?>
                    <div class="message-item">
                        <div class="d-flex justify-content-between gap-3"><strong><?= e($row['subjek']); ?></strong><small class="text-muted"><?= e(date('d M Y H:i', strtotime($row['created_at']))); ?></small></div>
                        <p class="mb-0 text-muted"><?= nl2br(e($row['isi_pesan'])); ?></p>
                    </div>
                <?php endwhile; else: ?>
                    <p class="text-muted">Belum ada pesan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
