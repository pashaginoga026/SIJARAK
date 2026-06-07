<?php
require_once '../config.php';
if (!isAdmin()) { redirect(BASE_URL.'/login.php'); }

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
if (!$u) { flashMessage('error','Pengguna tidak ditemukan.'); redirect(BASE_URL.'/admin/users.php'); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $no_hp  = trim($_POST['no_hp'] ?? '');
    $role   = trim($_POST['role'] ?? 'member');
    $password = $_POST['password'] ?? '';
    $pass_confirm = $_POST['password_confirm'] ?? '';

    if (empty($nama))  $errors[] = 'Nama wajib diisi.';
    if (empty($email)) $errors[] = 'Email wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if ($password && strlen($password) < 6) $errors[] = 'Password baru minimal 6 karakter.';
    if ($password && $password !== $pass_confirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (empty($errors)) {
        // Cek email duplikat (selain diri sendiri)
        $cek = $conn->prepare("SELECT id FROM users WHERE email=? AND id!=?");
        $cek->bind_param('si', $email, $id);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) $errors[] = 'Email sudah digunakan pengguna lain.';
    }

    if (empty($errors)) {
        if ($password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET nama=?,email=?,password=?,no_hp=?,role=? WHERE id=?");
            $stmt->bind_param('sssssi', $nama,$email,$hash,$no_hp,$role,$id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET nama=?,email=?,no_hp=?,role=? WHERE id=?");
            $stmt->bind_param('ssssi', $nama,$email,$no_hp,$role,$id);
        }
        $stmt->execute();

        // Update session jika edit diri sendiri
        if ($id == $_SESSION['user_id']) {
            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;
        }

        flashMessage('success','Data pengguna berhasil diperbarui.');
        redirect(BASE_URL.'/admin/users.php');
    }
} else {
    $nama = $u['nama']; $email = $u['email']; $no_hp = $u['no_hp']; $role = $u['role'];
}

$page_title = 'Edit Pengguna';
?>
<?php require_once '../includes/header.php'; ?>

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1>✏️ Edit Pengguna</h1>
    <p class="page-sub"><?= sanitize($u['nama']) ?> — <?= sanitize($u['email']) ?></p>

    <?php if (!empty($errors)): ?>
      <div class="flash flash-error"><ul style="margin:0 0 0 16px"><?php foreach($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="card" style="max-width:560px">
      <div class="card-body">
        <form method="POST">
          <div class="form-group"><label>Nama Lengkap <span>*</span></label>
            <input type="text" name="nama" class="form-control" value="<?= sanitize($nama) ?>" required>
          </div>
          <div class="form-group"><label>Email <span>*</span></label>
            <input type="email" name="email" class="form-control" value="<?= sanitize($email) ?>" required>
          </div>
          <div class="form-group"><label>Nomor HP</label>
            <input type="tel" name="no_hp" class="form-control" value="<?= sanitize($no_hp) ?>">
          </div>
          <div class="form-group"><label>Role</label>
            <select name="role" class="form-control" <?= $id==$_SESSION['user_id']?'disabled':'' ?>>
              <option value="member" <?= $role==='member'?'selected':'' ?>>Member</option>
              <option value="admin"  <?= $role==='admin'?'selected':'' ?>>Admin</option>
            </select>
            <?php if ($id==$_SESSION['user_id']): ?>
              <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">
              <p class="form-hint">Tidak bisa mengubah role diri sendiri.</p>
            <?php endif; ?>
          </div>
          <div style="background:var(--bg);border-radius:var(--radius);padding:14px 18px;margin-bottom:18px">
            <p style="font-size:13px;color:var(--text-secondary);margin-bottom:10px">Kosongkan field password jika tidak ingin mengubahnya.</p>
            <div class="form-row">
              <div class="form-group" style="margin:0"><label>Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter">
              </div>
              <div class="form-group" style="margin:0"><label>Konfirmasi Password</label>
                <input type="password" name="password_confirm" class="form-control">
              </div>
            </div>
          </div>
          <div style="display:flex;gap:12px;justify-content:flex-end">
            <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-outline-dark">Batal</a>
            <button type="submit" class="btn btn-green">💾 Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<?php require_once '../includes/footer.php'; ?>
