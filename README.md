# Praktikum 10: PHP OOP dan Framework Modular

Project praktikum pemrograman web berbasis PHP OOP yang mencakup implementasi class dan object, class library (`Form` dan `Database`), integrasi CRUD, serta kerangka aplikasi modular dengan routing dan URL rewrite (`.htaccess`).

## Kebutuhan Perangkat
- PHP & Apache Web Server (XAMPP / Laragon)
- MySQL / MariaDB
- Browser
- Visual Studio Code
- Git

## Instalasi
1. Salin folder project ke direktori web server atau folder kerja lokal.
2. Pastikan modul `mod_rewrite` aktif pada Apache dan `AllowOverride All` diizinkan agar `.htaccess` berjalan.
3. Sesuaikan `RewriteBase` pada file `.htaccess` dengan nama folder project.

## Konfigurasi Database
1. Buat database `latihan_oop` beserta tabel yang dibutuhkan (misalnya tabel `users` dan/atau `artikel`).
2. Atur kredensial koneksi pada `config.php`:
   - `host`
   - `username`
   - `password`
   - `db_name`

## Struktur Folder
- `index.php` — Front controller dan router aplikasi
- `config.php` — Konfigurasi koneksi database
- `.htaccess` — Aturan URL rewrite Apache
- `class/` — Class library (`form.php`, `database.php`)
- `module/artikel/` — Halaman fitur modul artikel (`index.php`, `tambah.php`, `ubah.php`, `hapus.php`)
- `template/` — Komponen tata letak (`header.php`, `sidebar.php`, `footer.php`)
- `mobil.php`, `mahasiswa.php`, `form_input.php`, `uji_db.php` — File latihan & pengujian modul

## Daftar Route
- `/artikel/index` — Menampilkan daftar artikel
- `/artikel/tambah` — Form dan proses tambah artikel
- `/artikel/ubah` — Form dan proses ubah artikel
- Route di luar daftar whitelist — Mengembalikan status `404`

## Langkah Pengujian
1. Jalankan `mobil.php` dan `mahasiswa.php` untuk menguji class, object, constructor, visibility, dan independensi object.
2. Jalankan `form_input.php` untuk menguji pembuatan form dinamis dan penerimaan data `POST`.
3. Jalankan `uji_db.php` untuk memastikan koneksi ke database `latihan_oop` berhasil.
4. Akses route `/artikel/index`, `/artikel/tambah`, `/artikel/ubah`, serta route tidak valid untuk memastikan navigasi, CRUD, dan halaman `404` berjalan sesuai harapan.
