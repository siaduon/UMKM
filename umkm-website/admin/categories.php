<?php
$pageTitle = 'Kelola Kategori';
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_POST['add'])) {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_kategori'] ?? ''));
    if ($nama !== '') {
        mysqli_query($conn, "INSERT INTO categories (nama_kategori) VALUES ('$nama')");
        header('Location: categories.php?success=Kategori berhasil ditambahkan');
        exit;
    }
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_kategori'] ?? ''));
    mysqli_query($conn, "UPDATE categories SET nama_kategori='$nama' WHERE id=$id");
    header('Location: categories.php?success=Kategori berhasil diperbarui');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
    header('Location: categories.php?success=Kategori berhasil dihapus');
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editRes = mysqli_query($conn, "SELECT * FROM categories WHERE id=$id");
    $editData = $editRes ? mysqli_fetch_assoc($editRes) : null;
}

$rows = mysqli_query($conn, 'SELECT * FROM categories ORDER BY id DESC');
?>
<h2 class="mb-4">Kelola Kategori</h2>
<?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?= esc($_GET['success']) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
    <form method="POST" class="row g-2 align-items-end">
        <input type="hidden" name="id" value="<?= (int)($editData['id'] ?? 0) ?>">
        <div class="col-md-8"><label class="form-label">Nama Kategori</label><input type="text" class="form-control" name="nama_kategori" value="<?= esc($editData['nama_kategori'] ?? '') ?>" required></div>
        <div class="col-md-4 d-grid"><button class="btn btn-danger" name="<?= $editData ? 'update' : 'add' ?>"><?= $editData ? 'Update Kategori' : 'Tambah Kategori' ?></button></div>
    </form>
</div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>ID</th><th>Nama</th><th>Aksi</th></tr></thead><tbody>
<?php while ($r = mysqli_fetch_assoc($rows)): ?>
<tr><td><?= (int)$r['id'] ?></td><td><?= esc($r['nama_kategori']) ?></td><td>
<a class="btn btn-sm btn-warning" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
<a class="btn btn-sm btn-danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
</td></tr>
<?php endwhile; ?>
</tbody></table></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
