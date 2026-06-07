<?php
require_once 'config.php';
$page_title = 'Tentang Kelompok';
$active_menu = 'kelompok';
?>
<?php require_once 'includes/header.php'; ?>

<section style="background:linear-gradient(135deg,var(--brand) 0%,var(--brand-dark) 100%);padding:48px 20px;color:#fff;text-align:center">
  <h1 style="font-size:28px;font-weight:700;margin-bottom:8px">👥 Tentang Kelompok</h1>
  <p style="opacity:.85;font-size:15px">Kelompok 5 · Mata Kuliah Pemrograman Web · Semester 4</p>
</section>

<div class="container" style="padding-top:36px;padding-bottom:48px">

  <!-- Deskripsi Aplikasi -->
  <div class="card" style="margin-bottom:32px">
    <div class="card-header"><h2>📱 Deskripsi Aplikasi</h2></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">
        <div>
          <h3 style="font-size:16px;font-weight:700;margin-bottom:10px;color:var(--brand)">🎯 Latar Belakang</h3>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.8">
            Jalan rusak merupakan salah satu masalah infrastruktur yang sering dihadapi masyarakat perkotaan. Kondisi jalan berlubang, aspal terkelupas, dan jalan amblas dapat membahayakan keselamatan pengguna jalan serta menimbulkan kerugian materiil. Namun, mekanisme pelaporan yang tersedia sering kali tidak efisien dan tidak transparan.
          </p>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.8;margin-top:10px">
            SIJARAK hadir sebagai solusi digital yang memudahkan masyarakat melaporkan jalan rusak secara online, sehingga laporan dapat dikelola lebih cepat dan terorganisir oleh pihak berwenang.
          </p>
        </div>
        <div>
          <h3 style="font-size:16px;font-weight:700;margin-bottom:10px;color:var(--brand)">✅ Tujuan & Manfaat</h3>
          <ul style="font-size:14px;color:var(--text-secondary);line-height:2;padding-left:18px">
            <li>Memudahkan masyarakat melaporkan jalan rusak secara online</li>
            <li>Membantu admin mengelola dan memprioritaskan laporan</li>
            <li>Menyediakan informasi status penanganan laporan secara transparan</li>
            <li>Mendokumentasikan kondisi jalan secara terstruktur</li>
            <li>Mempercepat respons pemerintah terhadap infrastruktur rusak</li>
          </ul>
        </div>
      </div>

      <div style="margin-top:28px">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:14px;color:var(--brand)">🚀 Fitur Aplikasi</h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px">
          <?php
          $fitur = [
            ['📋','Manajemen Laporan','Tambah, edit, hapus laporan jalan rusak'],
            ['🔐','Sistem Login','Login untuk admin dan member'],
            ['📊','Dashboard Admin','Statistik dan manajemen data'],
            ['📍','Info Lokasi','Koordinat GPS & peta interaktif'],
            ['📸','Upload Foto','Bukti foto jalan rusak'],
            ['🔍','Filter & Cari','Cari laporan berdasarkan status & lokasi'],
            ['📱','Responsif','Tampil baik di HP & komputer'],
            ['⚡','Real-time Status','Update status penanganan laporan'],
          ];
          foreach ($fitur as $f): ?>
            <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius);padding:14px">
              <div style="font-size:22px;margin-bottom:6px"><?= $f[0] ?></div>
              <div style="font-size:13px;font-weight:600;margin-bottom:4px"><?= $f[1] ?></div>
              <div style="font-size:12px;color:var(--text-secondary)"><?= $f[2] ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Anggota Kelompok -->
  <div class="card" style="margin-bottom:32px">
    <div class="card-header"><h2>👤 Anggota Kelompok</h2></div>
    <div class="card-body">
      <div class="member-grid">
        <?php
        $members = [
          ['inisial'=>'PAG','nama'=>'Pasha Anugerah Ginoga','nim'=>'240211060050','peran'=>'Ketua / Backend Dev','warna'=>'#E8F5EE','warna_teks'=>'#1B6B4A','deskripsi'=>'Bertanggung jawab atas arsitektur sistem, database, dan logika backend PHP.'],
          ['inisial'=>'MACR','nama'=>'Marcho Aleandro Cristian Roring','nim'=>'240211060072','peran'=>'Frontend Developer','warna'=>'#DBEAFE','warna_teks'=>'#1E40AF','deskripsi'=>'Mengimplementasikan desain menjadi kode HTML, CSS, dan JavaScript vanilla.'],
          ['inisial'=>'RI','nama'=>'Rehan Ibrahim','nim'=>'240211060078','peran'=>'Database Admin','warna'=>'#FCE7F3','warna_teks'=>'#9D174D','deskripsi'=>'Merancang skema database MySQL dan memastikan integritas data aplikasi.'],
        ];
        foreach ($members as $m): ?>
          <div class="member-card">
            <div class="member-avatar" style="background:<?= $m['warna'] ?>;color:<?= $m['warna_teks'] ?>"><?= $m['inisial'] ?></div>
            <h3><?= $m['nama'] ?></h3>
            <div class="nim"><?= $m['nim'] ?></div>
            <div class="role-tag" style="background:<?= $m['warna'] ?>;color:<?= $m['warna_teks'] ?>"><?= $m['peran'] ?></div>
            <p style="font-size:12px;color:var(--text-secondary);margin-top:10px;line-height:1.5"><?= $m['deskripsi'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Teknologi -->
  <div class="card">
    <div class="card-header"><h2>🛠️ Teknologi yang Digunakan</h2></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px">
        <?php foreach ([
          ['🌐','HTML5','Struktur halaman web'],
          ['🎨','CSS3','Styling & responsif'],
          ['⚡','JavaScript','Interaktivitas frontend'],
          ['🐘','PHP 8','Backend & logika server'],
          ['🗄️','MySQL','Database relasional'],
          ['🗺️','Leaflet.js','Peta interaktif OpenStreetMap'],
        ] as $t): ?>
          <div style="text-align:center;padding:16px;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius)">
            <div style="font-size:26px;margin-bottom:6px"><?= $t[0] ?></div>
            <div style="font-size:13px;font-weight:700;color:var(--brand)"><?= $t[1] ?></div>
            <div style="font-size:11px;color:var(--text-muted);margin-top:3px"><?= $t[2] ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div>

<?php require_once 'includes/footer.php'; ?>
