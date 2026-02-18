<?php
$pageTitle = 'Kelola Produk';
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_POST['add'])) {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_produk'] ?? ''));
    $harga = (float)($_POST['harga'] ?? 0);
    $desc = mysqli_real_escape_string($conn, trim($_POST['deskripsi'] ?? ''));
    $kategori = (int)($_POST['kategori_id'] ?? 0);
    $salesPhone = mysqli_real_escape_string($conn, trim($_POST['sales_phone'] ?? ''));
    $is_top = isset($_POST['is_top']) ? 1 : 0;
    $is_discount = isset($_POST['is_discount']) ? 1 : 0;
    $foto = upload_image('foto');
    $foto = $foto && $foto !== false ? mysqli_real_escape_string($conn, $foto) : '';

    mysqli_query($conn, "INSERT INTO products (nama_produk,harga,deskripsi,foto,kategori_id,sales_phone,is_top,is_discount,created_at) VALUES ('$nama',$harga,'$desc','$foto',$kategori,'$salesPhone',$is_top,$is_discount,NOW())");
    header('Location: products.php?success=Produk berhasil ditambahkan');
    exit;
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_produk'] ?? ''));
    $harga = (float)($_POST['harga'] ?? 0);
    $desc = mysqli_real_escape_string($conn, trim($_POST['deskripsi'] ?? ''));
    $kategori = (int)($_POST['kategori_id'] ?? 0);
    $salesPhone = mysqli_real_escape_string($conn, trim($_POST['sales_phone'] ?? ''));
    $is_top = isset($_POST['is_top']) ? 1 : 0;
    $is_discount = isset($_POST['is_discount']) ? 1 : 0;

    $setFoto = '';
    $foto = upload_image('foto');
    if ($foto && $foto !== false) {
        $foto = mysqli_real_escape_string($conn, $foto);
        $setFoto = ", foto='$foto'";
    }

    mysqli_query($conn, "UPDATE products SET nama_produk='$nama', harga=$harga, deskripsi='$desc', kategori_id=$kategori, sales_phone='$salesPhone', is_top=$is_top, is_discount=$is_discount $setFoto WHERE id=$id");
    header('Location: products.php?success=Produk berhasil diperbarui');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header('Location: products.php?success=Produk berhasil dihapus');
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $editData = $res ? mysqli_fetch_assoc($res) : null;
}

$categories = mysqli_query($conn, 'SELECT * FROM categories ORDER BY nama_kategori ASC');
$rows = mysqli_query($conn, 'SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.kategori_id=c.id ORDER BY p.id DESC');
?>
<h2 class="mb-4">Kelola Produk</h2>
<?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?= esc($_GET['success']) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
<form method="POST" enctype="multipart/form-data" class="row g-3">
<input type="hidden" name="id" value="<?= (int)($editData['id'] ?? 0) ?>">
<div class="col-md-6"><label class="form-label">Nama Produk</label><input class="form-control" name="nama_produk" value="<?= esc($editData['nama_produk'] ?? '') ?>" required></div>
<div class="col-md-3"><label class="form-label">Harga</label><input type="number" class="form-control" name="harga" value="<?= esc($editData['harga'] ?? '') ?>" required></div>
<div class="col-md-3"><label class="form-label">Kategori</label><select class="form-select" name="kategori_id" required><option value="">Pilih</option><?php mysqli_data_seek($categories,0); while($c=mysqli_fetch_assoc($categories)): ?><option value="<?= (int)$c['id'] ?>" <?= isset($editData['kategori_id']) && (int)$editData['kategori_id']===(int)$c['id'] ? 'selected' : '' ?>><?= esc($c['nama_kategori']) ?></option><?php endwhile; ?></select></div>
<div class="col-md-6"><label class="form-label">No. WhatsApp Penjualan (opsional)</label><input type="text" class="form-control" name="sales_phone" placeholder="Contoh: 6281234567890" value="<?= esc($editData['sales_phone'] ?? '') ?>"><small class="text-muted">Jika kosong, sistem memakai nomor default dari Pengaturan Tema.</small></div>
<div class="col-md-6"><label class="form-label">Foto Produk</label><input type="file" class="form-control" name="foto" <?= $editData ? '' : 'required' ?>></div>
<div class="col-md-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="deskripsi" rows="3" required><?= esc($editData['deskripsi'] ?? '') ?></textarea></div>
<div class="col-md-2 form-check ms-2"><input class="form-check-input" type="checkbox" name="is_top" <?= !empty($editData['is_top']) ? 'checked' : '' ?>><label class="form-check-label">Top Produk</label></div>
<div class="col-md-2 form-check"><input class="form-check-input" type="checkbox" name="is_discount" <?= !empty($editData['is_discount']) ? 'checked' : '' ?>><label class="form-check-label">Produk Diskon</label></div>
<div class="col-md-12"><button class="btn btn-danger" name="<?= $editData ? 'update' : 'add' ?>"><?= $editData ? 'Update Produk' : 'Tambah Produk' ?></button></div>
</form>
</div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Foto</th><th>Nama</th><th>Harga</th><th>Kategori</th><th>No. Sales WA</th><th>Label</th><th>Aksi</th></tr></thead><tbody>
<?php while ($r = mysqli_fetch_assoc($rows)): ?><tr>
<td><img src="../<?= esc($r['foto'] ?: 'assets/images/default-banner.svg') ?>" style="width:70px;height:55px;object-fit:cover" class="rounded"></td>
<td><?= esc($r['nama_produk']) ?></td><td>Rp <?= number_format((float)$r['harga'],0,',','.') ?></td><td><?= esc($r['nama_kategori'] ?? '-') ?></td><td><?= esc($r['sales_phone'] ?: '-') ?></td>
<td><?php if($r['is_top']): ?><span class="badge text-bg-warning">Top</span><?php endif; ?> <?php if($r['is_discount']): ?><span class="badge text-bg-danger">Diskon</span><?php endif; ?></td>
<td><a class="btn btn-sm btn-warning" href="?edit=<?= (int)$r['id'] ?>">Edit</a> <a class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')" href="?delete=<?= (int)$r['id'] ?>">Hapus</a></td>
</tr><?php endwhile; ?></tbody></table></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
