<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_catatcuan";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function hitung_status_target($nominal_terkumpul, $target_nominal) {
    $nominal_terkumpul = (float)$nominal_terkumpul;
    $target_nominal = (float)$target_nominal;

    if ($target_nominal <= 0) {
        return "Belum Tercapai";
    }

    if ($nominal_terkumpul >= $target_nominal) {
        return "Tercapai";
    } elseif ($nominal_terkumpul >= 0.75 * $target_nominal) {
        return "Hampir Tercapai";
    }

    return "Belum Tercapai";
}

function progress_target($nominal_terkumpul, $target_nominal) {
    $target_nominal = (float)$target_nominal;
    if ($target_nominal <= 0) {
        return 0;
    }
    $progress = ((float)$nominal_terkumpul / $target_nominal) * 100;
    return min(100, max(0, $progress));
}
?>
