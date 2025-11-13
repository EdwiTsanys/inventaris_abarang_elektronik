<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah sudah ada user
        if (User::count() == 0) {
            User::create([
                'name' => 'Staf Gudang',
                'email' => 'staf@gudang.com',
                'password' => Hash::make('password123'),
            ]);

            $this->command->info('User default berhasil dibuat!');
            $this->command->info('Email: staf@gudang.com');
            $this->command->info('Password: password123');
        } else {
            $this->command->warn('User sudah ada, skip seeding user.');
        }
    }
}
