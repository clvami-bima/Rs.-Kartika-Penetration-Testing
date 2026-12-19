<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
$jp = q("SELECT COUNT(*) c FROM pasien")->fetch_assoc()['c'];
$jk = q("SELECT COUNT(*) c FROM kunjungan WHERE status='menunggu'")->fetch_assoc()['c'];
$jl = q("SELECT COUNT(*) c FROM hasil_lab")->fetch_assoc()['c'];
head('Beranda');
echo '<p>Selamat datang, ' . $_SESSION['nama'] . '.</p>';
echo "<div class=\"angka\"><div><b>$jp</b>Pasien terdaftar</div><div><b>$jk</b>Kunjungan menunggu</div><div><b>$jl</b>Berkas hasil lab</div></div>";
echo '<h2>Kunjungan terbaru</h2><table><tr><th>Tanggal</th><th>Pasien</th><th>Poli</th><th>Keluhan</th><th>Status</th></tr>';
$r = q("SELECT k.*,u.nama,p.nama poli FROM kunjungan k JOIN users u ON u.id=k.user_id JOIN poli p ON p.id=k.poli_id ORDER BY k.id DESC LIMIT 5");
while ($x = $r->fetch_assoc()) echo "<tr><td>{$x['tanggal']}</td><td>{$x['nama']}</td><td>{$x['poli']}</td><td>{$x['keluhan']}</td><td>{$x['status']}</td></tr>";
echo '</table>';
foot();
