<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            [
                'nama' => 'Razita Kafia Laiyina',
                'nim' => 'G.231.24.0001',
                'prodi' => 'Teknologi Informasi',
                'email' => 'razita@gmail.com',
                'nohp' => '081234567890',
                'foto' => 'razita.jpg',
            ],
            [
                'nama' => 'Alya Putri',
                'nim' => 'G.231.24.0002',
                'prodi' => 'Teknologi Informasi',
                'email' => 'alya@gmail.com',
                'nohp' => '081234567891',
                'foto' => 'alya.jpg',
            ],
            [
                'nama' => 'Nadia Safitri',
                'nim' => 'G.231.24.0003',
                'prodi' => 'Teknologi Informasi',
                'email' => 'nadia@gmail.com',
                'nohp' => '081234567892',
                'foto' => 'nadia.jpg',
            ],
        ]);
    }
}