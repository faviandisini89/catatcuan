<?php
$is_login   = isset($_SESSION['id_user']);
$is_landing = (basename($_SERVER['PHP_SELF']) === 'index.php');
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top nav-blur">
    <div class="container">
       <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= $is_login ? 'dashboard.php' : 'index.php' ?>">
            <img src="assets/img/logo-catatcuan.png" alt="Logo CatatCuan" class="logo-navbar">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php if ($is_login): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-grid"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="transaksi.php"><i class="bi bi-arrow-left-right"></i> Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="target_tabungan.php"><i class="bi bi-bullseye"></i> Target Tabungan</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php"><i class="bi bi-chat-dots"></i> Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="profil.php"><i class="bi bi-person-circle"></i> Profil</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm px-3" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                <?php elseif ($is_landing): ?>
                    <li class="nav-item"><a class="nav-link nav-anchor active" href="#hero"><i class="bi bi-house-heart"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link nav-anchor" href="#tentang"><i class="bi bi-info-circle"></i> Tentang</a></li>
                    <li class="nav-item"><a class="nav-link nav-anchor" href="#fitur"><i class="bi bi-stars"></i> Fitur</a></li>
                    <li class="nav-item"><a class="nav-link nav-anchor" href="#cara-kerja"><i class="bi bi-list-ol"></i> Cara Kerja</a></li>
                    <li class="nav-item"><a class="nav-link nav-anchor" href="#faq"><i class="bi bi-question-circle"></i> FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm px-3 rounded-pill" href="register.php"><i class="bi bi-person-plus"></i> Daftar Gratis</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-heart"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm px-3" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
