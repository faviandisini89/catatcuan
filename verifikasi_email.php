<?php
$page_title = 'Verifikasi Email';
include 'includes/header.php';
include 'includes/navbar.php';

$email = trim($_GET['email'] ?? $_POST['email'] ?? '');
$errors = [];
$success = '';

$user = null;
if ($email === '') {
    $errors[] = 'Email tidak valid atau tidak ditemukan.';
} else {
    // Get user details
    $stmt = mysqli_prepare($koneksi, "SELECT id_user, is_verified, verification_code, verification_expired, verification_attempts FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        $errors[] = 'Email tidak terdaftar.';
    } elseif ($user['is_verified'] == 1) {
        $success = 'Email Anda sudah diverifikasi. Silakan login.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user && $user['is_verified'] == 0) {
    $otp_input = trim($_POST['otp'] ?? '');

    if ($otp_input === '') {
        $errors[] = 'Kode OTP wajib diisi.';
    } else {
        if ($user['verification_attempts'] >= 5) {
            $errors[] = 'Percobaan verifikasi terlalu banyak.';
        } else {
            // Check expiry in a timezone-safe manner using MySQL server time comparison
            $check_exp = mysqli_prepare($koneksi, "SELECT (NOW() > verification_expired) AS is_expired FROM users WHERE email = ?");
            mysqli_stmt_bind_param($check_exp, "s", $email);
            mysqli_stmt_execute($check_exp);
            $res_exp = mysqli_fetch_assoc(mysqli_stmt_get_result($check_exp));
            $is_expired = $res_exp['is_expired'] ?? 0;

            if ($is_expired) {
                $errors[] = 'Kode verifikasi sudah kedaluwarsa.';
            } elseif ($user['verification_code'] !== $otp_input) {
                // Increment verification attempts
                $new_attempts = $user['verification_attempts'] + 1;
                $upd = mysqli_prepare($koneksi, "UPDATE users SET verification_attempts = ? WHERE email = ?");
                mysqli_stmt_bind_param($upd, "is", $new_attempts, $email);
                mysqli_stmt_execute($upd);

                $user['verification_attempts'] = $new_attempts; // Update local data representation

                if ($new_attempts >= 5) {
                    $errors[] = 'Percobaan verifikasi terlalu banyak.';
                } else {
                    $errors[] = 'Kode OTP salah. Silakan coba lagi.';
                }
            } else {
                // Verification successful
                $upd = mysqli_prepare($koneksi, "UPDATE users SET is_verified = 1, verification_code = NULL, verification_expired = NULL, verification_attempts = 0, verified_at = NOW() WHERE email = ?");
                mysqli_stmt_bind_param($upd, "s", $email);
                if (mysqli_stmt_execute($upd)) {
                    header("Location: login.php?verified=success");
                    exit;
                } else {
                    $errors[] = 'Gagal memverifikasi akun. Silakan coba lagi.';
                }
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
                    <h3 class="fw-bold mb-2">Verifikasi Email</h3>
                    <p class="text-muted mb-4">Masukkan 6 digit kode OTP yang sudah dikirim ke email kamu.</p>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= e($success); ?></div>
                        <a href="login.php" class="btn btn-primary w-100 rounded-pill mt-2">Menuju Halaman Login</a>
                    <?php else: ?>
                        <?php if (isset($_GET['sent']) && $_GET['sent'] === 'success'): ?>
                            <div class="alert alert-success">
                                Kode OTP sudah dikirim ke email kamu. Silakan cek kotak masuk atau folder spam.
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['sent']) && $_GET['sent'] === 'failed'): ?>
                            <div class="alert alert-warning">
                                Akun berhasil dibuat, tetapi kode OTP gagal dikirim. Silakan klik kirim ulang kode.
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['resend']) && $_GET['resend'] === 'success'): ?>
                            <div class="alert alert-success">
                                Kode OTP baru berhasil dikirim ke email kamu.
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['resend']) && $_GET['resend'] === 'failed'): ?>
                            <div class="alert alert-danger">
                                Kode OTP gagal dikirim ulang. Silakan cek konfigurasi email SMTP.
                            </div>
                        <?php endif; ?>

                        <?php if ($errors): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $err): ?>
                                    <div><?= e($err); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($user && $user['is_verified'] == 0 && $user['verification_attempts'] < 5): ?>
                            <form method="post" autocomplete="off">
                                <div class="mb-3">
                                    <label class="form-label">Email Anda</label>
                                    <input type="email" name="email" class="form-control bg-light" value="<?= e($email); ?>" readonly>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Kode OTP</label>
                                    <input type="text" name="otp" id="otp"class="form-control text-center fw-bold fs-4 tracking-widest"placeholder="000000" maxlength="6" inputmode="numeric"autocomplete="one-time-code"pattern="[0-9]{6}"oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"required>
                                    <div class="form-text text-center mt-2">Cek kotak masuk atau folder spam email kamu.</div>
                                </div>
                                <button class="btn btn-primary w-100 rounded-pill" type="submit">Verifikasi Akun</button>
                                <p class="text-center mt-3 mb-0">
                                    Tidak menerima kode?
                                    <a href="kirim_ulang_kode.php?email=<?= urlencode($email); ?>">
                                        Kirim ulang kode
                                    </a>
                                </p>
                            </form>
                        <?php else: ?>
                            <div class="text-center mt-4">
                                <a href="register.php" class="btn btn-outline-primary rounded-pill px-4">Kembali ke Register</a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <p class="text-center mt-4 mb-0">Sudah verifikasi? <a href="login.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
