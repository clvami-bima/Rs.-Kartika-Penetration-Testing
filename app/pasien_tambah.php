<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
head('Tambah Pasien');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = $_POST;
    q("INSERT INTO pasien (no_rm,nama,nik,tgl_lahir,alamat,telepon,gol_darah,alergi) VALUES ('{$f['no_rm']}','{$f['nama']}','{$f['nik']}','{$f['tgl_lahir']}','{$f['alamat']}','{$f['telepon']}','{$f['gol_darah']}','{$f['alergi']}')");
    echo '<div class="info">Data pasien tersimpan. <a href="pasien.php">Lihat daftar pasien</a></div>';
}
?>
<form method="post">
<label for="no_rm">Nomor rekam medis</label><input id="no_rm" name="no_rm" required>
<label for="nama">Nama lengkap</label><input id="nama" name="nama" required>
<label for="nik">NIK</label><input id="nik" name="nik" maxlength="16">
<label for="tgl_lahir">Tanggal lahir</label><input id="tgl_lahir" name="tgl_lahir" type="date" required>
<label for="alamat">Alamat</label><textarea id="alamat" name="alamat" rows="3"></textarea>
<label for="telepon">Telepon</label><input id="telepon" name="telepon">
<label for="gol_darah">Golongan darah</label><select id="gol_darah" name="gol_darah"><option>A</option><option>B</option><option>AB</option><option>O</option></select>
<label for="alergi">Alergi</label><input id="alergi" name="alergi">
<button type="submit">Simpan pasien</button></form>
<?php foot();
