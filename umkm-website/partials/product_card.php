<div class="col-xl-3 col-lg-4 col-sm-6">
    <div class="card h-100 shadow-sm border-0 product-card">
        <img src="<?= esc($product['foto'] ?: 'assets/images/default-banner.svg') ?>" class="card-img-top product-image" alt="<?= esc($product['nama_produk']) ?>">
        <div class="card-body d-flex flex-column">
            <div class="mb-2 d-flex gap-2 flex-wrap">
                <?php if ((int)$product['is_top'] === 1): ?><span class="badge text-bg-warning">Top Product</span><?php endif; ?>
                <?php if ((int)$product['is_discount'] === 1): ?><span class="badge text-bg-danger">Diskon</span><?php endif; ?>
            </div>
            <h5 class="card-title"><?= esc($product['nama_produk']) ?></h5>
            <p class="mb-1 text-muted small"><?= esc($product['nama_kategori'] ?? 'Tanpa Kategori') ?></p>
            <p class="fw-bold fs-5 mb-3">Rp <?= number_format((float)$product['harga'], 0, ',', '.') ?></p>
            <div class="mt-auto d-grid gap-2">
                <a href="product_detail.php?id=<?= (int)$product['id'] ?>" class="btn btn-outline-dark btn-sm">Lihat Detail</a>
                <button class="btn btn-danger btn-sm order-btn" data-product-id="<?= (int)$product['id'] ?>" data-bs-toggle="modal" data-bs-target="#orderModal">Pesan Sekarang</button>
            </div>
        </div>
    </div>
</div>
