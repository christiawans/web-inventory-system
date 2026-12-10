<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator Sistem',
                'username' => 'admin',
                'email' => 'admin@fnb.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
            [
                'name' => 'Petugas Gudang Utama',
                'username' => 'gudang',
                'email' => 'gudang@fnb.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PETUGAS_GUDANG,
                'is_active' => true,
            ],
            [
                'name' => 'Staff Dapur & Produksi',
                'username' => 'staff',
                'email' => 'staff@fnb.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STAFF,
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
