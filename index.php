<?php $page_title = 'Beranda'; include 'includes/header.php'; include 'includes/navbar.php'; ?>
<main>
    <?php if (isset($_GET['account_deleted']) && $_GET['account_deleted'] === 'success'): ?>
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> Akun berhasil dihapus.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- ===== 1. HERO SECTION ===== -->
    <section class="hero-section" id="hero">
        <!-- Animated background blobs -->
        <div class="hero-blobs" aria-hidden="true">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
        </div>
        <!-- Floating decorative icons -->
        <div class="hero-float-icons" aria-hidden="true">
            <div class="flt-icon flt-icon-1"><i class="bi bi-cash-coin"></i></div>
            <div class="flt-icon flt-icon-2"><i class="bi bi-bullseye"></i></div>
            <div class="flt-icon flt-icon-3"><i class="bi bi-wallet2"></i></div>
            <div class="flt-icon flt-icon-4"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="flt-icon flt-icon-5"><i class="bi bi-shield-check"></i></div>
            <div class="flt-icon flt-icon-6"><i class="bi bi-piggy-bank"></i></div>
        </div>
        <div class="container">
            <div class="row align-items-center min-vh-80 py-5">
                <!-- Left: Text -->
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge rounded-pill text-bg-light mb-3 shadow-sm" data-aos="fade-down" data-aos-delay="0">
                        <i class="bi bi-stars me-1"></i> Aplikasi Keuangan Pribadi
                    </span>
                    <h1 class="display-4 fw-bold text-white mb-2" data-aos="fade-up" data-aos-delay="80">
                        CatatCuan
                    </h1>
                    <div class="hero-typing-wrapper mb-3" data-aos="fade-up" data-aos-delay="150">
                        <span class="text-white-75 lead me-2">Keuanganmu jadi</span>
                        <span id="typing-text" class="typing-text fw-bold text-white"></span>
                    </div>
                    <p class="lead text-white-75 mb-4" data-aos="fade-up" data-aos-delay="220">
                        Catat pemasukan, pengeluaran, pantau saldo otomatis, dan raih target tabunganmu — semua dalam satu dashboard yang rapi, aman, dan mudah digunakan.
                    </p>
                    <div class="d-flex gap-3 flex-wrap" data-aos="fade-up" data-aos-delay="300">
                        <a href="login.php" class="btn btn-light btn-lg rounded-pill px-4 hero-btn-main">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                        <a href="register.php" class="btn btn-outline-light btn-lg rounded-pill px-4">
                            <i class="bi bi-person-plus me-1"></i> Daftar Gratis
                        </a>
                    </div>
                    <!-- Trust badges -->
                    <div class="hero-trust-row mt-4" data-aos="fade-up" data-aos-delay="380">
                        <span class="hero-trust-badge"><i class="bi bi-shield-check text-success me-1"></i> Aman & Pribadi</span>
                        <span class="hero-trust-badge"><i class="bi bi-lightning-charge text-warning me-1"></i> Serba Otomatis</span>
                        <span class="hero-trust-badge"><i class="bi bi-phone text-info me-1"></i> Responsif</span>
                    </div>
                </div>
                <!-- Right: Floating preview card -->
                <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="hero-card-wrapper">
                        <!-- Main card -->
                        <div class="hero-card glass-card p-4 floating-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <p class="text-white-50 mb-1 small"><i class="bi bi-calendar3 me-1"></i> Bulan Ini</p>
                                    <p class="text-white-50 mb-1">Saldo Bersih</p>
                                    <h2 class="text-white fw-bold mb-0">Rp 2.450.000</h2>
                                </div>
                                <i class="bi bi-wallet2 hero-icon"></i>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <div class="mini-card">
                                        <span><i class="bi bi-arrow-up-circle text-success me-1"></i> Pemasukan</span>
                                        <strong>Rp 3.000.000</strong>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mini-card">
                                        <span><i class="bi bi-arrow-down-circle text-danger me-1"></i> Pengeluaran</span>
                                        <strong>Rp 550.000</strong>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between text-white small mb-2">
                                    <span><i class="bi bi-bullseye me-1"></i> Target Beli Laptop</span>
                                    <span class="fw-bold">72%</span>
                                </div>
                                <div class="progress" style="height:10px;">
                                    <div class="progress-bar" style="width:72%"></div>
                                </div>
                                <div class="d-flex justify-content-between text-white-50 small mt-2">
                                    <span>Rp 7.200.000 / Rp 10.000.000</span>
                                    <span class="badge text-bg-light badge-sm">Aktif</span>
                                </div>
                            </div>
                        </div>
                        <!-- Floating mini cards -->
                        <div class="hero-mini-float hero-mini-float-tl">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span class="small fw-semibold text-white">Data Tersimpan</span>
                        </div>
                        <div class="hero-mini-float hero-mini-float-br">
                            <i class="bi bi-shield-fill-check text-warning me-2"></i>
                            <span class="small fw-semibold text-white">100% Aman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wave divider -->
        <div class="hero-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#f4f9fb"/>
            </svg>
        </div>
    </section>

    <!-- ===== 2. STATISTIK RINGKAS ===== -->
    <section class="py-5 section-highlight">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <?php
                $stats = [
                    ['bi-shield-lock',      '100%',    'Data Pribadi',     'Hanya kamu yang bisa melihat keuanganmu',    'stat-highlight-blue'],
                    ['bi-arrow-left-right', '2 Jenis', 'Transaksi',        'Pemasukan dan pengeluaran tercatat rapi',    'stat-highlight-teal'],
                    ['bi-graph-up-arrow',   'Real-time','Pantau Saldo',    'Saldo diperbarui otomatis setiap saat',      'stat-highlight-purple'],
                    ['bi-bullseye',         'Tanpa',   'Batas Target',     'Buat sebanyak apapun target tabunganmu',     'stat-highlight-green'],
                ];
                foreach ($stats as $i => $s): ?>
                    <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                        <div class="stat-highlight-card <?= $s[4] ?> text-center h-100">
                            <div class="stat-hl-icon"><i class="bi <?= $s[0] ?>"></i></div>
                            <div class="stat-hl-number"><?= $s[1] ?></div>
                            <div class="stat-hl-label fw-bold"><?= $s[2] ?></div>
                            <p class="text-muted small mb-0"><?= $s[3] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== 3. TENTANG CATATCUAN ===== -->
    <section class="py-5 bg-white" id="tentang">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="0">
                    <div class="about-visual">
                        <div class="about-gradient-bg"></div>
                        <div class="about-card-stack">
                            <div class="abt-card abt-card-1">
                                <i class="bi bi-cash-coin"></i>
                                <div>
                                    <div class="abt-label">Pemasukan</div>
                                    <div class="abt-val text-success fw-bold">+Rp 3.000.000</div>
                                </div>
                            </div>
                            <div class="abt-card abt-card-2">
                                <i class="bi bi-cart-dash"></i>
                                <div>
                                    <div class="abt-label">Pengeluaran</div>
                                    <div class="abt-val text-danger fw-bold">-Rp 550.000</div>
                                </div>
                            </div>
                            <div class="abt-card abt-card-3">
                                <i class="bi bi-wallet2"></i>
                                <div>
                                    <div class="abt-label">Saldo Bersih</div>
                                    <div class="abt-val text-primary fw-bold">Rp 2.450.000</div>
                                </div>
                            </div>
                        </div>
                        <!-- Floating orb decoration -->
                        <div class="about-orb about-orb-1"></div>
                        <div class="about-orb about-orb-2"></div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
                    <span class="section-tag">Tentang CatatCuan</span>
                    <h2 class="fw-bold mt-2 mb-3">Satu Aplikasi untuk Semua<br>Kebutuhan Keuanganmu</h2>
                    <p class="text-muted mb-4">
                        CatatCuan adalah aplikasi pencatat keuangan pribadi yang dirancang untuk membantu kamu mencatat setiap pemasukan dan pengeluaran, memantau saldo secara otomatis, serta mengelola target tabungan dengan mudah dan terorganisir — kapan saja dan di mana saja.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                Catat pemasukan & pengeluaran
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                Saldo dihitung otomatis
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                Target tabungan dengan progress bar
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                Verifikasi akun via kode OTP email
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                Data 100% pribadi per pengguna
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                Tampilan modern & responsif
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="register.php" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-rocket-takeoff me-1"></i> Mulai Gratis Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 4. FITUR UTAMA ===== -->
    <section class="py-5 section-features" id="fitur">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-tag">Fitur Unggulan</span>
                <h2 class="fw-bold mt-2">Semua yang Kamu Butuhkan</h2>
                <p class="text-muted">Fitur lengkap untuk mengelola keuangan pribadi dengan nyaman dan aman.</p>
            </div>
            <div class="row g-4">
                <?php
                $fitur = [
                    ['bi-cash-coin',        'Catat Pemasukan',      'Simpan semua sumber uang masuk — uang saku, gaji, bonus, hadiah, dan lainnya dengan detail kategori.',         100],
                    ['bi-cart-dash',        'Catat Pengeluaran',    'Pantau setiap uang keluar untuk makan, transportasi, kuliah, hiburan, dan kebutuhan lainnya.',                 200],
                    ['bi-wallet',           'Pantau Saldo',         'Saldo terhitung secara otomatis — selisih pemasukan dan pengeluaran tersaji langsung di dashboard.',           300],
                    ['bi-bullseye',         'Target Tabungan',      'Buat target menabung untuk apapun yang kamu impikan, lengkap dengan progress bar pencapaian.',                 100],
                    ['bi-bar-chart-line',   'Progress Menabung',    'Visualisasi progres tabungan secara real-time dengan status Tercapai, Aktif, atau Belum Mulai.',               200],
                    ['bi-envelope-check',   'Verifikasi Email',     'Keamanan ekstra: akun baru wajib diverifikasi dengan kode unik yang dikirim langsung ke emailmu.',             300],
                    ['bi-chat-square-text', 'Form Pesan',           'Kirim catatan, pertanyaan, atau saran melalui form pesan yang tersedia langsung di dalam aplikasi.',           100],
                    ['bi-person-lock',      'Data Terisolasi',      'Setiap catatan hanya bisa diakses oleh pemilik akun. Privasi keuanganmu terjaga sepenuhnya.',                  200],
                ];
                foreach ($fitur as $f): ?>
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $f[3] ?>">
                        <div class="feature-card h-100">
                            <i class="bi <?= $f[0] ?> feature-icon"></i>
                            <h5 class="fw-bold mt-3 mb-2"><?= $f[1] ?></h5>
                            <p class="text-muted mb-0 small"><?= $f[2] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== 5. CARA KERJA ===== -->
    <section class="py-5 bg-white" id="cara-kerja">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-tag">Panduan Singkat</span>
                <h2 class="fw-bold mt-2">Cara Kerja CatatCuan</h2>
                <p class="text-muted">Mulai menggunakan CatatCuan hanya dalam 4 langkah mudah.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <?php
                $steps = [
                    ['01', 'bi-person-plus-fill',  'Buat Akun',           'Daftar dengan nama, email, dan kata sandi — proses cepat kurang dari semenit.',                           0],
                    ['02', 'bi-envelope-at-fill',  'Verifikasi Email',    'Cek emailmu dan masukkan kode verifikasi untuk mengaktifkan akun secara aman.',                          150],
                    ['03', 'bi-pencil-square',     'Catat Transaksi',     'Mulai tambahkan pemasukan dan pengeluaran harian. Saldo langsung terupdate otomatis.',                   300],
                    ['04', 'bi-graph-up-arrow',    'Pantau & Rencanakan', 'Lihat ringkasan keuangan, pantau progres tabungan, dan buat rencana finansial yang lebih baik.',         450],
                ];
                foreach ($steps as $step): ?>
                    <div class="col-sm-6 col-lg-3" data-aos="flip-left" data-aos-delay="<?= $step[4] ?>">
                        <div class="step-card text-center h-100">
                            <div class="step-number"><?= $step[0] ?></div>
                            <div class="step-icon-wrap">
                                <i class="bi <?= $step[1] ?>"></i>
                            </div>
                            <h5 class="fw-bold mb-2"><?= $step[2] ?></h5>
                            <p class="text-muted small mb-0"><?= $step[3] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== 6. KEUNGGULAN ===== -->
    <section class="py-5 section-features">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-tag">Mengapa CatatCuan?</span>
                <h2 class="fw-bold mt-2">Keunggulan yang Membedakan</h2>
                <p class="text-muted">Dirancang khusus untuk kenyamanan dan keamanan setiap penggunanya.</p>
            </div>
            <div class="row g-4">
                <?php
                $keunggulan = [
                    ['bi-person-lock',     'Data Pribadi & Rahasia',   'Setiap catatan keuangan hanya bisa diakses oleh pemilik akun. Tidak ada satu pun pengguna lain yang bisa melihat datamu.',         'fade-right', 0],
                    ['bi-calculator',      'Saldo Otomatis',           'Saldo selalu akurat karena dihitung otomatis dari seluruh riwayat pemasukan dan pengeluaran yang kamu catat.',                      'fade-up',    100],
                    ['bi-phone',           'Tampilan Responsif',       'Nyaman digunakan di smartphone, tablet, maupun komputer. Desain menyesuaikan layar apapun secara otomatis.',                       'fade-up',    200],
                    ['bi-palette',         'Antarmuka Modern',         'Tampilan bersih, estetik, dan intuitif — mudah digunakan bahkan bagi yang baru pertama kali mencatat keuangan.',                   'fade-left',  300],
                    ['bi-bell',            'Notifikasi Progress',      'Status pencapaian target tabunganmu diperbarui otomatis: Belum Mulai, Sedang Berjalan, atau Tercapai.',                            'fade-right', 100],
                    ['bi-sliders',         'Kelola Sesukamu',          'Tambah, ubah, atau hapus catatan transaksi dan target tabungan kapan saja, sesuai kebutuhan dan kondisi keuanganmu.',              'fade-left',  200],
                ];
                foreach ($keunggulan as $k): ?>
                    <div class="col-md-6 col-lg-4" data-aos="<?= $k[3] ?>" data-aos-delay="<?= $k[4] ?>">
                        <div class="keunggulan-card h-100">
                            <div class="keunggulan-icon">
                                <i class="bi <?= $k[0] ?>"></i>
                            </div>
                            <h5 class="fw-bold mb-2"><?= $k[1] ?></h5>
                            <p class="text-muted small mb-0"><?= $k[2] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== 7. KEAMANAN DATA ===== -->
    <section class="py-5 section-security">
        <!-- Floating security particles -->
        <div class="security-particles" aria-hidden="true">
            <div class="sec-particle sec-p-1"><i class="bi bi-lock-fill"></i></div>
            <div class="sec-particle sec-p-2"><i class="bi bi-shield-fill"></i></div>
            <div class="sec-particle sec-p-3"><i class="bi bi-key-fill"></i></div>
            <div class="sec-particle sec-p-4"><i class="bi bi-eye-slash-fill"></i></div>
        </div>
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="section-tag-light">Keamanan Data</span>
                    <h2 class="fw-bold text-white mt-2 mb-3">Datamu Aman<br>Bersama CatatCuan</h2>
                    <p class="text-white-75 mb-4">Kami mengutamakan keamanan dan privasi data penggunamu. Setiap aspek sistem dirancang agar data keuanganmu tetap aman, tersembunyi, dan hanya bisa kamu akses sendiri.</p>
                    <div class="row g-3">
                        <?php
                        $security = [
                            ['bi-key-fill',       'Keamanan Kata Sandi', 'Kata sandimu disimpan dalam format terenkripsi sehingga tidak bisa dibaca siapapun — bahkan oleh sistem.'],
                            ['bi-person-badge',   'Sesi Login Aman',     'Setiap sesi login terverifikasi dan terikat pada akun yang sah, sehingga tidak bisa disalahgunakan.'],
                            ['bi-database-lock',  'Data Terisolasi',     'Semua catatan keuangan, target, dan pesan difilter ketat — hanya tampil untuk pemilik akun yang login.'],
                            ['bi-envelope-check', 'Verifikasi OTP',      'Setiap pendaftaran akun baru wajib diverifikasi lewat kode unik yang dikirim ke emailmu.'],
                        ];
                        foreach ($security as $s): ?>
                            <div class="col-sm-6">
                                <div class="security-point">
                                    <div class="security-icon"><i class="bi <?= $s[0] ?>"></i></div>
                                    <div>
                                        <div class="fw-bold text-white small"><?= $s[1] ?></div>
                                        <div class="text-white-50 small"><?= $s[2] ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="150">
                    <div class="security-visual">
                        <div class="security-shield-wrap">
                            <i class="bi bi-shield-fill-check security-shield-icon"></i>
                            <div class="security-ring security-ring-1"></div>
                            <div class="security-ring security-ring-2"></div>
                            <div class="security-ring security-ring-3"></div>
                        </div>
                        <div class="security-badge-list">
                            <div class="sec-badge"><i class="bi bi-lock-fill me-2"></i> Kata Sandi Terenkripsi</div>
                            <div class="sec-badge"><i class="bi bi-person-check-fill me-2"></i> Verifikasi OTP Email</div>
                            <div class="sec-badge"><i class="bi bi-eye-slash-fill me-2"></i> Data Sepenuhnya Pribadi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 8. FAQ ===== -->
    <section class="py-5 bg-white" id="faq">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-tag">Pertanyaan Umum</span>
                <h2 class="fw-bold mt-2">Ada yang Ingin Ditanyakan?</h2>
                <p class="text-muted">Temukan jawaban atas pertanyaan yang paling sering ditanyakan tentang CatatCuan.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                    <div class="accordion faq-accordion" id="faqAccordion">
                        <?php
                        $faqs = [
                            ['Apakah CatatCuan gratis untuk digunakan?',
                             'Ya! CatatCuan sepenuhnya gratis. Tidak ada biaya berlangganan, tidak ada fitur premium berbayar, dan tidak ada iklan. Seluruh fitur dapat kamu gunakan secara penuh tanpa biaya apapun.'],
                            ['Apakah catatan keuangan saya bisa dilihat orang lain?',
                             'Tidak sama sekali. Setiap data di CatatCuan — termasuk transaksi, target tabungan, dan pesan — hanya bisa diakses oleh akun yang mencatatnya. Tidak ada pengguna lain maupun pihak manapun yang bisa melihat catatan keuanganmu.'],
                            ['Bagaimana cara kerja verifikasi email?',
                             'Setelah mendaftar, sistem akan mengirimkan kode verifikasi 6 digit ke alamat emailmu. Masukkan kode tersebut di halaman verifikasi untuk mengaktifkan akun. Proses ini memastikan hanya kamu yang bisa mengakses akunmu.'],
                            ['Apakah saldo saya dihitung secara otomatis?',
                             'Ya! Saldo dihitung secara otomatis dari seluruh transaksi yang kamu catat. Setiap kali kamu menambahkan pemasukan atau pengeluaran baru, saldo di dashboard akan langsung diperbarui tanpa perlu dihitung manual.'],
                            ['Apakah saya bisa membuat lebih dari satu target tabungan?',
                             'Tentu saja! Kamu bisa membuat sebanyak apapun target tabungan sesuai kebutuhan — mulai dari menabung untuk liburan, membeli gadget, dana darurat, hingga kebutuhan pendidikan. Setiap target dilengkapi progress bar dan status pencapaian otomatis.'],
                        ];
                        foreach ($faqs as $i => $faq): ?>
                            <div class="accordion-item faq-item" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"
                                        aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq<?= $i ?>">
                                        <i class="bi bi-question-circle-fill me-2 text-primary"></i>
                                        <?= $faq[0] ?>
                                    </button>
                                </h2>
                                <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <?= $faq[1] ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 9. CALL TO ACTION ===== -->
    <section class="section-cta py-5">
        <div class="container">
            <div class="cta-card text-center" data-aos="zoom-in">
                <div class="cta-glow" aria-hidden="true"></div>
                <!-- Floating icons inside CTA -->
                <div class="cta-float-icons" aria-hidden="true">
                    <span class="cta-fi cta-fi-1"><i class="bi bi-cash-coin"></i></span>
                    <span class="cta-fi cta-fi-2"><i class="bi bi-graph-up-arrow"></i></span>
                    <span class="cta-fi cta-fi-3"><i class="bi bi-piggy-bank"></i></span>
                    <span class="cta-fi cta-fi-4"><i class="bi bi-wallet2"></i></span>
                </div>
                <span class="section-tag-light mb-3 d-inline-block">Mulai Sekarang</span>
                <h2 class="fw-bold text-white mb-3">Siap Mengelola Keuanganmu<br>dengan Lebih Cerdas?</h2>
                <p class="text-white-75 mb-4 mx-auto" style="max-width:500px;">
                    Bergabunglah dan mulai catat setiap transaksi, pantau saldo, serta raih target tabunganmu bersama CatatCuan — gratis selamanya.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="register.php" class="btn btn-light btn-lg rounded-pill px-5 cta-btn-main">
                        <i class="bi bi-rocket-takeoff me-1"></i> Daftar Gratis
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-lg rounded-pill px-5">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>
<?php include 'includes/footer.php'; ?>
