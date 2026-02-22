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
        // User::factory(10)->create();

        User::factory()->create([
            'nis' => '123',
            'nama_anggota' => 'alvaro',
            'kelas' =>'x_Tel1',
            'jurusan' => 'rpl',
            'username' =>'moby',
            'password'=>'flower'
        ]);
    }
}
