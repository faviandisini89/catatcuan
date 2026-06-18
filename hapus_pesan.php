<?php
require_once 'includes/auth.php';
require_once 'koneksi.php';

$id_pesan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_pesan) {
    header("Location: kontak.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Hapus data pesan. Pastikan filter menggunakan id_pesan DAN id_user
$stmt = mysqli_prepare($koneksi, "DELETE FROM pesan WHERE id_pesan = ? AND id_user = ?");
mysqli_stmt_bind_param($stmt, "ii", $id_pesan, $id_user);

if (mysqli_stmt_execute($stmt)) {
    header("Location: kontak.php?pesan=deleted");
    exit;
} else {
    header("Location: kontak.php");
    exit;
}
