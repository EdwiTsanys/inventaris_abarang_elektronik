# Sistem Gudang Elektronik - Laravel CRUD

Aplikasi web sederhana untuk pengelolaan barang elektronik gudang menggunakan framework Laravel.

## Fitur

✅ **CREATE** - Tambah barang elektronik baru
✅ **READ** - Tampilkan daftar dan detail barang
✅ **UPDATE** - Edit data barang
✅ **DELETE** - Hapus data barang

## Informasi Barang

Setiap barang memiliki informasi berikut:
- Kode Barang (unique)
- Nama Barang
- Kategori (Laptop, Smartphone, Tablet, Monitor, Keyboard, Mouse, Printer, Aksesoris, Lainnya)
- Jumlah
- Deskripsi (opsional)

## Teknologi

- **Framework**: Laravel 12.x
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Bootstrap Icons
- **Server**: PHP Built-in Server

## Instalasi

### 1. Prasyarat
- PHP >= 8.2
- Composer
- MySQL (XAMPP)

### 2. Konfigurasi Database

Pastikan database `gudang_elektronik` sudah dibuat. Jika belum, buat dengan perintah:

```bash
C:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE gudang_elektronik;"
```

### 3. Konfigurasi Environment

File `.env` sudah dikonfigurasi dengan:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gudang_elektronik
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migration

```bash
php artisan migrate
```

### 5. Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://127.0.0.1:8000**

## Struktur Database

### Tabel: `barang`

| Kolom         | Tipe           | Keterangan           |
|---------------|----------------|----------------------|
| id            | bigint         | Primary Key          |
| kode_barang   | varchar(255)   | Unique, Kode barang  |
| nama_barang   | varchar(255)   | Nama barang          |
| kategori      | varchar(255)   | Kategori barang      |
| jumlah        | int            | Jumlah stok          |
| deskripsi     | text           | Deskripsi (nullable) |
| created_at    | timestamp      | Tanggal dibuat       |
| updated_at    | timestamp      | Tanggal diupdate     |

## Route List

| Method | URI              | Action                        |
|--------|------------------|-------------------------------|
| GET    | /                | Redirect ke barang.index      |
| GET    | /barang          | BarangController@index        |
| GET    | /barang/create   | BarangController@create       |
| POST   | /barang          | BarangController@store        |
| GET    | /barang/{id}     | BarangController@show         |
| GET    | /barang/{id}/edit| BarangController@edit         |
| PUT    | /barang/{id}     | BarangController@update       |
| DELETE | /barang/{id}     | BarangController@destroy      |

## Cara Penggunaan

### 1. Melihat Daftar Barang
- Buka browser dan akses `http://127.0.0.1:8000`
- Anda akan melihat daftar semua barang elektronik

### 2. Menambah Barang Baru
- Klik tombol "Tambah Barang" atau navigasi ke menu "Tambah Barang"
- Isi formulir dengan data barang
- Klik "Simpan"

### 3. Melihat Detail Barang
- Di halaman daftar barang, klik icon mata (👁️) pada barang yang ingin dilihat
- Detail lengkap barang akan ditampilkan

### 4. Mengedit Barang
- Di halaman daftar barang, klik icon pensil (✏️) pada barang yang ingin diedit
- Update data yang diperlukan
- Klik "Update"

### 5. Menghapus Barang
- Di halaman daftar barang, klik icon tempat sampah (🗑️) pada barang yang ingin dihapus
- Konfirmasi penghapusan
- Data akan dihapus

## Screenshot Fitur

### Halaman Utama (Daftar Barang)
- Menampilkan tabel dengan semua data barang
- Tombol aksi: Lihat, Edit, Hapus

### Halaman Tambah Barang
- Form input untuk menambah barang baru
- Validasi input

### Halaman Edit Barang
- Form yang sudah terisi dengan data barang
- Update data existing

### Halaman Detail Barang
- Menampilkan informasi lengkap barang
- Aksi Edit dan Hapus

## Validasi

Aplikasi memiliki validasi untuk:
- ✅ Kode barang harus unique
- ✅ Semua field wajib diisi (kecuali deskripsi)
- ✅ Jumlah harus berupa angka dan minimal 0
- ✅ Kategori harus dipilih dari dropdown

## Notifikasi

Aplikasi menampilkan notifikasi untuk:
- ✅ Sukses menambah barang
- ✅ Sukses mengupdate barang
- ✅ Sukses menghapus barang
- ❌ Error validasi

## Keamanan

- CSRF Protection pada semua form
- Mass Assignment Protection dengan `$fillable`
- SQL Injection Prevention dengan Eloquent ORM

## Author

Dibuat menggunakan Laravel Framework

## Lisensi

Open Source - Bebas digunakan untuk pembelajaran

---

**Selamat menggunakan Sistem Gudang Elektronik!** 🎉
