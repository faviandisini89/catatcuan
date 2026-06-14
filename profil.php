<?php
require_once 'includes/auth.php';
$page_title = 'Profil';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'update_nama') {
        $nama = trim($_POST['nama'] ?? '');
        if ($nama === '') {
            $errors[] = 'Nama tidak boleh kosong.';
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET nama = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, "si", $nama, $id_user);
            mysqli_stmt_execute($stmt);
            $_SESSION['nama'] = $nama;
            $success = 'Nama berhasil diperbarui.';
        }
    }
    if ($aksi === 'update_password') {
        $password_lama = $_POST['password_lama'] ?? '';
        $password_baru = $_POST['password_baru'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';
        $stmt = mysqli_prepare($koneksi, "SELECT password FROM users WHERE id_user = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_user);
        mysqli_stmt_execute($stmt);
        $userpass = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$userpass || !password_verify($password_lama, $userpass['password'])) $errors[] = 'Password lama salah.';
        if (strlen($password_baru) < 6) $errors[] = 'Password baru minimal 6 karakter.';
        if ($password_baru !== $konfirmasi) $errors[] = 'Konfirmasi password baru tidak sama.';
        if (empty($errors)) {
            $hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET password = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, "si", $hash, $id_user);
            mysqli_stmt_execute($stmt);
            $success = 'Password berhasil diperbarui.';
        }
    }
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$stmt1 = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM transaksi WHERE id_user = ?");
mysqli_stmt_bind_param($stmt1, "i", $id_user);
mysqli_stmt_execute($stmt1);
$jml_transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt1))['total'] ?? 0;
$stmt2 = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM target_tabungan WHERE id_user = ?");
mysqli_stmt_bind_param($stmt2, "i", $id_user);
mysqli_stmt_execute($stmt2);
$jml_target = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2))['total'] ?? 0;
?>
<main class="container py-4">
    <div class="row g-4">
        <div class="col-lg-4 reveal">
            <div class="content-card text-center h-100">
                <div class="profile-avatar mx-auto mb-3"><i class="bi bi-person"></i></div>
                <h4 class="fw-bold mb-1"><?= e($user['nama']); ?></h4>
                <p class="text-muted"><?= e($user['email']); ?></p>
                <p class="small text-muted">Akun dibuat: <?= e(date('d M Y', strtotime($user['created_at']))); ?></p>
                <div class="row g-3 mt-3">
                    <div class="col-6"><div class="mini-profile"><strong><?= (int)$jml_transaksi; ?></strong><span>Transaksi</span></div></div>
                    <div class="col-6"><div class="mini-profile"><strong><?= (int)$jml_target; ?></strong><span>Target</span></div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-8 reveal">
            <div class="content-card mb-4">
                <h4 class="fw-bold">Edit Nama</h4>
                <?php if ($success): ?><div class="alert alert-success"><?= e($success); ?></div><?php endif; ?>
                <?php if ($errors): ?><div class="alert alert-danger"><?php foreach($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
                <form method="post" class="row g-3 align-items-end">
                    <input type="hidden" name="aksi" value="update_nama">
                    <div class="col-md-8"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" value="<?= e($user['nama']); ?>" required></div>
                    <div class="col-md-4"><button class="btn btn-primary rounded-pill w-100" type="submit">Simpan Nama</button></div>
                </form>
            </div>
            <div class="content-card">
                <h4 class="fw-bold">Edit Password</h4>
                <form method="post" class="row g-3">
                    <input type="hidden" name="aksi" value="update_password">
                    <div class="col-md-12"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="konfirmasi_password" class="form-control" required></div>
                    <div class="col-12"><button class="btn btn-primary rounded-pill px-4" type="submit">Update Password</button></div>
                </form>
            </div>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
