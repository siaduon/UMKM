<?php
$pageTitle = 'Beranda - UMKM Makanan';
require_once __DIR__ . '/includes/header.php';

$categories = mysqli_query($conn, 'SELECT * FROM categories ORDER BY nama_kategori ASC');
$topProducts = mysqli_query($conn, 'SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.kategori_id = c.id WHERE p.is_top = 1 ORDER BY p.created_at DESC LIMIT 8');
$discountProducts = mysqli_query($conn, 'SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.kategori_id = c.id WHERE p.is_discount = 1 ORDER BY p.created_at DESC LIMIT 8');
$allProducts = mysqli_query($conn, 'SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.kategori_id = c.id ORDER BY p.created_at DESC');
?>

<header class="hero-section text-white py-5" style="background-image:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.55)),url('<?= esc($setting['banner']) ?>');">
    <div class="container py-4">
        <h1 class="display-5 fw-bold">Sistem Website Promosi dan Pemesanan Produk UMKM Makanan</h1>
        <p class="lead">Nikmati produk makanan terbaik UMKM dengan proses pemesanan cepat melalui WhatsApp.</p>
        <a href="#produk" class="btn btn-lg btn-danger">Lihat Produk</a>
    </div>
</header>

<section class="container pt-4">
    <?php if (isset($_GET['error'])): ?><div class="alert alert-danger"><?= esc($_GET['error']) ?></div><?php endif; ?>
</section>

<section class="container py-5">
    <h2 class="section-title mb-3">Kategori Produk</h2>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($categories && mysqli_num_rows($categories) > 0): ?>
            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                <span class="badge text-bg-light border p-2"><?= esc($cat['nama_kategori']) ?></span>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-warning w-100">Belum ada kategori tersedia.</div>
        <?php endif; ?>
    </div>
</section>

<section id="top" class="container pb-5">
    <h2 class="section-title mb-4">Top Produk</h2>
    <div class="row g-4">
        <?php if ($topProducts && mysqli_num_rows($topProducts) > 0): while ($product = mysqli_fetch_assoc($topProducts)): ?>
            <?php include __DIR__ . '/partials/product_card.php'; ?>
        <?php endwhile; else: ?>
            <div class="col-12"><div class="alert alert-info">Belum ada top produk.</div></div>
        <?php endif; ?>
    </div>
</section>

<section id="diskon" class="container pb-5">
    <h2 class="section-title mb-4">Produk Diskon</h2>
    <div class="row g-4">
        <?php if ($discountProducts && mysqli_num_rows($discountProducts) > 0): while ($product = mysqli_fetch_assoc($discountProducts)): ?>
            <?php include __DIR__ . '/partials/product_card.php'; ?>
        <?php endwhile; else: ?>
            <div class="col-12"><div class="alert alert-info">Belum ada produk diskon.</div></div>
        <?php endif; ?>
    </div>
</section>

<section id="produk" class="container pb-5">
    <h2 class="section-title mb-4">Semua Produk</h2>
    <div class="row g-4">
        <?php if ($allProducts && mysqli_num_rows($allProducts) > 0): while ($product = mysqli_fetch_assoc($allProducts)): ?>
            <?php include __DIR__ . '/partials/product_card.php'; ?>
        <?php endwhile; else: ?>
            <div class="col-12"><div class="alert alert-warning">Belum ada produk, silakan tambahkan dari panel admin.</div></div>
        <?php endif; ?>
    </div>
</section>

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="order_process.php">
            <div class="modal-header">
                <h5 class="modal-title">Data Pembeli</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="product_id" id="modalProductId">
                <div class="mb-3">
                    <label class="form-label">Nama Pembeli</label>
                    <input type="text" class="form-control" name="nama_pembeli" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text" class="form-control" name="nomor_whatsapp" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Lanjut ke WhatsApp</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
