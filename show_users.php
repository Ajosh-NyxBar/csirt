<?php

require_once 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get all users
$users = \App\Models\User::select('id', 'name', 'username', 'email', 'is_admin', 'is_superadmin', 'created_at')->orderBy('id')->get();

echo "=== DAFTAR USERS DI DATABASE ===\n\n";
echo sprintf("%-3s %-25s %-15s %-35s %-8s %-12s %s\n", 
    'ID', 'NAMA', 'USERNAME', 'EMAIL', 'ADMIN', 'SUPERADMIN', 'CREATED_AT');
echo str_repeat('-', 120) . "\n";

foreach ($users as $user) {
    echo sprintf("%-3s %-25s %-15s %-35s %-8s %-12s %s\n",
        $user->id,
        substr($user->name, 0, 24),
        substr($user->username, 0, 14),
        substr($user->email, 0, 34),
        $user->is_admin ? 'Ya' : 'Tidak',
        $user->is_superadmin ? 'Ya' : 'Tidak',
        $user->created_at->format('Y-m-d H:i')
    );
}

echo "\nTotal users: " . $users->count() . "\n";
echo "Admin users: " . $users->where('is_admin', 1)->count() . "\n";
echo "Super admin users: " . $users->where('is_superadmin', 1)->count() . "\n";
