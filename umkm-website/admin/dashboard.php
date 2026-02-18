<?php
$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../includes/admin_header.php';

$totalProduk = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) total FROM products'))['total'] ?? 0;
$totalKategori = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) total FROM categories'))['total'] ?? 0;
$totalPenjualan = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) total FROM sales'))['total'] ?? 0;
$totalAdmin = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) total FROM admins'))['total'] ?? 0;
?>
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><h6>Total Produk</h6><h3><?= (int)$totalProduk ?></h3></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><h6>Total Kategori</h6><h3><?= (int)$totalKategori ?></h3></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><h6>Data Penjualan</h6><h3><?= (int)$totalPenjualan ?></h3></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><h6>Total Admin</h6><h3><?= (int)$totalAdmin ?></h3></div></div></div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
