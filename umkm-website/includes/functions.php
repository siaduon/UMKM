<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function get_setting($conn)
{
    $default = [
        'primary_color' => '#dc3545',
        'secondary_color' => '#212529',
        'tertiary_color' => '#f8f9fa',
        'logo' => 'assets/images/default-logo.svg',
        'banner' => 'assets/images/default-banner.svg',
        'whatsapp_admin' => ''
    ];

    $query = mysqli_query($conn, 'SELECT * FROM settings ORDER BY id ASC LIMIT 1');
    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        return array_merge($default, $row);
    }
    return $default;
}

function admin_required()
{
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ../auth/login.php?error=Silakan login terlebih dahulu');
        exit;
    }
}

function upload_image($fieldName, $folder = 'assets/images')
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $name = $_FILES[$fieldName]['name'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        return false;
    }

    if (!is_dir(__DIR__ . '/../' . $folder)) {
        mkdir(__DIR__ . '/../' . $folder, 0777, true);
    }

    $filename = uniqid('img_', true) . '.' . $ext;
    $targetRel = $folder . '/' . $filename;
    $targetAbs = __DIR__ . '/../' . $targetRel;

    if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetAbs)) {
        return $targetRel;
    }

    return false;
}
?>
