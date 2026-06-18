<?php
// File: kirim_ulang_kode.php
// Fungsi: Membuat kode OTP baru dan mengirim ulang ke email user yang belum terverifikasi.

$page_title = 'Kirim Ulang Kode';
include 'includes/header.php';
include 'includes/navbar.php';
include 'send_email.php';

$errors = [];
$success = '';
$email = trim($_GET['email'] ?? $_POST['email'] ?? '');

if ($email === '') {
    $errors[] = 'Email tidak ditemukan.';
} else {
    $stmt = mysqli_prepare($koneksi, "SELECT id_user, nama, email, is_verified FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        $errors[] = 'Akun tidak ditemukan.';
    } elseif ($user['is_verified'] == 1) {
        $errors[] = 'Akun ini sudah diverifikasi. Silakan login.';
    } else {
        $kode = (string) random_int(100000, 999999);
        $expired = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        $update = mysqli_prepare($koneksi, "UPDATE users SET verification_code = ?, verification_expired = ?, verification_attempts = 0 WHERE id_user = ?");
        mysqli_stmt_bind_param($update, "ssi", $kode, $expired, $user['id_user']);

        if (mysqli_stmt_execute($update)) {
            $terkirim = kirimKodeVerifikasi($user['email'], $user['nama'], $kode);

            if ($terkirim) {
                header('Location: verifikasi_email.php?email=' . urlencode($email) . '&resend=success');
                exit;
            } else {
                $errors[] = 'Kode baru berhasil dibuat, tetapi gagal dikirim ke email. Cek konfigurasi SMTP di send_email.php.';
            }
        } else {
            $errors[] = 'Gagal membuat kode baru. Silakan coba lagi.';
        }
    }
}
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="auth-card reveal text-center" data-aos="zoom-in" data-aos-duration="800">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="bi bi-envelope-arrow-up"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Kirim Ulang Kode</h3>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger text-start">
                            <?php foreach ($errors as $err) echo '<div>' . e($err) . '</div>'; ?>
                        </div>
                    <?php endif; ?>

                    <a href="verifikasi_email.php?email=<?= urlencode($email); ?>" class="btn btn-primary rounded-pill w-100 mt-2">
                        Kembali ke Verifikasi Email
                    </a>
                    <a href="login.php" class="btn btn-outline-primary rounded-pill w-100 mt-2">
                        Ke Halaman Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
