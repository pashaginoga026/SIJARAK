<?php
require_once 'config.php';
if (!isLoggedIn()) { redirect(BASE_URL . '/login.php'); }

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM laporan WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$l = $stmt->get_result()->fetch_assoc();

if (!$l) { flashMessage('error', 'Laporan tidak ditemukan.'); redirect(BASE_URL . '/laporan.php'); }

// Only admin or own report with status "Menunggu" can delete
if (!isAdmin() && ($l['user_id'] != $_SESSION['user_id'] || $l['status_id'] != 1)) {
    flashMessage('error', 'Anda tidak berhak menghapus laporan ini.'); redirect(BASE_URL . '/laporan.php');
}

// Delete photos from filesystem
$fotos = $conn->prepare("SELECT nama_file FROM foto_laporan WHERE laporan_id=?");
$fotos->bind_param('i', $id);
$fotos->execute();
$fotos = $fotos->get_result();
while ($f = $fotos->fetch_assoc()) {
    $path = UPLOAD_DIR . $f['nama_file'];
    if (file_exists($path)) unlink($path);
}

// Delete from DB (cascade will remove foto_laporan)
$del = $conn->prepare("DELETE FROM laporan WHERE id=?");
$del->bind_param('i', $id);
$del->execute();

flashMessage('success', 'Laporan berhasil dihapus.');
redirect(isAdmin() ? BASE_URL . '/admin/laporan.php' : BASE_URL . '/laporan.php');
