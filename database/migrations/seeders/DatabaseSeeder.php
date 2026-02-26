<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
  public function run(): void
{
    \App\Models\User::create([
        'username' => 'admin',
        'password' => bcrypt('123'),
        'role' => 'admin',
        'status_anggota' => true
    ]);

    \App\Models\User::create([
        'username' => 'siswa1',
        'password' => bcrypt('123'),
        'role' => 'siswa',
        'status_anggota' => false // Coba login ini dulu untuk lihat halaman pending
    ]);
}
}
