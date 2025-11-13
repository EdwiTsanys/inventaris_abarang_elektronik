# Cara Menggunakan Seeder

Jika Anda ingin mengisi database dengan data contoh, jalankan perintah berikut:

```bash
php artisan db:seed
```

Atau untuk menjalankan seeder spesifik:

```bash
php artisan db:seed --class=BarangSeeder
```

## Data Contoh yang Akan Ditambahkan

Seeder akan menambahkan 10 data barang elektronik:

1. **ELK001** - Laptop Dell XPS 13 (15 unit)
2. **ELK002** - iPhone 15 Pro Max (25 unit)
3. **ELK003** - iPad Pro 12.9 inch (10 unit)
4. **ELK004** - Monitor LG UltraWide 34 inch (8 unit)
5. **ELK005** - Keyboard Mechanical Logitech MX Keys (30 unit)
6. **ELK006** - Mouse Logitech MX Master 3S (35 unit)
7. **ELK007** - Printer HP LaserJet Pro (12 unit)
8. **ELK008** - Samsung Galaxy Tab S9 (18 unit)
9. **ELK009** - MacBook Pro 16 inch M3 Pro (8 unit)
10. **ELK010** - Webcam Logitech C920 HD Pro (22 unit)

## Reset Database dan Seed Ulang

Jika ingin reset database dan seed ulang:

```bash
php artisan migrate:fresh --seed
```

⚠️ **PERHATIAN**: Perintah ini akan menghapus semua data dan membuat ulang tabel!
