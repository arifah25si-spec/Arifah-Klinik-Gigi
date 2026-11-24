<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@klinik.test'],
            [
                'name'     => 'Admin',
                'password' => 'password123', // otomatis di-hash oleh model
                'role'     => 'admin',
            ]
        );
    }
}
