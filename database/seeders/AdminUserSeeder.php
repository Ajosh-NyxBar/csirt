<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Membuat Super Admin
        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'admin@purwakartakab.go.id',
            'password' => Hash::make('admin123'),
            'is_admin' => 1,
            'is_superadmin' => 1,
            'email_verified_at' => now(),
        ]);

        // Membuat Admin biasa
        User::create([
            'name' => 'Admin CSIRT',
            'username' => 'admin',
            'email' => 'csirt@purwakartakab.go.id',
            'password' => Hash::make('csirt123'),
            'is_admin' => 1,
            'is_superadmin' => 0,
            'email_verified_at' => now(),
        ]);

        echo "Admin users created successfully!\n";
        echo "Super Admin - Email: admin@purwakartakab.go.id, Password: admin123\n";
        echo "Admin CSIRT - Email: csirt@purwakartakab.go.id, Password: csirt123\n";
    }
}
