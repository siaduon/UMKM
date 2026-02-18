<?php
$pageTitle = 'Kelola Admin';
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_POST['add'])) {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama'] ?? ''));
    $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));
    mysqli_query($conn, "INSERT INTO admins (nama,username,password) VALUES ('$nama','$username','$password')");
    header('Location: admins.php?success=Admin berhasil ditambahkan');
    exit;
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ((int)($_SESSION['admin_id'] ?? 0) !== $id) {
        mysqli_query($conn, "DELETE FROM admins WHERE id=$id");
    }
    header('Location: admins.php?success=Admin berhasil dihapus');
    exit;
}
$rows = mysqli_query($conn, 'SELECT * FROM admins ORDER BY id DESC');
?>
<h2 class="mb-4">Kelola Admin</h2>
<?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?= esc($_GET['success']) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
<form method="POST" class="row g-2">
<div class="col-md-4"><input class="form-control" name="nama" placeholder="Nama admin" required></div>
<div class="col-md-3"><input class="form-control" name="username" placeholder="Username" required></div>
<div class="col-md-3"><input class="form-control" name="password" placeholder="Password" required></div>
<div class="col-md-2 d-grid"><button class="btn btn-danger" name="add">Tambah</button></div>
</form></div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>ID</th><th>Nama</th><th>Username</th><th>Aksi</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($rows)): ?><tr><td><?= (int)$r['id'] ?></td><td><?= esc($r['nama']) ?></td><td><?= esc($r['username']) ?></td><td><?php if((int)$r['id']!==(int)$_SESSION['admin_id']): ?><a href="?delete=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus admin ini?')">Hapus</a><?php else: ?><span class="badge text-bg-secondary">Akun Anda</span><?php endif; ?></td></tr><?php endwhile; ?>
</tbody></table></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
