<?php
require_once 'includes/auth.php';
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_konfirmasi = $_POST['password_konfirmasi'] ?? '';
    
    if (empty($password_konfirmasi)) {
        $_SESSION['delete_error'] = 'Password konfirmasi wajib diisi.';
        header("Location: profil.php");
        exit;
    }
    
    $id_user = $_SESSION['id_user'];
    
    // Ambil password user dari database
    $stmt = mysqli_prepare($koneksi, "SELECT password FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    if ($user && password_verify($password_konfirmasi, $user['password'])) {
        // Hapus akun user. Sesuai relasi database (ON DELETE CASCADE),
        // data transaksi, target_tabungan, dan pesan akan terhapus otomatis.
        $stmt_delete = mysqli_prepare($koneksi, "DELETE FROM users WHERE id_user = ?");
        mysqli_stmt_bind_param($stmt_delete, "i", $id_user);
        
        if (mysqli_stmt_execute($stmt_delete)) {
            // Bersihkan session
            $_SESSION = [];
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            session_destroy();
            
            header("Location: index.php?account_deleted=success");
            exit;
        } else {
            $_SESSION['delete_error'] = 'Terjadi kesalahan sistem saat menghapus akun.';
            header("Location: profil.php");
            exit;
        }
    } else {
        $_SESSION['delete_error'] = 'Password yang Anda masukkan salah.';
        header("Location: profil.php");
        exit;
    }
} else {
    header("Location: profil.php");
    exit;
}
