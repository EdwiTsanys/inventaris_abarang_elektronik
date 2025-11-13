<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangData = [
            [
                'kode_barang' => 'ELK001',
                'nama_barang' => 'Laptop Dell XPS 13',
                'kategori' => 'Laptop',
                'jumlah' => 15,
                'deskripsi' => 'Laptop premium dengan layar 13 inch, Intel Core i7, RAM 16GB, SSD 512GB'
            ],
            [
                'kode_barang' => 'ELK002',
                'nama_barang' => 'iPhone 15 Pro Max',
                'kategori' => 'Smartphone',
                'jumlah' => 25,
                'deskripsi' => 'Smartphone flagship Apple dengan chip A17 Pro, kamera 48MP'
            ],
            [
                'kode_barang' => 'ELK003',
                'nama_barang' => 'iPad Pro 12.9 inch',
                'kategori' => 'Tablet',
                'jumlah' => 10,
                'deskripsi' => 'Tablet profesional dengan Apple M2 chip, layar Liquid Retina XDR'
            ],
            [
                'kode_barang' => 'ELK004',
                'nama_barang' => 'Monitor LG UltraWide 34 inch',
                'kategori' => 'Monitor',
                'jumlah' => 8,
                'deskripsi' => 'Monitor ultrawide 34 inch dengan resolusi QHD (3440x1440)'
            ],
            [
                'kode_barang' => 'ELK005',
                'nama_barang' => 'Keyboard Mechanical Logitech MX Keys',
                'kategori' => 'Keyboard',
                'jumlah' => 30,
                'deskripsi' => 'Keyboard mechanical wireless dengan backlight'
            ],
            [
                'kode_barang' => 'ELK006',
                'nama_barang' => 'Mouse Logitech MX Master 3S',
                'kategori' => 'Mouse',
                'jumlah' => 35,
                'deskripsi' => 'Mouse ergonomis wireless untuk produktivitas maksimal'
            ],
            [
                'kode_barang' => 'ELK007',
                'nama_barang' => 'Printer HP LaserJet Pro',
                'kategori' => 'Printer',
                'jumlah' => 12,
                'deskripsi' => 'Printer laser monokrom dengan kecepatan cetak 40ppm'
            ],
            [
                'kode_barang' => 'ELK008',
                'nama_barang' => 'Samsung Galaxy Tab S9',
                'kategori' => 'Tablet',
                'jumlah' => 18,
                'deskripsi' => 'Tablet Android premium dengan S-Pen dan layar AMOLED 11 inch'
            ],
            [
                'kode_barang' => 'ELK009',
                'nama_barang' => 'MacBook Pro 16 inch M3 Pro',
                'kategori' => 'Laptop',
                'jumlah' => 8,
                'deskripsi' => 'Laptop profesional dengan chip M3 Pro, RAM 32GB, SSD 1TB'
            ],
            [
                'kode_barang' => 'ELK010',
                'nama_barang' => 'Webcam Logitech C920 HD Pro',
                'kategori' => 'Aksesoris',
                'jumlah' => 22,
                'deskripsi' => 'Webcam Full HD 1080p untuk video conference'
            ],
        ];

        foreach ($barangData as $barang) {
            Barang::create($barang);
        }
    }
}
