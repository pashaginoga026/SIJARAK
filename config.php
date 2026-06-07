<?php
// ============================================
// SIJARAK - Konfigurasi Database
// Sesuaikan dengan hosting Anda
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Ganti sesuai user database Anda
define('DB_PASS', '');            // Ganti sesuai password database Anda
define('DB_NAME', 'sijarak');

define('BASE_URL', 'http://localhost/sijarak'); // Ganti sesuai domain Anda
define('SITE_NAME', 'SIJARAK');
define('UPLOAD_DIR', __DIR__ . '/uploads/laporan/');
define('UPLOAD_URL', BASE_URL . '/uploads/laporan/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 MB

// Koneksi database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;color:#dc2626;background:#fef2f2;margin:20px;border-radius:8px;border:1px solid #fecaca">
        <h2>Koneksi Database Gagal</h2>
        <p>' . htmlspecialchars($conn->connect_error) . '</p>
        <p>Pastikan konfigurasi database di <code>config.php</code> sudah benar.</p>
    </div>');
}

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isMember() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'member';
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function flashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function badgeStatus($status_id, $nama_status) {
    $classes = [1 => 'badge-menunggu', 2 => 'badge-proses', 3 => 'badge-selesai'];
    $class = $classes[$status_id] ?? 'badge-menunggu';
    return '<span class="badge ' . $class . '">' . htmlspecialchars($nama_status) . '</span>';
}

function badgeKerusakan($tk) {
    $classes = ['Ringan' => 'badge-ringan', 'Sedang' => 'badge-sedang', 'Parah' => 'badge-parah'];
    $class = $classes[$tk] ?? 'badge-sedang';
    return '<span class="badge ' . $class . '">' . htmlspecialchars($tk) . '</span>';
}

function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'Baru saja';
    if ($time < 3600) return floor($time/60) . ' menit lalu';
    if ($time < 86400) return floor($time/3600) . ' jam lalu';
    if ($time < 604800) return floor($time/86400) . ' hari lalu';
    return date('d M Y', strtotime($datetime));
}
