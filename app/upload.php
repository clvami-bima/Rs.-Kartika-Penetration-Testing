<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
head('Hasil Laboratorium');
if (!empty($_FILES['berkas'])) {
    $nama = $_FILES['berkas']['name'];
    if (move_uploaded_file($_FILES['berkas']['tmp_name'], 'uploads/' . $nama)) {
        $pid = (int)$_POST['pasien_id'];
        q("INSERT INTO hasil_lab (pasien_id,nama_berkas) VALUES ($pid,'$nama')");
        echo "<div class=\"info\">Berkas $nama terunggah: <a href=\"uploads/$nama\">uploads/$nama</a></div>";
    } else echo '<div class="gagal">Unggah gagal. Periksa izin folder uploads.</div>';
}
echo '<form method="post" enctype="multipart/form-data"><label for="pasien_id">Pasien</label><select id="pasien_id" name="pasien_id">';
$r = q("SELECT id,nama FROM pasien"); while ($x = $r->fetch_assoc()) echo "<option value=\"{$x['id']}\">{$x['nama']}</option>";
echo '</select><label for="berkas">Berkas hasil (PDF atau gambar)</label><input id="berkas" name="berkas" type="file" required><button type="submit">Unggah</button></form>';
echo '<h2>Berkas terunggah</h2><table><tr><th>Pasien</th><th>Berkas</th><th>Waktu</th></tr>';
$r = q("SELECT h.*,p.nama FROM hasil_lab h JOIN pasien p ON p.id=h.pasien_id ORDER BY h.id DESC");
while ($x = $r->fetch_assoc()) echo "<tr><td>{$x['nama']}</td><td><a href=\"uploads/{$x['nama_berkas']}\">{$x['nama_berkas']}</a></td><td>{$x['waktu']}</td></tr>";
echo '</table>';
foot();
