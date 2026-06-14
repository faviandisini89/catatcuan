<?php $page_title = 'Beranda'; include 'includes/header.php'; include 'includes/navbar.php'; ?>
<main>
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-75 py-5">
                <div class="col-lg-6 reveal">
                    <span class="badge rounded-pill text-bg-light mb-3 shadow-sm">Website Dinamis Keuangan Pribadi</span>
                    <h1 class="display-4 fw-bold text-white mb-3">CatatCuan</h1>
                    <p class="lead text-white-75 mb-4">Kelola pemasukan, pengeluaran, saldo, dan target tabungan pribadi dalam satu dashboard yang rapi, aman, dan mudah digunakan.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="login.php" class="btn btn-light btn-lg rounded-pill px-4"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                        <a href="register.php" class="btn btn-outline-light btn-lg rounded-pill px-4"><i class="bi bi-person-plus"></i> Register</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 reveal delay-1">
                    <div class="hero-card glass-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <p class="text-white-50 mb-1">Saldo Bulan Ini</p>
                                <h2 class="text-white fw-bold">Rp 2.450.000</h2>
                            </div>
                            <i class="bi bi-wallet2 hero-icon"></i>
                        </div>
                        <div class="row g-3">
                            <div class="col-6"><div class="mini-card"><span>Pemasukan</span><strong>Rp 3.000.000</strong></div></div>
                            <div class="col-6"><div class="mini-card"><span>Pengeluaran</span><strong>Rp 550.000</strong></div></div>
                        </div>
                        <div class="mt-4">
                            <div class="d-flex justify-content-between text-white small mb-2"><span>Target Beli Laptop</span><span>72%</span></div>
                            <div class="progress"><div class="progress-bar" style="width:72%"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="text-center mb-5 reveal">
            <h2 class="fw-bold">Fitur Utama CatatCuan</h2>
            <p class="text-muted">Semua data keuangan hanya bisa dilihat oleh akun pemilik data.</p>
        </div>
        <div class="row g-4">
            <?php
            $fitur = [
                ['bi-cash-coin', 'Catat Pemasukan', 'Simpan semua sumber uang masuk seperti uang saku, gaji, bonus, dan hadiah.'],
                ['bi-cart-dash', 'Catat Pengeluaran', 'Pantau uang keluar untuk makan, transportasi, kuliah, internet, hiburan, dan lainnya.'],
                ['bi-wallet', 'Pantau Saldo', 'Saldo dihitung otomatis dari total pemasukan dikurangi total pengeluaran.'],
                ['bi-bullseye', 'Target Tabungan', 'Buat target seperti bayar UKT, beli laptop, dana darurat, atau liburan.'],
                ['bi-bar-chart-line', 'Progress Tabungan', 'Lihat progress target tabungan dengan progress bar dan status otomatis.'],
                ['bi-chat-square-text', 'Form Komunikasi', 'Kirim catatan, saran, atau pesan pribadi melalui form komunikasi.'],
            ];
            foreach ($fitur as $item): ?>
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card h-100">
                        <i class="bi <?= $item[0]; ?> feature-icon"></i>
                        <h5 class="fw-bold mt-3"><?= $item[1]; ?></h5>
                        <p class="text-muted mb-0"><?= $item[2]; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
