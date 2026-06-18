<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../koneksi.php';
$page_title = $page_title ?? 'CatatCuan';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="assets/img/favicon-catatcuan.png">
    <title><?= e($page_title); ?> - CatatCuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="loading-screen">
    <div class="loader-card text-center">
        <div class="coin-loader mb-3">
        <img src="assets/img/favicon-catatcuan.png" alt="Logo CatatCuan" class="loader-logo">
        </div>
        <h3 class="fw-bold mb-1">CatatCuan</h3>
        <p class="mb-0">Kelola Keuanganmu dengan Lebih Mudah</p>
        <div class="spinner-border text-light mt-3" role="status" aria-hidden="true"></div>
    </div>
</div>
<div class="page-content fade-page">
