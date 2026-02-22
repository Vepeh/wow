<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class adminperpus extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nis' => '0000000',
            'nama_anggota' => 'Admin Perpus',
            'kelas' => 'x_tel1',
            'jurusan' => 'rpl',
            'role' => 'admin',
            'username' => 'alex',
            'password' => bcrypt('123'),
        ]);
    }
}
