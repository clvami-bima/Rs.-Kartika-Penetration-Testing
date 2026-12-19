-- Akun database aplikasi (sengaja memakai hak akses terlalu luas untuk keperluan lab)
CREATE USER IF NOT EXISTS 'kartika'@'localhost' IDENTIFIED BY 'CHANGE_THIS_PASSWORD';
GRANT ALL PRIVILEGES ON rs_kartika.* TO 'kartika'@'localhost';
FLUSH PRIVILEGES;
