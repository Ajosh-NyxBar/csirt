<?php

namespace Database\Seeders;

use App\Models\AdminRole;
use Illuminate\Database\Seeder;

class AdminRoleSeeder extends Seeder
{
    public function run()
    {
        // Delete existing admin roles to prevent duplicates
        AdminRole::truncate();
        
        $roles = [
            [
                'name' => 'jaringan',
                'display_name' => 'Admin Jaringan',
                'description' => 'Menangani laporan terkait masalah jaringan dan infrastruktur',
                'color' => '#28a745',
                'icon' => 'fas fa-network-wired'
            ],
            [
                'name' => 'cyber',
                'display_name' => 'Admin Keamanan Siber', 
                'description' => 'Menangani laporan terkait keamanan siber dan ancaman digital',
                'color' => '#dc3545',
                'icon' => 'fas fa-shield-alt'
            ],
            [
                'name' => 'aplikasi',
                'display_name' => 'Admin Aplikasi',
                'description' => 'Menangani laporan terkait aplikasi dan sistem software',
                'color' => '#007bff',
                'icon' => 'fas fa-desktop'
            ]
        ];

        foreach ($roles as $role) {
            AdminRole::create($role);
        }

        echo "Admin roles created successfully!\n";
    }
}