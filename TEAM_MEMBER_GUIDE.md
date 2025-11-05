# 📋 Panduan Menambahkan Team Member

## Fitur Baru: Tim Kami di Halaman Profile

Sekarang Anda bisa menampilkan foto dan informasi anggota tim di halaman `/profil` dengan desain card yang menarik seperti referensi website West Java Youth Innovation.

## ✅ Yang Sudah Dilakukan

1. ✓ Menambahkan kolom `position` dan `description` ke tabel `image_properties`
2. ✓ Update model `ImageProperty` untuk mendukung field baru
3. ✓ Update form create/edit di dashboard untuk input data team member
4. ✓ Menambahkan section "Tim Kami" di halaman profil
5. ✓ Styling card dengan hover effect yang menarik

## 📝 Cara Menambahkan Anggota Tim

### 1. Masuk ke Dashboard Admin

Buka browser dan akses: `http://127.0.0.1:8000/csirt-login`

### 2. Buka Menu Image Properties

- Klik **System Configuration** di sidebar
- Pilih **Image Properties**
- Klik tombol **"Create a New Property"**

### 3. Isi Form Team Member

- **Name**: Nama lengkap anggota tim (contoh: `Riza Rahman`)
- **Property**: Pilih **"Team Member"**
- **Position / Jabatan**: Jabatan anggota (contoh: `Ketua Tim`)
- **Description**: Deskripsi singkat atau bio (opsional, contoh: `Memimpin tim dengan pengalaman 5 tahun di bidang keamanan siber`)
- **Image Property**: Upload foto anggota tim
  - Format: JPEG, PNG, JPG, GIF, SVG
  - Ukuran maksimal: 2MB
  - Rekomendasi: Foto portrait dengan rasio 3:4, ukuran minimal 600x800px

### 4. Simpan

Klik **"Create Property"**

## 🎨 Desain & Fitur Card

### Tampilan Card:
- **Gambar**: Foto anggota dengan height 300px
- **Hover Effect**: 
  - Card terangkat sedikit
  - Gambar membesar (zoom in)
  - Overlay muncul dengan nama dan jabatan
- **Informasi**: 
  - Nama (warna primary)
  - Jabatan (ukuran kecil, warna muted)
  - Deskripsi singkat (maksimal 80 karakter)

### Layout:
- Desktop (≥992px): 4 kolom per baris
- Tablet (768-991px): 2 kolom per baris
- Mobile (<768px): 1 kolom per baris

## 🔧 Edit/Hapus Anggota Tim

### Edit:
1. Buka **Image Properties**
2. Klik icon **Edit** (pensil kuning) pada anggota yang ingin diedit
3. Update informasi
4. Klik **"Update Property"**

### Hapus:
1. Buka **Image Properties**
2. Klik icon **Delete** (X merah) pada anggota yang ingin dihapus
3. Konfirmasi penghapusan

## 📍 Lokasi Section di Halaman Profil

Section "Tim Kami" akan muncul di halaman `/profil` setelah section **"Konstituen & Layanan"** dan sebelum **Call-to-Action (CTA)**.

Jika belum ada data team member, section ini **tidak akan muncul** (hidden).

## 💡 Tips

1. **Foto Profesional**: Gunakan foto dengan latar belakang yang konsisten
2. **Ukuran File**: Kompres foto agar loading cepat (idealnya < 500KB)
3. **Nama Jabatan**: Gunakan jabatan yang jelas dan konsisten
4. **Deskripsi**: Buat deskripsi singkat, padat, dan informatif
5. **Urutan**: Anggota akan ditampilkan berdasarkan urutan terbaru (latest) di database

## 🎯 Contoh Data Team Member

```
Name: Riza Rahman
Property: Team Member
Position: Ketua Tim
Description: Memimpin tim CSIRT dengan pengalaman 5 tahun di bidang keamanan siber dan infrastruktur TI
Image: [Upload foto portrait profesional]
```

```
Name: Ahmad Fauzi
Property: Team Member
Position: Sekretaris
Description: Mengelola dokumentasi dan koordinasi tim dengan latar belakang IT support
Image: [Upload foto portrait profesional]
```

## 🔍 Troubleshooting

### Section Tim Kami tidak muncul?
- Pastikan sudah ada data dengan `Property = "Team Member"`
- Clear cache browser (Ctrl + Shift + R)
- Cek di dashboard apakah data sudah tersimpan

### Gambar tidak muncul?
- Pastikan file gambar ter-upload dengan benar
- Cek folder `storage/app/public/image-property`
- Jalankan: `php artisan storage:link` (jika belum)

### Layout berantakan?
- Clear cache: `php artisan cache:clear`
- Clear view cache: `php artisan view:clear`
- Refresh halaman dengan hard reload (Ctrl + Shift + R)

## 📊 Database Schema

Tabel `image_properties` sekarang memiliki field:
- `id` - Primary key
- `property` - Jenis property (Logo, Banner, **Team**)
- `name` - Nama (untuk team: nama anggota)
- `slug` - URL-friendly name
- `position` - Jabatan anggota (**nullable**)
- `description` - Deskripsi/bio (**nullable**)
- `image` - Path file gambar
- `created_at` - Waktu dibuat
- `updated_at` - Waktu diupdate

---

**Update terakhir:** 29 Oktober 2025
**Developer:** GitHub Copilot + Tim Development CSIRT
