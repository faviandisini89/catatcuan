<?php
require_once 'includes/auth.php';
require_once 'koneksi.php';
$id_user = $_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: transaksi.php");
    exit;
}

$id_transaksi = (int)($_POST['id_transaksi'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$jenis = $_POST['jenis'] ?? '';
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$jumlah = $_POST['jumlah'] ?? '';
$keterangan = trim($_POST['keterangan'] ?? '');

if ($id_transaksi <= 0 || $tanggal === '' || !in_array($jenis, ['Pemasukan','Pengeluaran']) || $id_kategori <= 0 || !is_numeric($jumlah) || $jumlah < 0) {
    header("Location: edit_transaksi.php?id=$id_transaksi&error=validasi");
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE transaksi SET id_kategori = ?, tanggal = ?, jenis = ?, jumlah = ?, keterangan = ? WHERE id_transaksi = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "issdsii", $id_kategori, $tanggal, $jenis, $jumlah, $keterangan, $id_transaksi, $id_user);
mysqli_stmt_execute($stmt);
header("Location: transaksi.php?status=update_success");
exit;
?>
