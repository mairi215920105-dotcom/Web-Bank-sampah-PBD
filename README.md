# Web-Bank-sampah-PBD

Sistem Informasi Bank Sampah berbasis Web (PHP + MySQL + XAMPP).
Buat nyatet setoran sampah nasabah, ngitung poin, dan tukar hadiah.

## Fitur
- Data Nasabah & Petugas
- Data Jenis Sampah & Poin per Kg
- Transaksi Setoran & Detail Setoran
- Data Hadiah & Penukaran Poin

## Cara Jalanin di XAMPP
1. Download repo ini / Clone
2. Copy folder ke `C:/xampp/htdocs/Web-Bank-sampah-PBD`
3. Buka phpMyAdmin, buat database `db_banksampah`
4. Import database dari file SQL (kalau ada)
5. Setting koneksi di `koneksi.php`
6. Buka di browser: `http://localhost/Web-Bank-sampah-PBD`

## File Utama
- `index.php` - Halaman utama
- `koneksi.php` - Koneksi ke database
- `nasabah.php`, `petugas.php`, `jenis_sampah.php`, `hadiah.php`
- `Setoran.php`, `detail_setoran.php`, `penukaran.php`

## Dibuat Oleh
Mairi Mustopa - 2159201055
