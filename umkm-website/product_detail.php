<?php
$pageTitle = 'Detail Produk';
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$productQuery = mysqli_query($conn, "SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.kategori_id = c.id WHERE p.id = $id LIMIT 1");
$product = $productQuery ? mysqli_fetch_assoc($productQuery) : null;
?>

<section class="container py-5">
    <?php if (isset($_GET['error'])): ?><div class="alert alert-danger"><?= esc($_GET['error']) ?></div><?php endif; ?>
    <?php if (!$product): ?>
        <div class="alert alert-danger">Produk tidak ditemukan.</div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-6">
                <img src="<?= esc($product['foto'] ?: 'assets/images/default-banner.svg') ?>" class="img-fluid rounded shadow" alt="<?= esc($product['nama_produk']) ?>">
            </div>
            <div class="col-lg-6">
                <span class="badge text-bg-secondary mb-2"><?= esc($product['nama_kategori'] ?? 'Tanpa Kategori') ?></span>
                <h1 class="fw-bold"><?= esc($product['nama_produk']) ?></h1>
                <h3 class="text-danger">Rp <?= number_format((float)$product['harga'], 0, ',', '.') ?></h3>
                <p class="text-muted"><?= nl2br(esc($product['deskripsi'])) ?></p>
                <button class="btn btn-danger btn-lg order-btn" data-product-id="<?= (int)$product['id'] ?>" data-bs-toggle="modal" data-bs-target="#orderModal"><i class="bi bi-whatsapp"></i> Pesan via WhatsApp</button>
            </div>
        </div>
    <?php endif; ?>
</section>

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="order_process.php">
            <div class="modal-header">
                <h5 class="modal-title">Data Pembeli</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="product_id" id="modalProductId">
                <div class="mb-3"><label class="form-label">Nama Pembeli</label><input type="text" class="form-control" name="nama_pembeli" required></div>
                <div class="mb-3"><label class="form-label">Nomor WhatsApp</label><input type="text" class="form-control" name="nomor_whatsapp" required></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-danger">Lanjut ke WhatsApp</button></div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
