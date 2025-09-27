# SIPOS - Sistem Informasi Pengelolaan Berkas Perkara

Sistem Informasi Pengelolaan Berkas Perkara (SIPOS) adalah aplikasi web untuk mengelola dan melacak berkas perkara pengadilan agama secara real-time. Aplikasi ini dirancang untuk memastikan akuntabilitas dan transparansi dalam alur kerja penanganan berkas perkara.

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi Database](#-konfigurasi-database)
- [Penggunaan](#-penggunaan)
- [Struktur Database](#-struktur-database)
- [Role Pengguna](#-role-pengguna)
- [Troubleshooting](#-troubleshooting)
- [Lisensi](#-lisensi)

## 🚀 Fitur Utama

### Admin Features

- **Dashboard Analytics** - Statistik berkas, aktivitas user, dan laporan
- **Manajemen User** - CRUD pegawai dengan import Excel batch
- **Manajemen Tahap Proses** - Drag & drop reordering tahapan
- **Manajemen Jenis Berkas** - Kategori perkara dengan statistik
- **Laporan & Statistik** - Export PDF dan Excel
- **Real-time Tracking** - Monitoring posisi berkas

### Pegawai Features

- **Dashboard Personal** - Berkas yang ditangani
- **Pencatatan Berkas Baru** - Input data perkara awal
- **Serah Terima Berkas** - Transfer antar pegawai
- **Riwayat Tracking** - Jejak perpindahan berkas
- **Pencarian Cepat** - Cari berdasarkan nomor perkara

## 💻 Persyaratan Sistem

### Server Requirements

- **PHP**: 7.4 atau lebih tinggi
- **Web Server**: Apache/Nginx dengan mod_rewrite
- **Database**: MySQL 5.7+ atau MariaDB 10.0+
- **RAM**: Minimum 512MB (recommended 1GB+)
- **Disk Space**: 100MB+ untuk aplikasi dan data

### Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

### Dependencies

- CodeIgniter 3.1.13
- Bootstrap 5.3.0
- jQuery 3.7.0
- Chart.js 4.0+
- DataTables 1.13+
- jQuery UI 1.13+

## 📦 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/your-repo/sipos.git
cd sipos
```

### 2. Install Dependencies

```bash
# Install Composer dependencies (if any)
composer install

# Install Node.js dependencies (if any)
npm install
```

### 3. Setup Web Server

- Copy project ke folder web server (misal: `htdocs/sipos`)
- Pastikan folder `application/logs` dan `application/cache` writable
- Enable mod_rewrite untuk Apache

### 4. Konfigurasi Base URL

Edit `application/config/config.php`:

```php
$config['base_url'] = 'http://localhost/sipos/';
```

## 🗄️ Konfigurasi Database

### 1. Buat Database

```sql
CREATE DATABASE sipos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Import Schema

```bash
mysql -u username -p sipos_db < database/sipos_schema.sql
```

### 3. Konfigurasi Koneksi

Edit `application/config/database.php`:

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'sipos_db',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'p2h3' => '',
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

### 4. Jalankan Migration (Opsional)

```bash
php index.php migrate
```

## 🎯 Penggunaan

### Akses Aplikasi

1. Buka browser: `http://localhost/sipos`
2. Login dengan kredensial default:
   - **Admin**: username: `admin`, password: `admin123`
   - **Pegawai**: username: `pegawai`, password: `pegawai123`

### Setup Awal

#### 1. Login sebagai Admin

- Akses dashboard admin
- Setup master data (tahap proses, jenis berkas)

#### 2. Tambah Pegawai

- Menu: **Kelola Pegawai > Tambah Pegawai**
- Atau gunakan **Import Excel** untuk batch insert

#### 3. Konfigurasi Tahap Proses

- Menu: **Tahap Proses**
- Drag & drop untuk mengatur urutan
- Klik **Simpan Urutan** untuk menyimpan perubahan

### Alur Kerja Utama

#### Untuk Pegawai:

1. **Login** ke sistem
2. **Buat Berkas Baru** atau **Cari Berkas Existing**
3. **Serah Terima Berkas** ke pegawai berikutnya
4. **Monitor Riwayat** perpindahan berkas

#### Untuk Admin:

1. **Monitor Dashboard** untuk overview sistem
2. **Kelola Master Data** (user, tahap, jenis)
3. **Generate Laporan** dan export data
4. **Track Performance** pegawai dan proses

## 🏗️ Struktur Database

### Tabel Utama

#### `users` - Data Pengguna

```sql
- id_user (PRIMARY KEY)
- username (UNIQUE)
- password (HASHED)
- nama_lengkap
- role (admin/pegawai)
```

#### `master_tahap_proses` - Tahapan Proses

```sql
- id_tahap (PRIMARY KEY)
- nama_tahap
- urutan (UNIQUE)
```

#### `master_jenis_berkas` - Jenis Perkara

```sql
- id_jenis (PRIMARY KEY)
- nama_jenis (UNIQUE)
- keterangan
```

#### `berkas_perkara` - Data Berkas

```sql
- id_berkas (PRIMARY KEY)
- nomor_perkara (UNIQUE)
- id_jenis (FK)
- tanggal_masuk
- posisi_user_id (FK)
- posisi_tahap_id (FK)
- status_berkas
```

#### `tracking_riwayat` - Riwayat Perpindahan

```sql
- id_riwayat (PRIMARY KEY)
- id_berkas (FK)
- id_tahap_proses (FK)
- user_bertanggung_jawab (FK)
- user_penyerah (FK)
- waktu_serah_terima
- catatan
```

## 👥 Role Pengguna

### Administrator

- **Full Access**: Semua fitur aplikasi
- **User Management**: Tambah/edit/hapus pegawai
- **Master Data**: Kelola tahap proses dan jenis berkas
- **Reporting**: Generate laporan dan statistik
- **System Monitoring**: Dashboard analytics

### Pegawai

- **Limited Access**: Fitur operasional saja
- **Berkas Management**: CRUD berkas perkara
- **Handover**: Serah terima antar pegawai
- **Tracking**: Monitor riwayat berkas
- **Personal Dashboard**: Berkas yang ditangani

## 🔧 Troubleshooting

### Common Issues

#### 1. 500 Internal Server Error

```bash
# Check PHP error logs
tail -f /var/log/apache2/error.log
tail -f /var/log/php/error.log

# Check CodeIgniter logs
tail -f application/logs/log-*.php
```

#### 2. Database Connection Error

- Verify database credentials in `application/config/database.php`
- Ensure MySQL service is running
- Check database user permissions

#### 3. Page Not Found (404)

- Enable mod_rewrite in Apache
- Check `.htaccess` file in root directory
- Verify base_url configuration

#### 4. Drag & Drop Not Working

- Ensure jQuery UI is loaded
- Check browser console for JavaScript errors
- Verify database constraints on `urutan` column

#### 5. Export PDF Not Working

- Check file permissions on `uploads/` directory
- Ensure PHP has sufficient memory limit
- Verify HTML structure in export templates

### Performance Optimization

#### Database Indexes

```sql
-- Add indexes for better performance
CREATE INDEX idx_berkas_status ON berkas_perkara(status_berkas);
CREATE INDEX idx_berkas_tahap ON berkas_perkara(posisi_tahap_id);
CREATE INDEX idx_tracking_berkas ON tracking_riwayat(id_berkas);
CREATE INDEX idx_tracking_user ON tracking_riwayat(user_bertanggung_jawab);
```

#### PHP Configuration

```ini
; php.ini recommendations
memory_limit = 256M
max_execution_time = 300
upload_max_filesize = 10M
post_max_size = 12M
```

## 📄 Lisensi

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📞 Support

For support and questions:

- Create an issue on GitHub
- Email: support@sipos-app.com
- Documentation: [Wiki](https://github.com/your-repo/sipos/wiki)

---

**SIPOS v1.0** - Sistem Informasi Pengelolaan Berkas Perkara
Built with CodeIgniter 3 & Bootstrap 5
