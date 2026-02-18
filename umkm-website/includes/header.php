<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
$setting = get_setting($conn);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? esc($pageTitle) : 'UMKM Makanan' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --primary-color: <?= esc($setting['primary_color']) ?>;
            --secondary-color: <?= esc($setting['secondary_color']) ?>;
            --tertiary-color: <?= esc($setting['tertiary_color']) ?>;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top navbar-dark shadow-sm" style="background: var(--secondary-color)">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
            <img src="<?= esc($setting['logo']) ?>" class="logo me-2" alt="Logo">
            UMKM Makanan
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php#produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#top">Top Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#diskon">Diskon</a></li>
                <li class="nav-item"><a class="nav-link" href="auth/login.php">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>
