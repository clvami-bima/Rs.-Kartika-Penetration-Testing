<?php
function head($judul) {
    $menu = [
        'dashboard.php' => 'Beranda',
        'pasien.php'    => 'Data Pasien',
        'janji.php'     => 'Pendaftaran Poli',
        'upload.php'    => 'Hasil Laboratorium',
        'berkas.php'    => 'Dokumen Layanan',
        'profil.php'    => 'Akun Saya',
    ];
    if (($_SESSION['peran'] ?? '') === 'admin') $menu['admin.php'] = 'Administrasi';
    $sekarang = basename($_SERVER['SCRIPT_NAME']);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo "<title>$judul - RS. Kartika</title>";
    echo '<link rel="stylesheet" href="assets/style.css"></head><body class="app">';
    echo '<aside class="side"><div class="brand">' . logo() . '<span>RS. Kartika</span></div><nav>';
    foreach ($menu as $url => $nama) {
        $c = ($url === $sekarang) ? ' class="on"' : '';
        echo "<a href=\"$url\"$c>$nama</a>";
    }
    echo '</nav><div class="user">' . $_SESSION['nama'] . '<br><small>' . $_SESSION['peran'] . '</small>';
    echo '<a href="logout.php">Keluar</a></div></aside><main class="main"><h1>' . $judul . '</h1>';
}
function foot() {
    echo '</main><footer class="foot">© 2026 RS. Kartika. Seluruh hak cipta dilindungi.</footer></body></html>';
}
function logo() {
    return '<svg width="28" height="28" viewBox="0 0 28 28" aria-hidden="true"><rect width="28" height="28" rx="4" fill="#0f5c45"/><path d="M12 6h4v6h6v4h-6v6h-4v-6H6v-4h6z" fill="#fff"/></svg>';
}
