<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
head('Pendaftaran Poli');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_SESSION['uid'];
    q("INSERT INTO kunjungan (user_id,poli_id,tanggal,keluhan,status) VALUES ($uid,{$_POST['poli']},'{$_POST['tanggal']}','{$_POST['keluhan']}','menunggu')");
    echo '<div class="info">Pendaftaran poli berhasil dicatat.</div>';
}
echo '<form method="post"><label for="poli">Poliklinik</label><select id="poli" name="poli">';
$r = q("SELECT * FROM poli"); while ($x = $r->fetch_assoc()) echo "<option value=\"{$x['id']}\">{$x['nama']}</option>";
echo '</select><label for="tanggal">Tanggal kunjungan</label><input id="tanggal" name="tanggal" type="date" required>
<label for="keluhan">Keluhan</label><textarea id="keluhan" name="keluhan" rows="3" required></textarea><button type="submit">Daftar</button></form>';
echo '<h2>Daftar kunjungan</h2><table><tr><th>Tanggal</th><th>Pendaftar</th><th>Poli</th><th>Keluhan</th><th>Status</th></tr>';
$r = q("SELECT k.*,u.nama,p.nama poli FROM kunjungan k JOIN users u ON u.id=k.user_id JOIN poli p ON p.id=k.poli_id ORDER BY k.id DESC");
while ($x = $r->fetch_assoc()) echo "<tr><td>{$x['tanggal']}</td><td>{$x['nama']}</td><td>{$x['poli']}</td><td>{$x['keluhan']}</td><td>{$x['status']}</td></tr>";
echo '</table>';
foot();
