<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$product_id = (int)($_POST['product_id'] ?? 0);
$nama_pembeli = mysqli_real_escape_string($conn, trim($_POST['nama_pembeli'] ?? ''));
$nomor_whatsapp = mysqli_real_escape_string($conn, trim($_POST['nomor_whatsapp'] ?? ''));

if ($product_id <= 0 || $nama_pembeli === '' || $nomor_whatsapp === '') {
    header('Location: index.php?error=Data pemesanan tidak lengkap');
    exit;
}

$productRes = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id LIMIT 1");
$product = $productRes ? mysqli_fetch_assoc($productRes) : null;
if (!$product) {
    header('Location: index.php?error=Produk tidak ditemukan');
    exit;
}

mysqli_query(
    $conn,
    "INSERT INTO sales (product_id, nama_pembeli, nomor_whatsapp, tanggal) VALUES ($product_id, '$nama_pembeli', '$nomor_whatsapp', NOW())"
);

$settings = get_setting($conn);
$targetPhone = trim((string)($product['sales_phone'] ?? ''));
if ($targetPhone === '') {
    $targetPhone = trim((string)($settings['whatsapp_admin'] ?? ''));
}
$targetPhone = preg_replace('/[^0-9]/', '', $targetPhone);

if ($targetPhone === '') {
    header('Location: index.php?error=Nomor WhatsApp penjualan belum dikonfigurasi admin');
    exit;
}

if (strpos($targetPhone, '0') === 0) {
    $targetPhone = '62' . substr($targetPhone, 1);
}

$message = "Halo, saya ingin memesan produk:\n"
    . "Nama Produk: {$product['nama_produk']}\n"
    . "Harga: Rp " . number_format((float)$product['harga'], 0, ',', '.') . "\n"
    . "Nama Pembeli: $nama_pembeli\n"
    . "No WhatsApp Pembeli: $nomor_whatsapp";

$url = 'https://wa.me/' . $targetPhone . '?text=' . urlencode($message);
header('Location: ' . $url);
exit;
?>
