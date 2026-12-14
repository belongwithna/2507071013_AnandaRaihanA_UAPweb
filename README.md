# SIM-LAB — Sistem Peminjaman Inventaris Lab

Aplikasi UAP Pemrograman Berbasis Web untuk NPM ganjil. Dibangun menggunakan PHP Native, MySQL, HTML semantik, dan CSS external.

## Kebutuhan
- Laragon atau XAMPP
- PHP 8+ dengan ekstensi mysqli
- MySQL/MariaDB
- Browser modern

## Instalasi
1. Salin folder project ke `C:\laragon\www\` (Laragon) atau `C:\xampp\htdocs\` (XAMPP).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu import file `database.sql`.
4. Jika konfigurasi MySQL berbeda, sesuaikan `DB_HOST`, `DB_USER`, `DB_PASS`, dan `DB_NAME` pada `koneksi.php`.
5. Buka `http://localhost/2507071013_Ananda_Raihan_Alfarizi_UTPWeb/auth.php`.
6. Buat akun asisten melalui tab Registrasi, lalu login.

## Fitur
- Registrasi dan login dengan `password_hash()` / `password_verify()`.
- Session management dan proteksi halaman.
- Dashboard statistik dan tabel jadwal piket dengan `rowspan` / `colspan`.
- CRUD data peminjaman dengan prepared statement.
- Pencarian GET (`cari`) dan filter kategori/kondisi.
- Form advance: fieldset, legend, datalist, radio, checkbox, date, time, hidden, required.
- CSS external dengan selector, pseudo-class, sticky, relative/absolute, float/clear, shadow, flex/grid.
- Bonus filter kategori dan kondisi.

## Berkas
`koneksi.php`, `auth.php`, `dashboard.php`, `index.php`, `tambah.php`, `edit.php`, `hapus.php`, `logout.php`, `style.css`, `database.sql`, dan `assets/logo-lab.svg`.
