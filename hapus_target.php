<?php
require_once 'includes/auth.php';
require_once 'koneksi.php';
$id_user = $_SESSION['id_user'];
$id_target = (int)($_GET['id'] ?? 0);
if ($id_target > 0) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM target_tabungan WHERE id_target = ? AND id_user = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id_target, $id_user);
    mysqli_stmt_execute($stmt);
}
header("Location: target_tabungan.php?status=hapus_success");
exit;
?>
