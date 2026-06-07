<?php
require_once '../config.php';
if (!isAdmin()) { redirect(BASE_URL.'/login.php'); }

$id = intval($_GET['id'] ?? 0);
if ($id == $_SESSION['user_id']) { flashMessage('error','Tidak bisa menghapus akun sendiri.'); redirect(BASE_URL.'/admin/users.php'); }

$stmt = $conn->prepare("SELECT id,nama FROM users WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
if (!$u) { flashMessage('error','Pengguna tidak ditemukan.'); redirect(BASE_URL.'/admin/users.php'); }

// Hapus foto-foto laporan user dari filesystem
$fotos = $conn->query("SELECT f.nama_file FROM foto_laporan f JOIN laporan l ON f.laporan_id=l.id WHERE l.user_id=$id");
while ($f = $fotos->fetch_assoc()) {
    $path = UPLOAD_DIR . $f['nama_file'];
    if (file_exists($path)) unlink($path);
}

$del = $conn->prepare("DELETE FROM users WHERE id=?");
$del->bind_param('i', $id);
$del->execute();

flashMessage('success', 'Pengguna "' . $u['nama'] . '" dan semua datanya berhasil dihapus.');
redirect(BASE_URL.'/admin/users.php');
