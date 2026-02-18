<?php
require_once __DIR__ . '/config/database.php';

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

$wa_target = preg_replace('/[^0-9]/', '', $nomor_whatsapp);
if (strpos($wa_target, '0') === 0) {
    $wa_target = '62' . substr($wa_target, 1);
}

$message = "Halo, saya ingin memesan produk:\nNama Produk: {$product['nama_produk']}\nHarga: Rp " . number_format((float)$product['harga'], 0, ',', '.');
$url = 'https://wa.me/' . $wa_target . '?text=' . urlencode($message);

header('Location: ' . $url);
exit;
?>
