<?php
require_once 'includes/auth.php';
require_once 'koneksi.php';
$id_user = $_SESSION['id_user'];
$id_transaksi = (int)($_GET['id'] ?? 0);

if ($id_transaksi > 0) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id_transaksi = ? AND id_user = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_user);
    mysqli_stmt_execute($stmt);
}
header("Location: transaksi.php?status=hapus_success");
exit;
?>
