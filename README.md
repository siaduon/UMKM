# Sistem Website Promosi dan Pemesanan Produk UMKM Makanan

Project berada di folder `umkm-website`.

## Cara Menjalankan (XAMPP)
1. Salin folder `umkm-website` ke `htdocs`.
2. Buat database `umkm_website` lalu import `umkm-website/database.sql`.
3. Jalankan Apache & MySQL.
4. Buka `http://localhost/umkm-website`.
5. Login admin: `admin / admin123`.

## Catatan Arsitektur Pemesanan WhatsApp
- Nomor tujuan WA pemesanan diambil dari `products.sales_phone`.
- Jika `sales_phone` produk kosong, sistem memakai nomor default admin dari `settings.whatsapp_admin`.
- Nomor WhatsApp pembeli hanya disimpan sebagai data transaksi (`sales.nomor_whatsapp`), **bukan** sebagai nomor tujuan WA.
