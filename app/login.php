<?php
require 'config.php';
require 'includes/layout.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'];
    $p = $_POST['password'];
    $cek = q("SELECT id FROM users WHERE username='$u'");
    if ($cek->num_rows == 0) {
        $pesan = 'Username tidak terdaftar.';
    } else {
        $r = q("SELECT * FROM users WHERE username='$u' AND password='" . md5($p) . "'");
        if ($row = $r->fetch_assoc()) {
            $_SESSION['uid'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['peran'] = $row['peran'];
            setcookie('peran', $row['peran']);
            header('Location: dashboard.php'); exit;
        }
        $pesan = 'Password salah.';
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - RS. Kartika</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="masuk">
 <section class="kiri">
  <div style="display:flex;gap:.6rem;align-items:center;font-weight:600;font-size:1.2rem"><?= logo() ?>RS. Kartika</div>
  <div>
   <h2>Layanan pasien rawat jalan dan rawat inap</h2>
   <table><tr><th>Poliklinik</th><td>Senin - Sabtu, 07.30 - 14.00</td></tr>
   <tr><th>IGD</th><td>Setiap hari, 24 jam</td></tr>
   <tr><th>Laboratorium</th><td>Setiap hari, 07.00 - 20.00</td></tr></table>
  </div>
  <small>Sistem Informasi Pelayanan Rumah Sakit.</small>
 </section>
 <section class="kanan">
  <form method="post">
   <h1>Masuk ke sistem</h1>
   <?php if ($pesan) echo '<div class="gagal">' . $pesan . '</div>'; ?>
   <label for="username">Username</label><input id="username" name="username" autocomplete="username">
   <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password">
   <button type="submit">Masuk</button>
   <p>Pasien baru? <a href="register.php">Buat akun pasien</a></p>
  </form>
 </section>
</div></body></html>
