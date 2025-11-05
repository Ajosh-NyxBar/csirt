<?php

/**
 * Script untuk test email configuration
 * Jalankan dengan: php test-email.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "=================================\n";
echo "   TEST EMAIL CONFIGURATION     \n";
echo "=================================\n\n";

// Cek konfigurasi email
echo "Mail Driver: " . config('mail.default') . "\n";
echo "Mail Host: " . config('mail.mailers.smtp.host') . "\n";
echo "Mail Port: " . config('mail.mailers.smtp.port') . "\n";
echo "Mail Username: " . config('mail.mailers.smtp.username') . "\n";
echo "Mail From: " . config('mail.from.address') . "\n\n";

// Meminta input email tujuan
echo "Masukkan email tujuan untuk test: ";
$handle = fopen("php://stdin", "r");
$emailTujuan = trim(fgets($handle));

if (empty($emailTujuan) || !filter_var($emailTujuan, FILTER_VALIDATE_EMAIL)) {
    echo "❌ Email tidak valid!\n";
    exit(1);
}

echo "\n📧 Mengirim test email ke: $emailTujuan ...\n\n";

try {
    Mail::raw('Halo! Ini adalah test email dari sistem CSIRT Purwakarta. Jika Anda menerima email ini, berarti konfigurasi email sudah benar! ✅', function($message) use ($emailTujuan) {
        $message->to($emailTujuan)
                ->subject('🧪 Test Email - CSIRT Purwakarta')
                ->from(config('mail.from.address'), config('mail.from.name'));
    });
    
    echo "✅ Email berhasil dikirim!\n";
    echo "📬 Silakan cek inbox email $emailTujuan\n";
    echo "💡 Tip: Jika tidak ada di Inbox, cek folder Spam/Junk\n\n";
    
} catch (Exception $e) {
    echo "❌ GAGAL mengirim email!\n\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "💡 Troubleshooting:\n";
    echo "   1. Pastikan kredensial email di .env sudah benar\n";
    echo "   2. Jika pakai Gmail, pastikan menggunakan App Password\n";
    echo "   3. Pastikan 2-Step Verification aktif di Gmail\n";
    echo "   4. Jalankan: php artisan config:clear\n";
    echo "   5. Cek log: storage/logs/laravel.log\n\n";
}

echo "=================================\n";
