<?php
require 'config.php'; wajib_login();
if (isset($_GET['file'])) {
    header('Content-Type: text/plain; charset=utf-8');
    readfile('dokumen/' . $_GET['file']);
    exit;
}
require 'includes/layout.php';
head('Dokumen Layanan');
echo '<p>Dokumen informasi untuk pasien dan keluarga.</p><table><tr><th>Dokumen</th></tr>';
foreach (['panduan_pasien.txt' => 'Panduan pasien rawat jalan', 'tarif_layanan.txt' => 'Daftar tarif layanan'] as $f => $n)
    echo "<tr><td><a href=\"berkas.php?file=$f\">$n</a></td></tr>";
echo '</table>';
foot();
