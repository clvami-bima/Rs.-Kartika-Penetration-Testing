<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
head('Administrasi');
if (($_COOKIE['peran'] ?? '') !== 'admin') { echo '<div class="gagal">Halaman ini khusus administrator.</div>'; foot(); exit; }
echo '<h2>Akun pengguna</h2><table><tr><th>ID</th><th>Username</th><th>Nama</th><th>Peran</th><th>Hash password</th></tr>';
$r = q("SELECT * FROM users ORDER BY id");
while ($x = $r->fetch_assoc()) echo "<tr><td>{$x['id']}</td><td>{$x['username']}</td><td>{$x['nama']}</td><td>{$x['peran']}</td><td>{$x['password']}</td></tr>";
echo '</table><h2>Diagnostik jaringan perangkat</h2><p>Uji koneksi ke perangkat rumah sakit (printer antrean, mesin EKG, dan lainnya).</p>
<form method="post"><label for="host">Alamat host atau IP</label><input id="host" name="host" placeholder="192.168.1.10"><button type="submit">Jalankan ping</button></form>';
if (!empty($_POST['host'])) echo '<pre>' . shell_exec('ping -c 2 ' . $_POST['host'] . ' 2>&1') . '</pre>';
foot();
