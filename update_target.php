<?php
require_once 'includes/auth.php';
require_once 'koneksi.php';
$id_user = $_SESSION['id_user'];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: target_tabungan.php"); exit; }

$id_target = (int)($_POST['id_target'] ?? 0);
$nama_target = trim($_POST['nama_target'] ?? '');
$target_nominal = $_POST['target_nominal'] ?? '';
$nominal_terkumpul = $_POST['nominal_terkumpul'] ?? '';
$deadline = $_POST['deadline'] ?: null;
$keterangan = trim($_POST['keterangan'] ?? '');

if ($id_target <= 0 || $nama_target === '' || !is_numeric($target_nominal) || $target_nominal < 0 || !is_numeric($nominal_terkumpul) || $nominal_terkumpul < 0) {
    header("Location: edit_target.php?id=$id_target&error=validasi");
    exit;
}
$status = hitung_status_target($nominal_terkumpul, $target_nominal);
$stmt = mysqli_prepare($koneksi, "UPDATE target_tabungan SET nama_target = ?, target_nominal = ?, nominal_terkumpul = ?, deadline = ?, keterangan = ?, status = ? WHERE id_target = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "sddsssii", $nama_target, $target_nominal, $nominal_terkumpul, $deadline, $keterangan, $status, $id_target, $id_user);
mysqli_stmt_execute($stmt);
header("Location: target_tabungan.php?status=update_success");
exit;
?>
