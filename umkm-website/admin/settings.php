<?php
$pageTitle = 'Pengaturan Tema';
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_POST['save'])) {
    $primary = mysqli_real_escape_string($conn, $_POST['primary_color'] ?? '#dc3545');
    $secondary = mysqli_real_escape_string($conn, $_POST['secondary_color'] ?? '#212529');
    $tertiary = mysqli_real_escape_string($conn, $_POST['tertiary_color'] ?? '#f8f9fa');
    $whatsappAdmin = mysqli_real_escape_string($conn, trim($_POST['whatsapp_admin'] ?? ''));

    $logo = upload_image('logo');
    $banner = upload_image('banner');

    $exists = mysqli_query($conn, 'SELECT id FROM settings LIMIT 1');
    if ($exists && mysqli_num_rows($exists) > 0) {
        $row = mysqli_fetch_assoc($exists);
        $setLogo = ($logo && $logo !== false) ? ", logo='" . mysqli_real_escape_string($conn, $logo) . "'" : '';
        $setBanner = ($banner && $banner !== false) ? ", banner='" . mysqli_real_escape_string($conn, $banner) . "'" : '';
        mysqli_query($conn, "UPDATE settings SET primary_color='$primary', secondary_color='$secondary', tertiary_color='$tertiary', whatsapp_admin='$whatsappAdmin' $setLogo $setBanner WHERE id=" . (int)$row['id']);
    } else {
        $logoVal = ($logo && $logo !== false) ? mysqli_real_escape_string($conn, $logo) : 'assets/images/default-logo.svg';
        $bannerVal = ($banner && $banner !== false) ? mysqli_real_escape_string($conn, $banner) : 'assets/images/default-banner.svg';
        mysqli_query($conn, "INSERT INTO settings (primary_color,secondary_color,tertiary_color,whatsapp_admin,logo,banner) VALUES ('$primary','$secondary','$tertiary','$whatsappAdmin','$logoVal','$bannerVal')");
    }
    header('Location: settings.php?success=Pengaturan berhasil disimpan');
    exit;
}

$current = get_setting($conn);
?>
<h2 class="mb-4">Pengaturan Tema Website</h2>
<?php if (isset($_GET['success'])): ?><div class="alert alert-success"><?= esc($_GET['success']) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-4"><label class="form-label">Primary Color</label><input type="color" class="form-control form-control-color" name="primary_color" value="<?= esc($current['primary_color']) ?>"><input type="text" class="form-control mt-2" value="<?= esc($current['primary_color']) ?>" readonly></div>
        <div class="col-md-4"><label class="form-label">Secondary Color</label><input type="color" class="form-control form-control-color" name="secondary_color" value="<?= esc($current['secondary_color']) ?>"><input type="text" class="form-control mt-2" value="<?= esc($current['secondary_color']) ?>" readonly></div>
        <div class="col-md-4"><label class="form-label">Tertiary Color</label><input type="color" class="form-control form-control-color" name="tertiary_color" value="<?= esc($current['tertiary_color']) ?>"><input type="text" class="form-control mt-2" value="<?= esc($current['tertiary_color']) ?>" readonly></div>
        <div class="col-md-6"><label class="form-label">Nomor WhatsApp Default Penjualan</label><input type="text" class="form-control" name="whatsapp_admin" value="<?= esc($current['whatsapp_admin']) ?>" placeholder="Contoh: 6281234567890"><small class="text-muted">Dipakai jika produk tidak memiliki nomor sales khusus.</small></div>
        <div class="col-md-6"><label class="form-label">Logo UMKM</label><input type="file" class="form-control" name="logo"></div>
        <div class="col-md-6"><label class="form-label">Banner Promo</label><input type="file" class="form-control" name="banner"></div>
        <div class="col-md-12"><button class="btn btn-danger" name="save">Simpan Pengaturan</button></div>
    </form>
</div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
