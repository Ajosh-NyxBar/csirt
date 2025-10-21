# SOP PENGADUAN INSIDEN SIBER, JARINGAN, DAN APLIKASI
## PurwakartaKab-CSIRT

---

**Dokumen:** Standard Operating Procedure (SOP)  
**Versi:** 1.0  
**Tanggal:** 09 Oktober 2025  
**Disetujui oleh:** Tim PurwakartaKab-CSIRT  
**Berlaku untuk:** Seluruh OPD Kabupaten Purwakarta  

---

## 1. TUJUAN

SOP ini bertujuan untuk:
- Memberikan panduan standar dalam melaporkan insiden keamanan siber
- Memastikan penanganan insiden yang cepat dan tepat
- Menjaga konsistensi proses pelaporan di seluruh OPD
- Meningkatkan responsivitas tim CSIRT dalam menangani insiden

## 2. RUANG LINGKUP

SOP ini mencakup:
- Prosedur pelaporan insiden siber
- Prosedur pelaporan gangguan jaringan
- Prosedur pelaporan masalah aplikasi
- Klasifikasi tingkat urgensi insiden
- Mekanisme eskalasi dan tindak lanjut

## 3. DEFINISI

### 3.1 Insiden Siber
Kejadian yang dapat mengganggu, menurunkan, atau mengancam keamanan sistem informasi, meliputi:
- Serangan malware/virus
- Peretasan sistem (hacking)
- Phishing dan social engineering
- Kebocoran data
- Defacement website
- DDoS (Distributed Denial of Service)

### 3.2 Gangguan Jaringan
Masalah pada infrastruktur jaringan yang mempengaruhi konektivitas, meliputi:
- Putusnya koneksi internet
- Lambatnya akses jaringan
- Gangguan pada perangkat jaringan (switch, router, access point)
- Masalah konfigurasi jaringan

### 3.3 Masalah Aplikasi
Gangguan pada aplikasi/sistem yang digunakan OPD, meliputi:
- Error pada aplikasi
- Aplikasi tidak dapat diakses
- Bug atau kerentanan aplikasi
- Masalah performa aplikasi

## 4. TINGKAT URGENSI INSIDEN

### 4.1 CRITICAL (Kritis)
- **Waktu Respons:** Maksimal 1 jam
- **Kriteria:**
  - Serangan aktif sedang berlangsung
  - Kebocoran data sensitif
  - Sistem vital tidak dapat diakses
  - Defacement website utama
  
### 4.2 HIGH (Tinggi)
- **Waktu Respons:** Maksimal 4 jam
- **Kriteria:**
  - Potensi ancaman keamanan tinggi
  - Gangguan pada sistem penting
  - Indikasi aktivitas mencurigakan

### 4.3 MEDIUM (Sedang)
- **Waktu Respons:** Maksimal 8 jam
- **Kriteria:**
  - Masalah aplikasi yang mengganggu operasional
  - Gangguan jaringan parsial
  - Keluhan performa sistem

### 4.4 LOW (Rendah)
- **Waktu Respons:** Maksimal 24 jam
- **Kriteria:**
  - Permintaan informasi
  - Masalah minor pada aplikasi
  - Konsultasi keamanan

## 5. PROSEDUR PELAPORAN INSIDEN

### 5.1 Akses Sistem Pelaporan

1. **Via Website**
   - Buka website PurwakartaKab-CSIRT
   - Klik tombol "Lapor Insiden" di halaman utama
   - Login menggunakan akun yang telah terdaftar
   - Jika belum memiliki akun, hubungi administrator CSIRT

2. **Via Telepon (untuk insiden CRITICAL)**
   - Hubungi hotline CSIRT: [NOMOR TELEPON]
   - Siaga 24/7 untuk insiden kritis

3. **Via Email (untuk dokumentasi tambahan)**
   - Email: csirt@purwakartakab.go.id
   - Sertakan detail lengkap insiden

### 5.2 Pengisian Formulir Laporan

#### A. Informasi Pelapor
- Nama lengkap pelapor
- Jabatan/posisi
- OPD/Instansi
- Nomor telepon yang dapat dihubungi
- Email resmi

#### B. Detail Insiden
1. **Kategori Insiden**
   - [ ] Insiden Siber
   - [ ] Gangguan Jaringan  
   - [ ] Masalah Aplikasi
   - [ ] Lainnya

2. **Tingkat Urgensi**
   - [ ] Critical
   - [ ] High
   - [ ] Medium
   - [ ] Low

3. **Waktu Kejadian**
   - Tanggal: DD/MM/YYYY
   - Waktu: HH:MM WIB
   - Durasi (jika diketahui)

4. **Lokasi/Sistem Terdampak**
   - Alamat/lokasi fisik
   - Nama sistem/aplikasi
   - IP Address (jika diketahui)
   - URL website (jika ada)

5. **Deskripsi Insiden**
   - Jelaskan kronologi kejadian secara detail
   - Gejala yang diamati
   - Tindakan yang sudah dilakukan
   - Dampak yang dialami

6. **Bukti Pendukung**
   - Screenshot error message
   - Log file (jika ada)
   - Foto kerusakan hardware (jika ada)
   - File sampel malware (dalam format aman)

### 5.3 Validasi dan Konfirmasi

1. **Sistem Otomatis**
   - Sistem memberikan nomor tiket unik
   - Email konfirmasi dikirim ke pelapor
   - Notifikasi dikirim ke tim CSIRT

2. **Validasi Manual**
   - Tim CSIRT memverifikasi kelengkapan laporan
   - Jika data kurang lengkap, pelapor akan dihubungi
   - Status tiket diupdate sesuai progress

## 6. ALUR PENANGANAN INSIDEN

```mermaid
graph TD
A[Laporan Insiden Diterima] --> B[Validasi & Klasifikasi]
B --> C{Tingkat Urgensi}
C -->|Critical| D[Respons Langsung < 1 jam]
C -->|High| E[Respons < 4 jam]
C -->|Medium| F[Respons < 8 jam]
C -->|Low| G[Respons < 24 jam]
D --> H[Analisis & Investigasi]
E --> H
F --> H
G --> H
H --> I[Penanganan & Mitigasi]
I --> J[Dokumentasi & Pelaporan]
J --> K[Tindak Lanjut & Monitoring]
K --> L[Penutupan Tiket]
```

### 6.1 Tahap Respons Awal
1. **Penerimaan Laporan**
   - Tim CSIRT menerima notifikasi
   - Verifikasi kelengkapan data
   - Assignment ke analyst yang tepat

2. **Konfirmasi ke Pelapor**
   - Konfirmasi penerimaan laporan
   - Pemberian nomor tiket
   - Estimasi waktu penanganan

### 6.2 Tahap Analisis
1. **Assessment Awal**
   - Evaluasi tingkat ancaman
   - Identifikasi sistem terdampak
   - Penentuan prioritas penanganan

2. **Investigasi Lanjutan**
   - Analisis teknis mendalam
   - Pengumpulan bukti digital
   - Koordinasi dengan pihak terkait

### 6.3 Tahap Penanganan
1. **Containment (Pembatasan)**
   - Isolasi sistem terdampak
   - Pencegahan penyebaran insiden
   - Backup data penting

2. **Eradication (Pembasmian)**
   - Penghapusan ancaman
   - Perbaikan kerentanan
   - Update sistem keamanan

3. **Recovery (Pemulihan)**
   - Restore sistem normal
   - Verifikasi fungsionalitas
   - Monitoring ketat

### 6.4 Tahap Penutupan
1. **Dokumentasi**
   - Laporan penanganan lengkap
   - Lesson learned
   - Rekomendasi perbaikan

2. **Penutupan Tiket**
   - Konfirmasi dengan pelapor
   - Update status final
   - Arsip dokumentasi

## 7. KOMUNIKASI DAN ESKALASI

### 7.1 Matriks Komunikasi

| Tingkat Urgensi | Notifikasi Pertama | Eskalasi Level 1 | Eskalasi Level 2 |
|------------------|--------------------|--------------------|-------------------|
| Critical | Langsung | 30 menit | 1 jam |
| High | 30 menit | 2 jam | 4 jam |
| Medium | 1 jam | 4 jam | 8 jam |
| Low | 2 jam | 8 jam | 24 jam |

### 7.2 Pihak yang Dilibatkan

1. **Internal CSIRT**
   - Analyst Level 1
   - Analyst Level 2
   - Team Leader CSIRT
   - Kepala Diskominfo

2. **Eksternal (jika diperlukan)**
   - Kepolisian (untuk kasus pidana)
   - BSSN (Badan Siber dan Sandi Negara)
   - Vendor sistem terkait
   - ISP (Internet Service Provider)

## 8. MONITORING DAN PELAPORAN

### 8.1 Dashboard Real-time
- Status semua tiket aktif
- Statistik waktu respons
- Trend jenis insiden
- Performance metrics tim

### 8.2 Pelaporan Berkala

#### Laporan Harian
- Daftar insiden baru
- Status penanganan
- Insiden yang ditutup
- Action items

#### Laporan Mingguan  
- Summary statistik
- Trend analisis
- Rekomendasi perbaikan
- Update SOP (jika ada)

#### Laporan Bulanan
- Executive summary
- Performance analysis
- Capacity planning
- Strategic recommendations

## 9. PELATIHAN DAN SOSIALISASI

### 9.1 Program Pelatihan
- **Basic Awareness:** Semua pegawai OPD
- **Incident Response:** Admin IT OPD
- **Advanced Security:** Tim CSIRT

### 9.2 Simulasi dan Drill
- Simulasi insiden berkala
- Table-top exercises
- Technical drills
- Evaluation dan improvement

## 10. KONTROL KUALITAS

### 10.1 Key Performance Indicators (KPI)
- **Response Time Compliance:** ≥ 95%
- **Resolution Time:** Sesuai SLA
- **Customer Satisfaction:** ≥ 4.5/5.0
- **Incident Recurrence:** ≤ 5%

### 10.2 Review dan Audit
- Review SOP setiap 6 bulan
- Audit internal tahunan
- Feedback collection dari stakeholders
- Continuous improvement process

## 11. KONTAK DARURAT

### 11.1 Tim CSIRT PurwakartaKab
- **Hotline 24/7:** [NOMOR TELEPON]
- **Email:** csirt@purwakartakab.go.id
- **Website:** [URL WEBSITE]

### 11.2 Kontak Eskalasi
- **Kepala Diskominfo:** [NOMOR TELEPON]
- **Emergency Contact:** [NOMOR TELEPON]

## 12. LAMPIRAN

### Lampiran A: Template Formulir Pelaporan Insiden
### Lampiran B: Checklist Penanganan Insiden
### Lampiran C: Matriks Klasifikasi Ancaman
### Lampiran D: Daftar Kontak Vendor dan Support
### Lampiran E: Prosedur Backup dan Recovery

---

**Catatan:**
- SOP ini merupakan dokumen hidup yang akan diperbarui sesuai kebutuhan
- Setiap perubahan harus mendapat persetujuan dari pimpinan
- Sosialisasi ulang dilakukan setiap ada perubahan signifikan

**Riwayat Perubahan:**
| Versi | Tanggal | Perubahan | Oleh |
|-------|---------|-----------|------|
| 1.0 | 09/10/2025 | Dokumen awal | Tim CSIRT |

---

*Dokumen ini disusun berdasarkan best practices dan disesuaikan dengan kebutuhan PurwakartaKab-CSIRT*