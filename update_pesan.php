<?php
require_once 'includes/auth.php';
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pesan = filter_input(INPUT_POST, 'id_pesan', FILTER_VALIDATE_INT);
    $subjek = trim($_POST['subjek'] ?? '');
    $isi_pesan = trim($_POST['isi_pesan'] ?? '');
    
    if (!$id_pesan) {
        header("Location: kontak.php");
        exit;
    }
    
    if ($subjek === '' || $isi_pesan === '') {
        $_SESSION['pesan_error'] = 'Subjek dan isi pesan tidak boleh kosong.';
        header("Location: edit_pesan.php?id=" . $id_pesan);
        exit;
    }
    
    $id_user = $_SESSION['id_user'];
    
    // Update data pesan. Pastikan filter menggunakan id_pesan DAN id_user
    $stmt = mysqli_prepare($koneksi, "UPDATE pesan SET subjek = ?, isi_pesan = ?, updated_at = NOW() WHERE id_pesan = ? AND id_user = ?");
    mysqli_stmt_bind_param($stmt, "ssii", $subjek, $isi_pesan, $id_pesan, $id_user);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: kontak.php?pesan=updated");
        exit;
    } else {
        $_SESSION['pesan_error'] = 'Terjadi kesalahan sistem saat memperbarui pesan.';
        header("Location: edit_pesan.php?id=" . $id_pesan);
        exit;
    }
} else {
    header("Location: kontak.php");
    exit;
}
