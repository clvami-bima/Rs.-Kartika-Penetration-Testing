# RS. Kartika - Aplikasi Web Layanan Rumah Sakit (Lab Uji Keamanan)

Aplikasi PHP + MariaDB bertema layanan rumah sakit yang **sengaja dibuat rentan** sebagai objek latihan pengujian keamanan, mirip DVWA. **Jangan** dipasang di server yang dapat diakses dari internet.

## Isi paket
| Folder / file | Fungsi |
|---|---|
| `app/` | Seluruh script aplikasi (salin ke `/var/www/html/rs-kartika`) |
| `database/rs_kartika.sql` | Export struktur dan data awal database |
| `database/buat_user_db.sql` | Membuat akun database `kartika` |
| `docs/DOKUMENTASI_PEKERJAAN.md` | Dokumentasi pekerjaan dan daftar celah |
| `docs/TUNTUNAN_TUGAS.md` | Tuntunan langkah demi langkah menyelesaikan tugas |

## Instalasi cepat (Ubuntu Server)
```bash
sudo apt update
sudo apt install -y apache2 php libapache2-mod-php php-mysql mariadb-server unzip
unzip RS_Kartika_v1.zip && cd RS_Kartika
sudo mysql < database/rs_kartika.sql
sudo mysql < database/buat_user_db.sql
sudo cp -r app /var/www/html/rs-kartika
sudo chown -R www-data:www-data /var/www/html/rs-kartika
sudo chmod 777 /var/www/html/rs-kartika/uploads
```
Buka `http://IP-SERVER/rs-kartika/`.

## Configuration

Copy `app/config.example.php` to `app/config.local.php` and configure the database credentials locally.
