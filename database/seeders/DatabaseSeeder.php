<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CampusFind',
            'username' => 'admin',
            'nim' => null,
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name' => 'Mahasiswa Demo',
            'username' => 'mahasiswa',
            'nim' => '108052530010',
            'role' => 'mahasiswa',
            'password' => Hash::make('mahasiswa123'),
        ]);

        $categories = [
            'Dompet & Kartu',
            'Elektronik',
            'Kunci',
            'Dokumen Penting',
            'Tumbler & Botol',
            'Lainnya',
        ];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}
