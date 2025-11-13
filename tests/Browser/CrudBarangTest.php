<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use PHPUnit\Framework\Attributes\Test;

class CrudBarangTest extends DuskTestCase
{
    use DatabaseMigrations;

    /**
     * Setup untuk membuat user sebelum test
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Buat user untuk testing
        User::create([
            'name' => 'Staf Gudang',
            'email' => 'staf@gudang.com',
            'password' => bcrypt('password123'),
        ]);
    }

    #[Test]
    public function staf_can_login()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 5)
                ->type('email', 'staf@gudang.com')
                ->type('password', 'password123')
                ->press('button[type="submit"]')
                ->waitForLocation('/barang', 10)
                ->pause(500)
                ->assertPathIs('/barang');
        });
    }

    #[Test]
    public function can_create_barang()
    {
        $kodeBarang = 'TEST' . time();

        $this->browse(function (Browser $browser) use ($kodeBarang) {
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 5)
                ->type('email', 'staf@gudang.com')
                ->type('password', 'password123')
                ->press('button[type="submit"]')
                ->waitForLocation('/barang', 10)
                ->pause(500)

                ->visit('/barang/create')
                ->waitFor('input[name="kode_barang"]', 5)
                ->type('kode_barang', $kodeBarang)
                ->type('nama_barang', 'Laptop Test Dusk')
                ->select('kategori', 'Laptop')
                ->type('jumlah', '10')
                ->type('deskripsi', 'Laptop untuk testing')
                ->press('Simpan')
                ->waitForLocation('/barang', 10)
                ->pause(500)
                ->assertSee('Barang berhasil ditambahkan!')
                ->assertSee($kodeBarang);
        });
    }

    #[Test]
    public function barang_appears_in_list()
    {
        $barang = Barang::create([
            'kode_barang' => 'LIST001',
            'nama_barang' => 'Mouse Test List',
            'kategori' => 'Mouse',
            'jumlah' => 15,
        ]);

        $this->browse(function (Browser $browser) use ($barang) {
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 5)
                ->type('email', 'staf@gudang.com')
                ->type('password', 'password123')
                ->press('button[type="submit"]')
                ->waitForLocation('/barang', 10)
                ->pause(500)
                ->assertSee($barang->kode_barang)
                ->assertSee($barang->nama_barang);
        });
    }

    #[Test]
    public function can_update_barang()
    {
        $barang = Barang::create([
            'kode_barang' => 'UPDATE001',
            'nama_barang' => 'Printer Before Update',
            'kategori' => 'Printer',
            'jumlah' => 5,
        ]);

        $this->browse(function (Browser $browser) use ($barang) {
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 5)
                ->type('email', 'staf@gudang.com')
                ->type('password', 'password123')
                ->press('button[type="submit"]')
                ->waitForLocation('/barang', 10)
                ->pause(500)

                ->visit('/barang/' . $barang->id . '/edit')
                ->waitFor('input[name="nama_barang"]', 5)
                ->clear('nama_barang')
                ->type('nama_barang', 'Printer After Update')
                ->clear('jumlah')
                ->type('jumlah', '20')
                ->press('Update')
                ->waitForLocation('/barang', 10)
                ->pause(500)
                ->assertSee('Barang berhasil diupdate!')
                ->assertSee('Printer After Update');
        });
    }

    #[Test]
    public function can_delete_barang()
    {
        $barang = Barang::create([
            'kode_barang' => 'DELETE001',
            'nama_barang' => 'Monitor To Delete',
            'kategori' => 'Monitor',
            'jumlah' => 3,
        ]);

        $this->browse(function (Browser $browser) use ($barang) {
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 5)
                ->type('email', 'staf@gudang.com')
                ->type('password', 'password123')
                ->press('button[type="submit"]')
                ->waitForLocation('/barang', 10)
                ->pause(500)
                ->assertSee($barang->nama_barang);

            // Klik tombol delete menggunakan JavaScript
            $browser->script([
                "(function(){ 
                    var name = '" . addslashes($barang->nama_barang) . "'; 
                    var rows = document.querySelectorAll('tbody tr'); 
                    for(var i=0; i<rows.length; i++){ 
                        if(rows[i].innerText.indexOf(name) !== -1){ 
                            var f = rows[i].querySelector('form[method=\"POST\"]'); 
                            if(f){ 
                                f.submit(); 
                                return; 
                            } 
                        } 
                    } 
                })();"
            ]);

            $browser->waitForText('Barang berhasil dihapus!', 10)
                ->assertSee('Barang berhasil dihapus!');
        });
    }
}
