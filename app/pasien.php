<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
head('Data Pasien');
$cari = $_GET['q'] ?? '';
echo '<form class="bar" method="get"><div><label for="q">Cari nama atau nomor RM</label><input id="q" name="q" value=""></div><button>Cari</button> <a class="btn" href="pasien_tambah.php" style="margin:0">Tambah pasien</a></form>';
if ($cari !== '') {
    echo '<p>Hasil pencarian untuk: ' . $cari . '</p>';
    $r = q("SELECT id,no_rm,nama,tgl_lahir,telepon FROM pasien WHERE nama LIKE '%$cari%' OR no_rm LIKE '%$cari%'");
} else {
    $r = q("SELECT id,no_rm,nama,tgl_lahir,telepon FROM pasien ORDER BY id");
}
echo '<table><tr><th>No. RM</th><th>Nama</th><th>Tgl lahir</th><th>Telepon</th><th></th></tr>';
while ($x = $r->fetch_assoc())
    echo "<tr><td>{$x['no_rm']}</td><td>{$x['nama']}</td><td>{$x['tgl_lahir']}</td><td>{$x['telepon']}</td><td><a href=\"pasien_detail.php?id={$x['id']}\">Detail</a></td></tr>";
echo '</table>';
if ($r->num_rows == 0) echo '<div class="info">Tidak ada pasien yang cocok. Coba kata kunci lain.</div>';
foot();
