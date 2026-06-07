<?php
require_once '../config.php';
if (!isAdmin()) { redirect(BASE_URL.'/login.php'); }

$errors = [];
$data = ['nama'=>'','email'=>'','no_hp'=>'','role'=>'member'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama']  = trim($_POST['nama'] ?? '');
    $data['email'] = trim($_POST['email'] ?? '');
    $data['no_hp'] = trim($_POST['no_hp'] ?? '');
    $data['role']  = trim($_POST['role'] ?? 'member');
    $password      = $_POST['password'] ?? '';
    $pass_confirm  = $_POST['password_confirm'] ?? '';

    if (empty($data['nama']))   $errors[] = 'Nama wajib diisi.';
    if (empty($data['email']))  $errors[] = 'Email wajib diisi.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (empty($password))       $errors[] = 'Password wajib diisi.';
    if (strlen($password) < 6)  $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $pass_confirm) $errors[] = 'Konfirmasi password tidak cocok.';
    if (!in_array($data['role'],['admin','member'])) $errors[] = 'Role tidak valid.';

    if (empty($errors)) {
        $cek = $conn->prepare("SELECT id FROM users WHERE email=?");
        $cek->bind_param('s', $data['email']);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) $errors[] = 'Email sudah terdaftar.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (nama,email,password,no_hp,role) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssss', $data['nama'],$data['email'],$hash,$data['no_hp'],$data['role']);
        $stmt->execute();
        flashMessage('success','Pengguna berhasil ditambahkan.');
        redirect(BASE_URL.'/admin/users.php');
    }
}

$page_title = 'Tambah Pengguna';
?>
<?php require_once '../includes/header.php'; ?>

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1>➕ Tambah Pengguna</h1>
    <p class="page-sub">Buat akun pengguna baru</p>

    <?php if (!empty($errors)): ?>
      <div class="flash flash-error"><ul style="margin:0 0 0 16px"><?php foreach($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="card" style="max-width:560px">
      <div class="card-body">
        <form method="POST">
          <div class="form-group"><label>Nama Lengkap <span>*</span></label>
            <input type="text" name="nama" class="form-control" value="<?= sanitize($data['nama']) ?>" required>
          </div>
          <div class="form-group"><label>Email <span>*</span></label>
            <input type="email" name="email" class="form-control" value="<?= sanitize($data['email']) ?>" required>
          </div>
          <div class="form-group"><label>Nomor HP</label>
            <input type="tel" name="no_hp" class="form-control" value="<?= sanitize($data['no_hp']) ?>">
          </div>
          <div class="form-group"><label>Role <span>*</span></label>
            <select name="role" class="form-control">
              <option value="member" <?= $data['role']==='member'?'selected':'' ?>>Member</option>
              <option value="admin" <?= $data['role']==='admin'?'selected':'' ?>>Admin</option>
            </select>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Password <span>*</span></label>
              <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
            </div>
            <div class="form-group"><label>Konfirmasi Password <span>*</span></label>
              <input type="password" name="password_confirm" class="form-control" required>
            </div>
          </div>
          <div style="display:flex;gap:12px;justify-content:flex-end">
            <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-outline-dark">Batal</a>
            <button type="submit" class="btn btn-green">➕ Tambah Pengguna</button>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<?php require_once '../includes/footer.php'; ?>
