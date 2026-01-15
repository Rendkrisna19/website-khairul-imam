<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Buat Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@khairulimam.sch.id',
            'password' => Hash::make('admin123'), // Ganti password sesuai keinginan
            'role' => 'admin',
        ]);

       
    }
}