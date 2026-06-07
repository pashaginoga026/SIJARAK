# SIJARAK — Sistem Informasi Jalan Rusak
## Petunjuk Instalasi & Penggunaan

---

## Persyaratan Server
- PHP 7.4 atau lebih baru (disarankan PHP 8.x)
- MySQL 5.7 atau lebih baru / MariaDB 10.x
- Web server: Apache (dengan mod_rewrite) atau Nginx
- Ekstensi PHP: `mysqli`, `session`, `fileinfo`, `gd`

---

## Langkah Instalasi (Localhost / XAMPP / Laragon)

### 1. Salin file project
```
Ekstrak folder `sijarak/` ke:
- XAMPP : C:/xampp/htdocs/sijarak/
- Laragon: C:/laragon/www/sijarak/
```

### 2. Import database
1. Buka phpMyAdmin → `http://localhost/phpmyadmin`
2. Klik **New** → buat database bernama `sijarak`
3. Pilih database `sijarak` → tab **Import**
4. Upload file `sijarak.sql` → klik **Go**

### 3. Konfigurasi
Buka file `config.php` dan sesuaikan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Sesuaikan
define('DB_PASS', '');          // Sesuaikan
define('DB_NAME', 'sijarak');
define('BASE_URL', 'http://localhost/sijarak');
```

### 4. Buat folder uploads
Pastikan folder `uploads/laporan/` ada dan dapat ditulis:
```
sijarak/uploads/laporan/   ← harus writable (chmod 755)
```

### 5. Akses aplikasi
Buka browser → `http://localhost/sijarak`

---

## Akun Demo

| Role   | Email                  | Password  |
|--------|------------------------|-----------|
| Admin  | admin@sijarak.com      | password  |
| Member | ahmad@email.com        | password  |
| Member | siti@email.com         | password  |

> ⚠️ **Ganti password demo setelah deploy ke server production!**

---

## Struktur Folder

```
sijarak/
├── config.php              ← Konfigurasi DB & helper functions
├── index.php               ← Halaman beranda
├── laporan.php             ← Daftar semua laporan (publik)
├── laporan_detail.php      ← Detail laporan
├── laporan_buat.php        ← Form buat laporan (member)
├── laporan_edit.php        ← Edit laporan (member/admin)
├── laporan_hapus.php       ← Hapus laporan
├── login.php               ← Halaman login
├── register.php            ← Halaman daftar
├── logout.php              ← Handler logout
├── dashboard.php           ← Dashboard member
├── kelompok.php            ← Halaman statis info kelompok
├── sijarak.sql             ← File database SQL
│
├── css/
│   └── style.css           ← Stylesheet utama
│
├── js/
│   └── main.js             ← JavaScript utama
│
├── includes/
│   ├── header.php          ← Header & navbar
│   └── footer.php          ← Footer
│
├── admin/
│   ├── index.php           ← Dashboard admin
│   ├── laporan.php         ← Kelola laporan (CRUD)
│   ├── laporan_tambah.php  ← Tambah laporan
│   ├── laporan_edit.php    ← Edit laporan + update status
│   ├── users.php           ← Kelola pengguna
│   ├── users_tambah.php    ← Tambah pengguna
│   ├── users_edit.php      ← Edit pengguna
│   ├── users_hapus.php     ← Hapus pengguna
│   └── includes/
│       └── sidebar.php     ← Sidebar admin
│
└── uploads/
    └── laporan/            ← Folder upload foto laporan
```

---

## Deploy ke Hosting

### cPanel / InfinityFree / 000WebHost
1. Upload semua file via **File Manager** atau FTP
2. Import SQL via **phpMyAdmin** di hosting
3. Edit `config.php`:
   - Sesuaikan `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
   - Ganti `BASE_URL` dengan domain Anda, contoh: `https://sijarak.my.id`
4. Set permission folder `uploads/laporan/` → **755**

---

## Catatan Penting
- Tidak menggunakan framework atau library eksternal (kecuali Leaflet.js untuk peta)
- Semua CSS dan JavaScript ditulis vanilla (tanpa jQuery/Bootstrap)
- Password di-hash menggunakan `password_hash()` PHP
- Input disanitasi dengan `htmlspecialchars()` dan prepared statements
- Upload file dibatasi tipe (hanya gambar) dan ukuran (maks 5MB)
