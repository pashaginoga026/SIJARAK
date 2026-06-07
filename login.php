<?php
require_once 'config.php';
if (isLoggedIn()) { redirect(isAdmin() ? BASE_URL . '/admin/' : BASE_URL . '/dashboard.php'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            flashMessage('success', 'Selamat datang, ' . $user['nama'] . '!');
            redirect($user['role'] === 'admin' ? BASE_URL . '/admin/' : BASE_URL . '/dashboard.php');
        } else {
            $error = 'Email atau password salah. Silakan coba lagi.';
        }
    }
}

$page_title = 'Masuk';
?>
<?php require_once 'includes/header.php'; ?>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <h1>SI<span>JARAK</span></h1>
      <p>Sistem Informasi Jalan Rusak</p>
    </div>
    <h2>Masuk ke Akun</h2>
    <p class="subtitle">Gunakan email dan password yang terdaftar</p>

    <?php if ($error): ?>
      <div class="flash flash-error"><?= sanitize($error) ?></div>
    <?php endif; ?>
    <?php $flash = getFlash(); if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Alamat Email</label>
        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required autofocus>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn btn-green" style="width:100%;justify-content:center;padding:12px">Masuk</button>
    </form>

    <div style="text-align:center;margin-top:20px;font-size:14px;color:var(--text-secondary)">
      Belum punya akun? <a href="<?= BASE_URL ?>/register.php" style="font-weight:600">Daftar di sini</a>
    </div>

    <div style="margin-top:20px;padding:14px;background:var(--bg);border-radius:var(--radius);font-size:12px;color:var(--text-muted)">
      <strong>Demo login:</strong><br>
      Admin: admin@sijarak.com / password<br>
      Member: ahmad@email.com / password
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
