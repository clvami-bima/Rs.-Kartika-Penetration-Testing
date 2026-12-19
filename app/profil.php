<?php
require 'config.php'; require 'includes/layout.php'; wajib_login();
$uid = $_SESSION['uid'];
head('Akun Saya');
if (isset($_GET['password_baru']) && $_GET['password_baru'] === $_GET['konfirmasi']) {
    q("UPDATE users SET password='" . md5($_GET['password_baru']) . "' WHERE id=$uid");
    echo '<div class="info">Password berhasil diubah.</div>';
}
$u = q("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
echo "<table><tr><th>Nama</th><td>{$u['nama']}</td></tr><tr><th>Username</th><td>{$u['username']}</td></tr><tr><th>Email</th><td>{$u['email']}</td></tr><tr><th>Peran</th><td>{$u['peran']}</td></tr></table>";
?>
<h2>Ganti password</h2>
<form method="get"><label for="pb">Password baru</label><input id="pb" name="password_baru" type="password" required>
<label for="kf">Ulangi password baru</label><input id="kf" name="konfirmasi" type="password" required><button type="submit">Simpan password</button></form>
<?php foot();
