<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tapchi.vn'],
            [
                'name' => 'Quản trị viên',
                'password' => env('ADMIN_PASSWORD', 'Admin@123'), // cast "hashed" sẽ tự băm
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
