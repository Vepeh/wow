<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class usertest extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         User::create([
            'nis' => '123',
            'nama_anggota' => 'alvaro',
            'kelas' =>'x_tel1',
            'jurusan' => 'rpl',
            'username' =>'moby',
            'password'=>'flower'
        ]);
    }
}
