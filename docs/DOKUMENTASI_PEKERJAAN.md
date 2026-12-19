# Dokumentasi Pekerjaan - RS. Kartika

**Penyusun:** Bima Yudha Pratama (NIM 2400018251), S1 Informatika, Universitas Ahmad Dahlan
**Penugasan:** Membuat aplikasi web login bertema layanan rumah sakit, menyimpan input ke database, lalu mengujinya seperti DVWA.
**Catatan transparansi:** Kode awal aplikasi dibuat dengan bantuan AI (diperbolehkan dosen), kemudian dipasang, dikonfigurasi, dan diuji sendiri.

## 1. Tujuan
1. Menyediakan aplikasi web yang berfungsi nyata (login, input, penyimpanan data).
2. Menanam kelemahan keamanan yang umum terjadi agar dapat diuji dengan metode pentest web.
3. Menghasilkan laporan pengujian (screenshot dan analisis) sebagai bukti pemahaman.

## 2. Lingkungan
| Peran | Sistem | Keterangan |
|---|---|---|
| Server target | Ubuntu Server | Apache 2, PHP 8.x, MariaDB |
| Mesin penguji | Kali Linux | Browser, Burp Suite, sqlmap, nmap, nikto, hydra |
| Jaringan | Host-only / NAT network | Terisolasi dari internet |

## 3. Arsitektur
Aplikasi memakai PHP prosedural tanpa framework agar alur kode mudah dibaca saat analisis. Setiap halaman terhubung langsung ke MariaDB lewat `mysqli` (`config.php`). Tampilan memakai satu berkas CSS bertema hijau putih dengan menu samping.

```
Browser (Kali) --HTTP--> Apache + PHP (Ubuntu) --mysqli--> MariaDB (rs_kartika)
```

## 4. Struktur folder
```
RS_Kartika/
  app/
    config.php            koneksi DB, sesi, helper query
    includes/layout.php   kerangka halaman dan menu
    assets/style.css      tema hijau putih
    login.php register.php logout.php index.php dashboard.php
    pasien.php pasien_tambah.php pasien_detail.php
    janji.php upload.php berkas.php profil.php admin.php
    dokumen/              berkas teks layanan
    uploads/              hasil unggahan
  database/               rs_kartika.sql, buat_user_db.sql
  docs/                   dokumen ini dan tuntunan tugas
```

## 5. Skema database `rs_kartika`
| Tabel | Isi utama |
|---|---|
| `users` | username, password (MD5), nama, email, peran |
| `pasien` | no_rm, nama, nik, tgl_lahir, alamat, telepon, gol_darah, alergi |
| `poli` | daftar poliklinik |
| `kunjungan` | pendaftaran poli oleh pengguna: tanggal, keluhan, status |
| `rekam_medis` | riwayat diagnosa dan tindakan per pasien |
| `hasil_lab` | nama berkas hasil laboratorium per pasien |

## 6. Fitur
Login dan registrasi akun pasien, dashboard ringkasan, data pasien (cari, tambah, detail beserta rekam medis), pendaftaran poli, unggah hasil laboratorium, dokumen layanan, ganti password, dan halaman administrasi (daftar akun dan diagnostik jaringan).

## 7. Kelemahan yang sengaja ditanam
| No | Kelemahan | Lokasi | Kategori OWASP Top 10 (2021) |
|---|---|---|---|
| 1 | SQL Injection, bypass login | `login.php` (username) | A03 Injection |
| 2 | SQL Injection UNION / error-based | `pasien.php?q=`, `pasien_detail.php?id=` | A03 Injection |
| 3 | XSS reflected | `pasien.php?q=` | A03 Injection |
| 4 | XSS stored | nama saat registrasi, alamat pasien, keluhan poli | A03 Injection |
| 5 | CSRF | `profil.php` (ganti password lewat GET tanpa token) | A01 Broken Access Control |
| 6 | IDOR | `pasien_detail.php?id=` | A01 Broken Access Control |
| 7 | Kontrol akses lemah (peran dari cookie) | `admin.php` | A01 Broken Access Control |
| 8 | Path traversal | `berkas.php?file=` | A01 Broken Access Control |
| 9 | Unggah berkas tanpa validasi | `upload.php` | A04 Insecure Design |
| 10 | OS command injection | `admin.php` (diagnostik ping) | A03 Injection |
| 11 | Tanpa pembatasan percobaan login, pesan galat membedakan username | `login.php` | A07 Authentication Failures |
| 12 | Hash MD5 tanpa salt | tabel `users` | A02 Cryptographic Failures |
| 13 | Pesan galat SQL tampil, cookie sesi tanpa HttpOnly, hak akses DB berlebih | `config.php`, DB | A05 Security Misconfiguration |

## 8. Hasil pengujian
Diisi setelah pengujian selesai, lengkap dengan screenshot dan analisis pada file PDF laporan (lihat `TUNTUNAN_TUGAS.md`, Langkah 6 dan 7).

## 9. Batasan dan peringatan
Aplikasi hanya untuk lingkungan lab terisolasi. Seluruh data pasien adalah data fiktif. Pengujian hanya boleh dilakukan pada sistem milik sendiri atau dengan izin tertulis.
