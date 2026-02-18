<?php
$waFooter = preg_replace('/[^0-9]/', '', (string)($setting['whatsapp_admin'] ?? ''));
$waFooterLink = $waFooter !== '' ? ('https://wa.me/' . $waFooter) : 'https://wa.me';
?>
<footer class="py-4 text-white mt-5" style="background: var(--secondary-color)">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <p class="mb-0">&copy; <?= date('Y') ?> Sistem Website Promosi dan Pemesanan Produk UMKM Makanan</p>
        <a href="<?= esc($waFooterLink) ?>" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-whatsapp"></i> Hubungi Kami</a>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
