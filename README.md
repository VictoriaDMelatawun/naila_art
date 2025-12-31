# Nail Art Studio - Website dengan Autentikasi

Website booking layanan nail art dengan sistem autentikasi lengkap yang terhubung ke database MySQL.

## Fitur

- ✅ **Autentikasi**: Login, Register, Logout
- ✅ **Proteksi Halaman**: Redirect otomatis jika belum login
- ✅ **Manajemen Layanan**: Tampil daftar layanan dari database
- ✅ **Sistem Booking**: Buat booking dengan validasi waktu
- ✅ **Riwayat Booking**: Lihat semua booking user
- ✅ **Profil User**: Informasi akun dan statistik booking

## Struktur Database

Database: `db_nailart`

### Tabel:
1. **users** - Data pengguna dan autentikasi
2. **services** - Daftar layanan nail art
3. **bookings** - Data booking/pemesanan

## Setup & Instalasi

### 1. Persiapan Database
```sql
-- Jalankan script SQL ini di MySQL
mysql -u root -p < setup_database.sql
```

### 2. Konfigurasi Database
Edit file `config/database.php`:
```php
private $host = 'localhost';
private $db_name = 'db_nailart';
private $username = 'root';     // Sesuaikan username MySQL
private $password = '';         // Sesuaikan password MySQL
```

### 3. Setup Web Server
- **XAMPP/WAMP**: Copy folder ke `htdocs/`
- **Apache**: Pastikan mod_rewrite aktif
- **PHP**: Minimal versi 7.4

### 4. Akses Website
```
http://localhost/nail-art-studio/
```

## Akun Testing

Email: `bunga@example.com`  
Password: `password123`

Email: `sari@example.com`  
Password: `password123`

## API Endpoints

### Autentikasi
- `POST login.php` - Login user
- `POST register.php` - Daftar user baru
- `POST logout.php` - Logout user
- `GET check_auth.php` - Cek status login

### Layanan & Booking
- `GET get_services.php` - Daftar layanan
- `POST bookings.php` - Buat booking baru
- `GET bookings.php` - Riwayat booking user

## Keamanan

- ✅ Password di-hash dengan `password_hash()`
- ✅ Session-based authentication
- ✅ SQL injection protection (PDO prepared statements)
- ✅ Input validation
- ✅ CORS headers

## Troubleshooting

### Error "Connection error"
- Pastikan MySQL service berjalan
- Cek username/password di `config/database.php`
- Pastikan database `db_nailart` sudah dibuat

### Error 404 pada API
- Pastikan mod_rewrite Apache aktif
- Cek file `.htaccess` ada di root folder

### Session tidak tersimpan
- Pastikan PHP session bisa menulis ke disk
- Cek permission folder temp PHP

## Pengembangan Lanjutan

Fitur yang bisa ditambahkan:
- Admin panel untuk kelola booking
- Email notification
- Payment gateway
- Upload foto hasil nail art
- Rating & review system