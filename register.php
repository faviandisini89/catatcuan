<?php
$page_title = 'Register';
include 'includes/header.php';
include 'includes/navbar.php';
include 'send_email.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '') $errors[] = 'Nama lengkap wajib diisi.';
    if ($email === '') $errors[] = 'Email wajib diisi.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if ($password === '') $errors[] = 'Password wajib diisi.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirmasi) $errors[] = 'Password dan konfirmasi password harus sama.';

    if (empty($errors)) {
        $cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE email = ?");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $errors[] = 'Email sudah digunakan. Silakan gunakan email lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $otp_code = sprintf("%06d", mt_rand(0, 999999));
            $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, email, password, is_verified, verification_code, verification_expired) VALUES (?, ?, ?, 0, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
            mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hash, $otp_code);
            if (mysqli_stmt_execute($stmt)) {
                $emailTerkirim = kirimKodeVerifikasi($email, $nama, $otp_code);

                if ($emailTerkirim) {
                    header("Location: verifikasi_email.php?email=" . urlencode($email) . "&sent=success");
                    exit;
                } else {
                    header("Location: verifikasi_email.php?email=" . urlencode($email) . "&sent=failed");
                    exit;
                }
            } else {
                $errors[] = 'Register gagal. Silakan coba lagi.';
            }
        }
    }
}
?>
<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="auth-card reveal" data-aos="zoom-in" data-aos-duration="800">
                    <h3 class="fw-bold mb-2">Buat Akun CatatCuan</h3>
                    <p class="text-muted mb-4">Daftar untuk mulai mencatat keuangan pribadi.</p>
                    <?php if ($errors): ?><div class="alert alert-danger"><?php foreach ($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
                    <form method="post" autocomplete="off">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= e($_POST['nama'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="password" id="password" class="form-control password-input" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control password-input" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('konfirmasi_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 rounded-pill" type="submit">Register</button>
                    </form>
                    <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="login.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
