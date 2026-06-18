<?php
$page_title = 'Login';
include 'includes/header.php';
include 'includes/navbar.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') $errors[] = 'Email wajib diisi.';
    if ($password === '') $errors[] = 'Password wajib diisi.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "SELECT id_user, nama, email, password, is_verified FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            if ($user['is_verified'] != 1) {
                $errors[] = 'Akun belum diverifikasi. Silakan verifikasi email terlebih dahulu.';
            } else {
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                header("Location: dashboard.php");
                exit;
            }
        } else {
            $errors[] = 'Email atau password salah.';
        }
    }
}
?>
<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="auth-card reveal" data-aos="zoom-in" data-aos-duration="800">
                    <h3 class="fw-bold mb-2">Login CatatCuan</h3>
                    <p class="text-muted mb-4">Masuk untuk melihat data keuangan pribadimu.</p>
                    <?php if (isset($_GET['register']) && $_GET['register'] === 'success'): ?><div class="alert alert-success">Register berhasil. Silakan login.</div><?php endif; ?>
                    <?php if (isset($_GET['verified']) && $_GET['verified'] === 'success'): ?><div class="alert alert-success">Email berhasil diverifikasi. Silakan login.</div><?php endif; ?>
                    <?php if ($errors): ?><div class="alert alert-danger"><?php foreach ($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="password" id="password" class="form-control password-input" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 rounded-pill" type="submit">Login</button>
                    </form>
                    <p class="text-center mt-4 mb-0">Belum punya akun? <a href="register.php">Register</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
