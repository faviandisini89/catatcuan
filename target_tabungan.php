<?php
require_once 'includes/auth.php';
$page_title = 'Target Tabungan';
include 'includes/header.php';
include 'includes/navbar.php';
$id_user = $_SESSION['id_user'];
$stmt = mysqli_prepare($koneksi, "SELECT * FROM target_tabungan WHERE id_user = ? ORDER BY id_target DESC");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);
?>
<main class="container py-4">
    <div class="page-heading reveal" data-aos="fade-down" data-aos-duration="700">
        <div><h2 class="fw-bold">Target Tabungan</h2><p class="text-muted">Pantau progres tabungan pribadimu.</p></div>
        <a href="tambah_target.php" class="btn btn-primary rounded-pill"><i class="bi bi-plus-circle"></i> Tambah Target</a>
    </div>
    <div class="row g-4">
        <?php $i = 0; if (mysqli_num_rows($data) > 0): while($row = mysqli_fetch_assoc($data)): $progress = progress_target($row['nominal_terkumpul'], $row['target_nominal']); $sisa = max(0, $row['target_nominal'] - $row['nominal_terkumpul']); ?>
            <div class="col-md-6 col-xl-4 reveal" data-aos="fade-up" data-aos-delay="<?= $i++ * 100; ?>" data-aos-duration="800">
                <div class="content-card target-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1"><?= e($row['nama_target']); ?></h5>
                            <span class="badge <?= $row['status']==='Tercapai'?'text-bg-success':($row['status']==='Hampir Tercapai'?'text-bg-warning':'text-bg-secondary'); ?>"><?= e($row['status']); ?></span>
                        </div>
                        <i class="bi bi-bullseye target-icon"></i>
                    </div>
                    <p class="text-muted small mb-2">Deadline: <?= $row['deadline'] ? e(date('d M Y', strtotime($row['deadline']))) : '-'; ?></p>
                    <div class="d-flex justify-content-between small"><span>Terkumpul</span><strong><?= rupiah($row['nominal_terkumpul']); ?></strong></div>
                    <div class="d-flex justify-content-between small"><span>Target</span><strong><?= rupiah($row['target_nominal']); ?></strong></div>
                    <div class="d-flex justify-content-between small mb-2"><span>Sisa</span><strong><?= rupiah($sisa); ?></strong></div>
                    <div class="progress mb-2"><div class="progress-bar" style="width: <?= $progress; ?>%"></div></div>
                    <div class="text-end small text-muted mb-3"><?= round($progress, 1); ?>%</div>
                    <p class="small text-muted"><?= e($row['keterangan']); ?></p>
                    <div class="d-flex gap-2 mt-auto"><a href="edit_target.php?id=<?= (int)$row['id_target']; ?>" class="btn btn-warning btn-sm flex-fill"><i class="bi bi-pencil"></i> Edit</a><a href="hapus_target.php?id=<?= (int)$row['id_target']; ?>" class="btn btn-danger btn-sm flex-fill btn-delete"><i class="bi bi-trash"></i> Hapus</a></div>
                </div>
            </div>
        <?php endwhile; else: ?>
            <div class="col-12"><div class="content-card text-center py-5 reveal"><i class="bi bi-bullseye display-4 text-muted"></i><h5 class="fw-bold mt-3">Belum ada target tabungan</h5><p class="text-muted">Buat target pertama untuk mulai memantau progres tabunganmu.</p><a href="tambah_target.php" class="btn btn-primary rounded-pill">Tambah Target</a></div></div>
        <?php endif; ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
