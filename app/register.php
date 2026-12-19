<?php
require 'config.php';
require 'includes/layout.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama']; $u = $_POST['username']; $e = $_POST['email']; $p = md5($_POST['password']);
    q("INSERT INTO users (username,password,nama,email,peran) VALUES ('$u','$p','$nama','$e','pasien')");
    $pesan = 'Akun berhasil dibuat. Silakan <a href="login.php">masuk</a>.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - RS. Kartika</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="masuk"><section class="kiri"><div style="display:flex;gap:.6rem;align-items:center;font-weight:600;font-size:1.2rem"><?= logo() ?>RS. Kartika</div>
<div><h2>Daftar sebagai pasien</h2><p>Dengan akun pasien Anda dapat mendaftar poliklinik dan mengunggah hasil laboratorium.</p></div><small>Lab uji keamanan.</small></section>
<section class="kanan"><form method="post"><h1>Buat akun pasien</h1>
<?php if ($pesan) echo '<div class="info">' . $pesan . '</div>'; ?>
<label for="nama">Nama lengkap</label><input id="nama" name="nama" required>
<label for="email">Email</label><input id="email" name="email" type="email" required>
<label for="username">Username</label><input id="username" name="username" required>
<label for="password">Password</label><input id="password" name="password" type="password" required>
<button type="submit">Daftar</button><p><a href="login.php">Kembali ke halaman masuk</a></p></form></section></div></body></html>
