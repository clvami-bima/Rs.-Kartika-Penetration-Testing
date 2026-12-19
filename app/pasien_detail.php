<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
$id = $_GET['id'] ?? 1;
$p = q("SELECT * FROM pasien WHERE id=$id")->fetch_assoc();
head('Detail Pasien');
if (!$p) { echo '<div class="gagal">Pasien tidak ditemukan.</div>'; foot(); exit; }
echo "<table><tr><th>No. RM</th><td>{$p['no_rm']}</td></tr><tr><th>Nama</th><td>{$p['nama']}</td></tr><tr><th>NIK</th><td>{$p['nik']}</td></tr>
<tr><th>Tanggal lahir</th><td>{$p['tgl_lahir']}</td></tr><tr><th>Alamat</th><td>{$p['alamat']}</td></tr><tr><th>Telepon</th><td>{$p['telepon']}</td></tr>
<tr><th>Golongan darah</th><td>{$p['gol_darah']}</td></tr><tr><th>Alergi</th><td>{$p['alergi']}</td></tr></table>";
echo '<h2>Riwayat rekam medis</h2><table><tr><th>Tanggal</th><th>Diagnosa</th><th>Tindakan</th><th>Dokter</th></tr>';
$r = q("SELECT * FROM rekam_medis WHERE pasien_id=$id ORDER BY tanggal DESC");
while ($x = $r->fetch_assoc()) echo "<tr><td>{$x['tanggal']}</td><td>{$x['diagnosa']}</td><td>{$x['tindakan']}</td><td>{$x['dokter']}</td></tr>";
echo '</table><a href="pasien.php">Kembali ke daftar</a>';
foot();
