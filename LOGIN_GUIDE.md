# Panduan Login & Registrasi - Sistem Gudang Elektronik

## 🔐 Fitur Autentikasi

Sistem Gudang Elektronik sekarang dilengkapi dengan fitur login dan registrasi untuk keamanan data.

### ⚠️ Pembatasan Akses
- **Hanya 1 akun staf gudang** yang dapat didaftarkan
- Setelah ada 1 user, form registrasi akan ditutup otomatis
- Semua halaman CRUD memerlukan login terlebih dahulu

---

## 👤 Akun Default

Jika Anda menjalankan `php artisan migrate:fresh --seed`, akun berikut sudah dibuat:

```
Email    : staf@gudang.com
Password : password123
```

---

## 📝 Cara Registrasi (Jika Belum Ada User)

### Langkah 1: Akses Halaman Registrasi
- Buka browser: `http://127.0.0.1:8000/register`
- Atau klik tombol "Daftar Sekarang" di halaman login

### Langkah 2: Isi Form Registrasi
- **Nama Lengkap**: Masukkan nama lengkap staf gudang
- **Email**: Masukkan email valid (akan digunakan untuk login)
- **Password**: Minimal 6 karakter
- **Konfirmasi Password**: Ulangi password yang sama

### Langkah 3: Submit
- Klik tombol "Daftar Sekarang"
- Anda akan otomatis login dan diarahkan ke halaman data barang

### Catatan Registrasi:
- ✅ Registrasi hanya dapat dilakukan 1 kali
- ✅ Setelah ada user, halaman registrasi akan menolak akses
- ✅ Email harus unique (tidak boleh sama)
- ✅ Password akan di-hash untuk keamanan

---

## 🔑 Cara Login

### Langkah 1: Akses Halaman Login
- Buka browser: `http://127.0.0.1:8000/login`
- Atau akses `http://127.0.0.1:8000` (akan redirect ke login)

### Langkah 2: Masukkan Kredensial
- **Email**: Email yang sudah didaftarkan
- **Password**: Password akun

### Langkah 3: Opsi Remember Me (Opsional)
- Centang "Ingat saya" jika ingin tetap login

### Langkah 4: Klik Login
- Klik tombol "Login"
- Jika berhasil, akan diarahkan ke halaman data barang

### Pesan Error Login:
- ❌ "Email atau password salah" - Kredensial tidak cocok
- ❌ "Email wajib diisi" - Field email kosong
- ❌ "Password wajib diisi" - Field password kosong

---

## 🚪 Cara Logout

### Dari Navbar:
1. Klik nama user di navbar (pojok kanan atas)
2. Klik menu dropdown
3. Pilih "Logout"
4. Anda akan keluar dan diarahkan ke halaman login

### Otomatis:
- Session akan otomatis expire setelah waktu tertentu
- Browser ditutup (jika tidak centang "Ingat saya")

---

## 🔒 Proteksi Halaman

Semua halaman CRUD dilindungi dengan middleware `auth`:

| Halaman              | Akses           |
|---------------------|-----------------|
| /login              | Guest only      |
| /register           | Guest only      |
| /barang             | Login required  |
| /barang/create      | Login required  |
| /barang/{id}        | Login required  |
| /barang/{id}/edit   | Login required  |

**Guest only**: Hanya bisa diakses jika belum login  
**Login required**: Harus login terlebih dahulu

---

## 🛡️ Fitur Keamanan

### 1. Password Hashing
- Password di-hash menggunakan bcrypt
- Password asli tidak disimpan di database

### 2. CSRF Protection
- Semua form dilindungi token CSRF
- Mencegah serangan Cross-Site Request Forgery

### 3. Session Management
- Session otomatis regenerate setelah login
- Session invalidate setelah logout

### 4. Validasi Input
- Validasi email format
- Validasi password minimal 6 karakter
- Validasi konfirmasi password harus cocok

### 5. Middleware Protection
- Route dilindungi middleware `auth` dan `guest`
- Redirect otomatis jika akses tidak sah

---

## 📊 Informasi User di Navbar

Setelah login, navbar akan menampilkan:
- ✅ Nama user yang sedang login
- ✅ Email user (di dropdown menu)
- ✅ Tombol logout

---

## 🔄 Alur Kerja Sistem

```
1. User belum terdaftar
   └─> Akses /register
       └─> Isi form registrasi
           └─> Submit
               └─> Auto login
                   └─> Redirect ke /barang

2. User sudah terdaftar
   └─> Akses /login
       └─> Masukkan email & password
           └─> Submit
               └─> Validasi kredensial
                   ├─> Berhasil: Redirect ke /barang
                   └─> Gagal: Tampilkan pesan error

3. Akses halaman CRUD
   └─> Cek login status
       ├─> Sudah login: Tampilkan halaman
       └─> Belum login: Redirect ke /login

4. Logout
   └─> Klik tombol logout
       └─> Session dihapus
           └─> Redirect ke /login
```

---

## 🧪 Testing Login

### Test Case 1: Login dengan Akun Default
```
Email: staf@gudang.com
Password: password123
Expected: Login berhasil
```

### Test Case 2: Login dengan Password Salah
```
Email: staf@gudang.com
Password: wrongpassword
Expected: Error "Email atau password salah"
```

### Test Case 3: Akses CRUD tanpa Login
```
URL: http://127.0.0.1:8000/barang
Expected: Redirect ke /login
```

### Test Case 4: Registrasi Kedua Kali
```
Expected: Redirect ke /login dengan pesan error
```

---

## 💡 Tips & Troubleshooting

### Lupa Password?
Saat ini sistem belum ada fitur reset password. Solusi:
1. Akses database secara manual
2. Update password dengan hash baru
3. Atau jalankan `php artisan migrate:fresh --seed` untuk reset

### Tidak Bisa Login?
1. Pastikan email dan password benar
2. Cek apakah user sudah terdaftar di database
3. Clear browser cache dan cookies
4. Periksa console browser untuk error

### Registrasi Ditolak?
- Pastikan belum ada user di database
- Jalankan `php artisan migrate:fresh` untuk reset database

---

## 📝 Command Berguna

```bash
# Reset database dan buat user default
php artisan migrate:fresh --seed

# Jalankan hanya seeder user
php artisan db:seed --class=UserSeeder

# Clear session
php artisan cache:clear

# Clear config
php artisan config:clear
```

---

## 🎯 Kesimpulan

Sistem sekarang memiliki:
- ✅ Halaman login yang aman
- ✅ Halaman registrasi (terbatas 1 user)
- ✅ Proteksi semua halaman CRUD
- ✅ Session management
- ✅ Logout functionality
- ✅ User info di navbar
- ✅ Validasi input
- ✅ Password hashing

**Selamat menggunakan sistem yang lebih aman!** 🔐
