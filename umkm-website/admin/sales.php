<?php
$pageTitle = 'Data Penjualan';
require_once __DIR__ . '/../includes/admin_header.php';
$rows = mysqli_query($conn, 'SELECT s.*, p.nama_produk FROM sales s LEFT JOIN products p ON s.product_id=p.id ORDER BY s.id DESC');
?>
<h2 class="mb-4">Data Penjualan</h2>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>No</th><th>Produk</th><th>Nama Pembeli</th><th>No WhatsApp</th><th>Tanggal</th></tr></thead>
            <tbody>
            <?php $no=1; while($r=mysqli_fetch_assoc($rows)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($r['nama_produk'] ?? '-') ?></td>
                <td><?= esc($r['nama_pembeli']) ?></td>
                <td><?= esc($r['nomor_whatsapp']) ?></td>
                <td><?= esc($r['tanggal']) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
