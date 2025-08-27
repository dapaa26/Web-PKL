# Setup Login System - Sistem Manajemen PKL

## Masalah yang Ditemukan
Username dan password yang ada di database tidak bisa digunakan untuk login. Ini bisa disebabkan oleh:
1. Database belum dibuat
2. Tabel belum dibuat
3. Password hash tidak sesuai

## Solusi

### Langkah 1: Setup Database
1. Pastikan XAMPP sudah berjalan (Apache dan MySQL)
2. Buka browser dan akses: `http://localhost/pkl-dapp/setup_database.php`
3. File ini akan membuat database dan tabel yang diperlukan

### Langkah 2: Buat User Login
1. Setelah setup database selesai, akses: `http://localhost/pkl-dapp/create_user.php`
2. File ini akan membuat user dengan password yang pasti bisa digunakan

### Langkah 3: Login dengan User Baru
Setelah menjalankan kedua file di atas, gunakan kredensial berikut:

#### User Admin:
- **Username:** `admin`
- **Password:** `123456`
- **Role:** Admin (akses penuh)

#### User Anggota:
- **Username:** `user`
- **Password:** `123456`
- **Role:** Anggota

## Cara Menjalankan

1. **Start XAMPP:**
   - Buka XAMPP Control Panel
   - Start Apache dan MySQL

2. **Setup Database:**
   ```
   http://localhost/pkl-dapp/setup_database.php
   ```

3. **Buat User:**
   ```
   http://localhost/pkl-dapp/create_user.php
   ```

4. **Login:**
   ```
   http://localhost/pkl-dapp/login.php
   ```

## Troubleshooting

### Jika masih tidak bisa login:
1. Periksa apakah database `pkl_dapp` sudah dibuat di phpMyAdmin
2. Periksa apakah tabel `users` sudah ada
3. Pastikan XAMPP berjalan dengan benar
4. Periksa error di console browser (F12)

### Jika ada error koneksi database:
1. Pastikan MySQL berjalan di XAMPP
2. Periksa username dan password di `config/koneksi.php`
3. Pastikan port MySQL tidak konflik

## File yang Dibuat
- `setup_database.php` - Setup database dan tabel
- `create_user.php` - Buat user login baru
- `SETUP_LOGIN.md` - File instruksi ini

## Setelah Berhasil Login
- Hapus file `setup_database.php` dan `create_user.php` untuk keamanan
- File-file ini hanya untuk setup awal
