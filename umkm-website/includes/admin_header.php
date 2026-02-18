<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
admin_required();
$setting = get_setting($conn);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? esc($pageTitle) : 'Admin UMKM' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root {
            --primary-color: <?= esc($setting['primary_color']) ?>;
            --secondary-color: <?= esc($setting['secondary_color']) ?>;
            --tertiary-color: <?= esc($setting['tertiary_color']) ?>;
        }
    </style>
</head>
<body class="admin-body">
<div class="container-fluid">
    <div class="row min-vh-100">
        <aside class="col-lg-2 col-md-3 p-0 admin-sidebar text-white" style="background: var(--secondary-color)">
            <div class="p-3 border-bottom border-light-subtle">
                <h5 class="mb-0">Panel Admin</h5>
                <small><?= esc($_SESSION['admin_nama'] ?? 'Admin') ?></small>
            </div>
            <div class="nav flex-column p-2 gap-1">
                <a class="nav-link text-white" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a class="nav-link text-white" href="products.php"><i class="bi bi-basket me-2"></i>Produk</a>
                <a class="nav-link text-white" href="categories.php"><i class="bi bi-tags me-2"></i>Kategori</a>
                <a class="nav-link text-white" href="sales.php"><i class="bi bi-receipt me-2"></i>Data Penjualan</a>
                <a class="nav-link text-white" href="admins.php"><i class="bi bi-people me-2"></i>Admin</a>
                <a class="nav-link text-white" href="settings.php"><i class="bi bi-palette me-2"></i>Pengaturan Tema</a>
                <a class="nav-link text-white" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
            </div>
        </aside>
        <main class="col-lg-10 col-md-9 p-4 bg-light">
