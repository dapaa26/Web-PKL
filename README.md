# Sistem Manajemen PKL

Aplikasi web untuk mengelola biodata anggota, daftar hadir, dan laporan kegiatan PKL.

## 🌟 Fitur Utama

### 📊 **Dashboard**
- Statistik real-time (total anggota, kegiatan, kehadiran, laporan)
- Kartu statistik dengan gradient warna
- Aktivitas terbaru dan aksi cepat
- Sidebar navigasi yang elegan

### 👥 **Manajemen Biodata Anggota**
- CRUD lengkap untuk data anggota
- Form input yang user-friendly
- Validasi data real-time
- Tabel responsif dengan fitur pencarian

### 📅 **Daftar Hadir**
- Pencatatan kehadiran harian
- Filter berdasarkan tanggal
- Status kehadiran (Hadir, Sakit, Izin, Alpha)
- Waktu masuk dan keluar

### 🎯 **Manajemen Kegiatan**
- Perencanaan dan penjadwalan kegiatan
- Status kegiatan (Rencana, Berlangsung, Selesai)
- Deskripsi dan lokasi kegiatan
- Tracking progress kegiatan

### 📄 **Laporan Kegiatan**
- Upload file laporan (PDF, DOC, DOCX, JPG, PNG)
- Status laporan (Pending, Disetujui, Ditolak)
- Download file laporan
- Review dan approval system

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.0+
- **Database:** MySQL 8.0+
- **Frontend:** Bootstrap 5.3.0
- **Icons:** Font Awesome 6.0.0
- **Database Access:** PDO (PHP Data Objects)
- **Security:** Password hashing, SQL injection prevention

## 🚀 Instalasi

### 1. **Persiapan Server**
```bash
# Pastikan XAMPP sudah terinstall
# Start Apache dan MySQL
```

### 2. **Clone Repository**
```bash
# Letakkan di folder htdocs XAMPP
cd D:\XAMPP\htdocs\
git clone [repository-url] pkl-dapp
cd pkl-dapp
```

### 3. **Setup Database**
```bash
# Import database
mysql -u root -p < database.sql
# Atau gunakan phpMyAdmin untuk import file database.sql
```

### 4. **Konfigurasi**
```php
# Edit file config/koneksi.php jika diperlukan
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'pkl_dapp';
```

### 5. **Akses Aplikasi**
```
http://localhost/pkl-dapp/
```

## 👤 Akun Default

### **Admin**
- Username: `admin`
- Password: `password`
- Role: Administrator (akses penuh)

### **Anggota**
- Username: `ahmad`
- Password: `password`
- Role: Anggota (akses terbatas)

## 🎨 Fitur UI/UX

### **Color Palette**
- **Primary:** `#667eea` (Purple Blue)
- **Secondary:** `#764ba2` (Purple)
- **Background:** `#f8f9fa` (Light Gray)
- **Cards:** White dengan shadow

### **UI Elements**
- **Gradient Buttons:** Hover effects dengan transform
- **Smooth Transitions:** CSS animations
- **Responsive Design:** Mobile-friendly

### **Typography**
- **Font:** Bootstrap default fonts
- **Text Colors:** Standard Bootstrap colors
- **Icons:** Font Awesome 6.0.0

## 📱 Responsive Design

### **Breakpoints**
- **Mobile:** < 768px
- **Tablet:** 768px - 1024px
- **Desktop:** > 1024px

### **Features**
- Sidebar collapse pada mobile
- Table horizontal scroll
- Touch-friendly buttons
- Optimized forms

## 🔒 Keamanan

### **Database Security**
- Prepared statements untuk mencegah SQL injection
- Password hashing dengan `password_hash()`
- Input validation dan sanitization

### **File Security**
- `.htaccess` untuk melindungi file sensitif
- File upload validation
- Directory traversal prevention

### **Session Management**
- Secure session handling
- Role-based access control
- Automatic logout

## 📁 Struktur Database

### **Tabel Utama**
- `anggota` - Data anggota PKL
- `daftar_hadir` - Pencatatan kehadiran
- `kegiatan` - Manajemen kegiatan
- `laporan_kegiatan` - Laporan dan file upload
- `users` - Sistem login dan role

### **Relasi**
- Foreign key constraints
- Cascade delete untuk data terkait
- Index untuk optimasi query

## 🎯 Cara Penggunaan

### **1. Login**
- Akses `http://localhost/pkl-dapp/`
- Login dengan akun default
- Pilih role sesuai kebutuhan

### **2. Dashboard**
- Lihat statistik overview
- Akses menu melalui sidebar
- Gunakan aksi cepat untuk operasi umum

### **3. Manajemen Data**
- **Biodata:** Tambah, edit, hapus anggota
- **Kehadiran:** Catat kehadiran harian
- **Kegiatan:** Kelola jadwal dan progress
- **Laporan:** Upload dan review laporan

### **4. File Management**
- Upload file laporan
- Download file yang sudah diupload
- Validasi format dan ukuran file

## 🐛 Troubleshooting

### **Error 500**
```bash
# Periksa error log Apache
tail -f /xampp/apache/logs/error.log

# Pastikan database terhubung
php -r "require 'config/koneksi.php'; echo 'Connected!';"
```

### **File Upload Error**
```bash
# Periksa permission folder uploads
chmod 755 uploads/
chmod 755 uploads/laporan/

# Periksa php.ini settings
upload_max_filesize = 10M
post_max_size = 10M
```

### **Database Connection**
```bash
# Test koneksi database
mysql -u root -p -e "USE pkl_dapp; SHOW TABLES;"
```

## 🔧 Customization

### **Mengubah Warna Tema**
```css
/* Edit file style di masing-masing halaman */
.sidebar {
    background: linear-gradient(135deg, #your-color 0%, #your-color2 100%);
}
```

### **Menambah Menu Baru**
```php
// Edit file pengguna/index.php
<a class="nav-link" href="menu_baru.php">
    <i class="fas fa-icon me-2"></i>Menu Baru
</a>
```

## 📈 Performance

### **Optimization Tips**
- Gunakan CDN untuk Bootstrap dan Font Awesome
- Compress gambar sebelum upload
- Implementasi caching untuk query database
- Minify CSS dan JavaScript

### **Monitoring**
- Monitor penggunaan database
- Check file upload sizes
- Review error logs regularly

## 🤝 Contributing

1. Fork repository
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## 📄 License

Project ini menggunakan MIT License. Lihat file `LICENSE` untuk detail.

## 📞 Support

Untuk bantuan dan pertanyaan:
- Email: support@example.com
- Documentation: [Link Documentation]
- Issues: [GitHub Issues]

---

**Dibuat dengan ❤️ untuk memudahkan manajemen PKL** 