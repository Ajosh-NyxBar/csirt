<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DinasUserSeeder extends Seeder
{
    public function run()
    {
        // Membuat 3 user dinas untuk testing
        $users = [
            [
                'name' => 'Dinas Komunikasi',
                'username' => 'dinaskominfo',
                'email' => 'dinaskominfo@test.com',
                'password' => Hash::make('password123'),
                'is_admin' => false,
                'is_superadmin' => false,
                'admin_role_id' => null,
            ],
            [
                'name' => 'Dinas Pendidikan',
                'username' => 'dinaspendidikan',
                'email' => 'dinaspendidikan@test.com',
                'password' => Hash::make('password123'),
                'is_admin' => false,
                'is_superadmin' => false,
                'admin_role_id' => null,
            ],
            [
                'name' => 'Dinas Kesehatan',
                'username' => 'dinaskesehatan',
                'email' => 'dinaskesehatan@test.com',
                'password' => Hash::make('password123'),
                'is_admin' => false,
                'is_superadmin' => false,
                'admin_role_id' => null,
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }

        echo "Dinas users created successfully!\n";
        echo "Login credentials:\n";
        echo "- dinaskominfo@test.com / password123\n";
        echo "- dinaspendidikan@test.com / password123\n";
        echo "- dinaskesehatan@test.com / password123\n";
    }
}
