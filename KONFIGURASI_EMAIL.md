# 📧 Panduan Konfigurasi Email

## Masalah yang Ditemukan
Email tidak masuk karena menggunakan `MAIL_MAILER=log` yang hanya menyimpan email ke log file, bukan mengirim email sungguhan.

## ✅ Solusi

### Opsi 1: Gunakan Gmail (Recommended untuk Development)

1. **Edit file `.env`** - Sudah saya update dengan konfigurasi berikut:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=your-email@gmail.com
   MAIL_PASSWORD=your-app-password
   MAIL_ENCRYPTION=tls
   ```

2. **Dapatkan App Password dari Gmail:**
   - Buka https://myaccount.google.com/security
   - Aktifkan **2-Step Verification** (jika belum aktif)
   - Klik **App passwords** (https://myaccount.google.com/apppasswords)
   - Pilih **Mail** dan **Other (Custom name)**
   - Beri nama: "CSIRT Laravel App"
   - Copy password yang dihasilkan (16 karakter tanpa spasi)

3. **Update `.env` dengan credentials Anda:**
   ```env
   MAIL_USERNAME=emailanda@gmail.com
   MAIL_PASSWORD=abcdefghijklmnop  # 16 karakter TANPA SPASI! Hapus semua spasi dari App Password Gmail
   ```
   
   ⚠️ **PENTING:** App Password Gmail ditampilkan dengan spasi (contoh: `abcd efgh ijkl mnop`), tapi saat dimasukkan ke `.env` **HARUS TANPA SPASI** menjadi `abcdefghijklmnop`

4. **Clear cache konfigurasi:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

### Opsi 2: Gunakan Mailtrap (untuk Testing)

1. **Daftar di Mailtrap:**
   - Buka https://mailtrap.io
   - Daftar akun gratis
   - Buat inbox baru

2. **Update `.env`:**
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your-mailtrap-username
   MAIL_PASSWORD=your-mailtrap-password
   MAIL_ENCRYPTION=tls
   ```

3. **Clear cache:**
   ```bash
   php artisan config:clear
   ```

### Opsi 3: Gunakan SMTP Server Kantor

Jika kantor/instansi Anda punya SMTP server sendiri:

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.purwakartakab.go.id  # Ganti dengan SMTP server Anda
MAIL_PORT=587                        # Port SMTP (bisa 587, 465, atau 25)
MAIL_USERNAME=csirt@purwakartakab.go.id
MAIL_PASSWORD=password-email-csirt
MAIL_ENCRYPTION=tls                  # atau 'ssl' tergantung konfigurasi server
```

## 🧪 Testing Email

Setelah konfigurasi, test dengan membuat laporan baru atau jalankan:

```bash
php artisan tinker
```

Lalu jalankan:
```php
Mail::raw('Test email dari CSIRT', function($msg) {
    $msg->to('email-tujuan@gmail.com')->subject('Test Email');
});
```

## 📝 Catatan Penting

1. **Jangan commit file `.env`** - File ini berisi credential sensitif
2. **Untuk production**, gunakan SMTP server yang reliable (bukan Gmail)
3. **Gmail** membatasi 500 email/hari untuk akun gratis
4. **Mailtrap** bagus untuk testing, email tidak benar-benar terkirim tapi bisa dilihat di inbox Mailtrap
5. Setelah mengubah `.env`, selalu jalankan `php artisan config:clear`

## 🔍 Troubleshooting

### Email masih tidak terkirim?

1. **Cek log error:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Pastikan kredensial benar:**
   - Username harus email lengkap (bukan hanya nama)
   - Password harus App Password (bukan password login Gmail)

3. **Cek firewall/antivirus:**
   - Port 587 atau 465 harus terbuka
   
4. **Test koneksi SMTP:**
   ```bash
   telnet smtp.gmail.com 587
   ```

### Error "Authentication failed"?
- Pastikan menggunakan App Password, bukan password Gmail biasa
- Pastikan 2-Step Verification sudah aktif di akun Gmail

### Error "Connection timeout"?
- Cek koneksi internet
- Cek firewall tidak memblokir port SMTP
- Coba ganti port (587 → 465 atau sebaliknya)

## 📊 Monitoring

Email yang terkirim bisa dilihat di:
- **Log file:** `storage/logs/laravel.log`
- **Gmail Sent:** Jika menggunakan Gmail
- **Mailtrap Inbox:** Jika menggunakan Mailtrap

---

**Update terakhir:** 29 Oktober 2025
