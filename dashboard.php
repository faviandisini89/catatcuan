<?php
require_once 'includes/auth.php';
$page_title = 'Dashboard';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];

function get_sum($koneksi, $id_user, $jenis) {
    $stmt = mysqli_prepare($koneksi, "SELECT COALESCE(SUM(jumlah),0) AS total FROM transaksi WHERE id_user = ? AND jenis = ?");
    mysqli_stmt_bind_param($stmt, "is", $id_user, $jenis);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'] ?? 0;
}
function get_count_user($koneksi, $table, $id_user) {
    $allowed = ['transaksi', 'target_tabungan'];
    if (!in_array($table, $allowed)) return 0;
    $stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM $table WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'] ?? 0;
}

$total_pemasukan = get_sum($koneksi, $id_user, 'Pemasukan');
$total_pengeluaran = get_sum($koneksi, $id_user, 'Pengeluaran');
$saldo = $total_pemasukan - $total_pengeluaran;
$jumlah_transaksi = get_count_user($koneksi, 'transaksi', $id_user);
$jumlah_target = get_count_user($koneksi, 'target_tabungan', $id_user);

$stmt_target_aktif = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM target_tabungan WHERE id_user = ? AND status != 'Tercapai'");
mysqli_stmt_bind_param($stmt_target_aktif, "i", $id_user);
mysqli_stmt_execute($stmt_target_aktif);
$target_aktif = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_target_aktif))['total'] ?? 0;

$stmt_transaksi = mysqli_prepare($koneksi, "SELECT t.*, k.nama_kategori FROM transaksi t JOIN kategori k ON t.id_kategori = k.id_kategori WHERE t.id_user = ? ORDER BY t.tanggal DESC, t.id_transaksi DESC LIMIT 5");
mysqli_stmt_bind_param($stmt_transaksi, "i", $id_user);
mysqli_stmt_execute($stmt_transaksi);
$transaksi_terbaru = mysqli_stmt_get_result($stmt_transaksi);

$stmt_target = mysqli_prepare($koneksi, "SELECT * FROM target_tabungan WHERE id_user = ? ORDER BY id_target DESC LIMIT 3");
mysqli_stmt_bind_param($stmt_target, "i", $id_user);
mysqli_stmt_execute($stmt_target);
$target_terbaru = mysqli_stmt_get_result($stmt_target);
?>
<main class="container py-4">
    <div class="dashboard-hero reveal mb-4" data-aos="fade-down" data-aos-duration="800">
        <div>
            <p class="mb-1 text-white-50">Selamat datang kembali</p>
            <h2 class="fw-bold text-white mb-0">Halo, <?= e($_SESSION['nama']); ?> 👋</h2>
        </div>
        <div class="d-flex gap-2 flex-wrap mt-3 mt-md-0">
            <a href="tambah_transaksi.php" class="btn btn-light rounded-pill"><i class="bi bi-plus-circle"></i> Tambah Transaksi</a>
            <a href="tambah_target.php" class="btn btn-outline-light rounded-pill"><i class="bi bi-bullseye"></i> Tambah Target</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3 reveal" data-aos="fade-up" data-aos-delay="100" data-aos-duration="700"><div class="stat-card stat-saldo float-delay-1"><i class="bi bi-wallet2"></i><span>Total Saldo</span><h4><?= rupiah($saldo); ?></h4></div></div>
        <div class="col-md-6 col-xl-3 reveal" data-aos="fade-up" data-aos-delay="200" data-aos-duration="700"><div class="stat-card stat-income float-delay-2"><i class="bi bi-arrow-down-circle"></i><span>Total Pemasukan</span><h4><?= rupiah($total_pemasukan); ?></h4></div></div>
        <div class="col-md-6 col-xl-3 reveal" data-aos="fade-up" data-aos-delay="300" data-aos-duration="700"><div class="stat-card stat-expense float-delay-3"><i class="bi bi-arrow-up-circle"></i><span>Total Pengeluaran</span><h4><?= rupiah($total_pengeluaran); ?></h4></div></div>
        <div class="col-md-6 col-xl-3 reveal" data-aos="fade-up" data-aos-delay="400" data-aos-duration="700"><div class="stat-card stat-target float-delay-4"><i class="bi bi-bullseye"></i><span>Target Aktif</span><h4><?= (int)$target_aktif; ?> / <?= (int)$jumlah_target; ?></h4></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8 reveal" data-aos="fade-right" data-aos-delay="200" data-aos-duration="800">
            <div class="content-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Riwayat Transaksi Terbaru</h5>
                    <span class="badge text-bg-primary"><?= (int)$jumlah_transaksi; ?> transaksi</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Jumlah</th></tr></thead>
                        <tbody>
                        <?php if (mysqli_num_rows($transaksi_terbaru) > 0): while ($row = mysqli_fetch_assoc($transaksi_terbaru)): ?>
                            <tr>
                                <td><?= e(date('d M Y', strtotime($row['tanggal']))); ?></td>
                                <td><span class="badge <?= $row['jenis'] === 'Pemasukan' ? 'text-bg-success' : 'text-bg-danger'; ?>"><?= e($row['jenis']); ?></span></td>
                                <td><?= e($row['nama_kategori']); ?></td>
                                <td class="fw-semibold"><?= rupiah($row['jumlah']); ?></td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <a href="transaksi.php" class="btn btn-outline-primary rounded-pill mt-3">Lihat Semua Transaksi</a>
            </div>
        </div>
        <div class="col-lg-4 reveal" data-aos="fade-left" data-aos-delay="300" data-aos-duration="800">
            <div class="content-card h-100">
                <h5 class="fw-bold mb-3">Target Tabungan Terbaru</h5>
                <?php $t = 0; if (mysqli_num_rows($target_terbaru) > 0): while ($target = mysqli_fetch_assoc($target_terbaru)): $progress = progress_target($target['nominal_terkumpul'], $target['target_nominal']); ?>
                    <div class="target-mini mb-4" data-aos="fade-up" data-aos-delay="<?= 400 + ($t++ * 100); ?>" data-aos-duration="700">
                        <div class="d-flex justify-content-between"><strong><?= e($target['nama_target']); ?></strong><span><?= round($progress); ?>%</span></div>
                        <small class="text-muted"><?= rupiah($target['nominal_terkumpul']); ?> dari <?= rupiah($target['target_nominal']); ?></small>
                        <div class="progress mt-2"><div class="progress-bar" style="width: <?= $progress; ?>%"></div></div>
                    </div>
                <?php endwhile; else: ?>
                    <p class="text-muted">Belum ada target tabungan.</p>
                <?php endif; ?>
                <a href="target_tabungan.php" class="btn btn-outline-primary rounded-pill w-100 mt-2">Lihat Target</a>
            </div>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
