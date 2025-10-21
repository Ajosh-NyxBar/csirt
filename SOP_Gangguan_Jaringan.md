# SOP PENGADUAN GANGGUAN JARINGAN
## PurwakartaKab-CSIRT

---

**Dokumen:** Standard Operating Procedure (SOP) - Gangguan Jaringan  
**Versi:** 1.0  
**Tanggal:** 09 Oktober 2025  
**Disetujui oleh:** Tim PurwakartaKab-CSIRT  
**Berlaku untuk:** Seluruh OPD Kabupaten Purwakarta  

---

## 1. TUJUAN

SOP ini bertujuan untuk:
- Memberikan panduan standar dalam melaporkan gangguan jaringan
- Memastikan penanganan gangguan jaringan yang cepat dan tepat
- Menjaga kontinuitas layanan jaringan di seluruh OPD
- Meminimalkan downtime akibat gangguan jaringan

## 2. RUANG LINGKUP

SOP ini mencakup gangguan pada:
- Infrastruktur jaringan LAN/WAN
- Koneksi internet
- Perangkat jaringan (router, switch, access point)
- Kabel jaringan dan fiber optik
- Konfigurasi jaringan

## 3. JENIS GANGGUAN JARINGAN

### 3.1 Gangguan Konektivitas
- Putusnya koneksi internet total
- Koneksi internet tidak stabil/intermittent
- Tidak bisa akses website tertentu
- Lambatnya akses internet

### 3.2 Gangguan Perangkat Jaringan
- Router tidak berfungsi
- Switch mengalami error
- Access Point WiFi bermasalah
- Perangkat jaringan mati/hang

### 3.3 Gangguan Infrastruktur
- Kabel jaringan putus/rusak
- Fiber optik terputus
- Masalah pada rack server
- Gangguan listrik pada perangkat jaringan

### 3.4 Gangguan Konfigurasi
- Salah konfigurasi VLAN
- Masalah DNS/DHCP
- Firewall blocking
- Routing table error

## 4. TINGKAT URGENSI GANGGUAN JARINGAN

### 4.1 CRITICAL (Kritis) - Respons: 30 menit
**Kriteria:**
- Seluruh jaringan OPD tidak dapat digunakan
- Koneksi internet terputus total
- Gangguan pada backbone network
- Sistem kritikal tidak dapat diakses karena masalah jaringan

**Dampak:**
- Operasional OPD terhenti total
- Layanan publik terganggu
- Kehilangan produktivitas signifikan

### 4.2 HIGH (Tinggi) - Respons: 2 jam
**Kriteria:**
- 50% atau lebih workstation kehilangan konektivitas
- Server penting tidak dapat diakses
- Koneksi internet sangat lambat (< 10% normal speed)
- Multiple access point bermasalah

**Dampak:**
- Sebagian besar operasional terganggu
- Layanan tertentu tidak dapat diakses
- Produktivitas menurun drastis

### 4.3 MEDIUM (Sedang) - Respons: 4 jam
**Kriteria:**
- Beberapa workstation kehilangan konektivitas
- Koneksi internet lambat (10-50% normal speed)
- Gangguan pada satu segmen jaringan
- Masalah pada aplikasi tertentu karena jaringan

**Dampak:**
- Sebagian kecil operasional terganggu
- Dapat menggunakan workaround
- Produktivitas sedikit menurun

### 4.4 LOW (Rendah) - Respons: 8 jam
**Kriteria:**
- 1-2 workstation bermasalah
- Printer network tidak dapat diakses
- Koneksi intermittent pada perangkat tertentu
- Permintaan informasi terkait jaringan

**Dampak:**
- Dampak minimal pada operasional
- Masalah individual/terisolasi
- Dapat ditunda tanpa dampak signifikan

## 5. PROSEDUR PELAPORAN GANGGUAN JARINGAN

### 5.1 Langkah Awal Sebelum Melaporkan

**Troubleshooting Dasar:**
1. **Cek koneksi fisik**
   - Pastikan kabel LAN terpasang dengan baik
   - Cek lampu indikator pada port network
   - Periksa power supply perangkat

2. **Restart perangkat**
   - Restart komputer/laptop
   - Restart modem/router jika memungkinkan
   - Tunggu 2-3 menit sebelum mencoba lagi

3. **Test konektivitas**
   - Coba akses website lain
   - Test ping ke gateway (192.168.1.1 atau sejenisnya)
   - Coba dari perangkat lain di lokasi yang sama

### 5.2 Akses Sistem Pelaporan

1. **Via Website (Prioritas Utama)**
   - Akses website PurwakartaKab-CSIRT
   - Pilih kategori "Gangguan Jaringan"
   - Login dengan akun terdaftar

2. **Via Telepon (untuk gangguan CRITICAL)**
   - Hotline: [NOMOR TELEPON KHUSUS JARINGAN]
   - WhatsApp: [NOMOR WA TIM JARINGAN]

3. **Via Email**
   - Email: network-support@purwakartakab.go.id
   - Subject: [URGENT-NETWORK] untuk gangguan kritis

### 5.3 Informasi yang Harus Dilaporkan

#### A. Informasi Pelapor
- Nama lengkap
- Jabatan dan unit kerja
- OPD/Instansi
- Lokasi kerja (gedung, lantai, ruangan)
- Nomor telepon aktif
- Email

#### B. Detail Gangguan Jaringan

1. **Kategori Gangguan**
   - [ ] Koneksi Internet
   - [ ] Jaringan Lokal (LAN)
   - [ ] WiFi
   - [ ] Perangkat Jaringan
   - [ ] Lainnya: ___________

2. **Tingkat Urgensi**
   - [ ] Critical (Seluruh jaringan bermasalah)
   - [ ] High (Sebagian besar terdampak)
   - [ ] Medium (Beberapa workstation)
   - [ ] Low (1-2 perangkat)

3. **Waktu Mulai Gangguan**
   - Tanggal: DD/MM/YYYY
   - Waktu: HH:MM WIB
   - Durasi berlangsung: ___ jam ___ menit

4. **Lokasi Terdampak**
   - Nama gedung/lokasi
   - Lantai dan ruangan
   - Jumlah perangkat terdampak
   - Area coverage gangguan

5. **Gejala yang Dialami**
   - [ ] Tidak ada koneksi internet sama sekali
   - [ ] Koneksi internet sangat lambat
   - [ ] Tidak bisa akses server internal
   - [ ] WiFi tidak bisa connect
   - [ ] IP Address tidak mendapat DHCP
   - [ ] Perangkat jaringan mati/hang
   - [ ] Lainnya: ___________

6. **Informasi Teknis**
   - IP Address komputer: ___________
   - Gateway: ___________
   - DNS Server: ___________
   - Perangkat jaringan terdekat: ___________
   - Error message (jika ada): ___________

7. **Troubleshooting yang Sudah Dilakukan**
   - [ ] Restart komputer
   - [ ] Cek kabel jaringan
   - [ ] Restart modem/router
   - [ ] Test dari perangkat lain
   - [ ] Hubungi ISP
   - [ ] Lainnya: ___________

8. **Bukti Pendukung**
   - Screenshot error message
   - Foto perangkat bermasalah
   - Log file network (jika ada)
   - Speed test result

## 6. ALUR PENANGANAN GANGGUAN JARINGAN

### 6.1 Tahap Penerimaan Laporan (0-15 menit)
1. **Validasi Laporan**
   - Cek kelengkapan informasi
   - Verifikasi tingkat urgensi
   - Assignment ke teknisi yang sesuai

2. **Konfirmasi Awal**
   - Generate nomor tiket
   - Kirim konfirmasi ke pelapor
   - Notifikasi ke tim network

### 6.2 Tahap Remote Diagnosis (15-30 menit)
1. **Remote Check**
   - Ping test ke perangkat terdampak
   - Cek status monitoring network
   - Review log perangkat jaringan

2. **Initial Assessment**
   - Identifikasi scope gangguan
   - Tentukan root cause awal
   - Evaluasi need for onsite visit

### 6.3 Tahap Troubleshooting (Sesuai SLA)
1. **Remote Troubleshooting**
   - Restart perangkat jaringan remote
   - Konfigurasi ulang jika diperlukan
   - Koordinasi dengan ISP (jika masalah eksternal)

2. **Onsite Visit (Jika Diperlukan)**
   - Dispatch teknisi ke lokasi
   - Physical check perangkat dan kabel
   - Replacement hardware jika rusak

### 6.4 Tahap Testing dan Verifikasi (15-30 menit)
1. **Functionality Test**
   - Test konektivitas internet
   - Verify akses ke server internal
   - Check speed dan stability

2. **User Confirmation**
   - Konfirmasi dengan pelapor
   - Test dari sisi user
   - Dokumentasi hasil testing

### 6.5 Tahap Penutupan dan Dokumentasi
1. **Case Closure**
   - Update status tiket
   - Summary penanganan
   - Root cause analysis

2. **Prevention Action**
   - Rekomendasi perbaikan
   - Monitoring enhancement
   - Documentation update

## 7. ESKALASI GANGGUAN JARINGAN

### 7.1 Level 1: Network Support
- **Kapabilitas:** Basic troubleshooting, restart perangkat
- **Waktu:** 80% kasus resolved dalam SLA
- **Eskalasi ke Level 2:** Jika tidak teratasi dalam 50% SLA time

### 7.2 Level 2: Network Engineer
- **Kapabilitas:** Advanced troubleshooting, konfigurasi kompleks
- **Hardware replacement:** Switch, router, access point
- **Eskalasi ke Level 3:** Untuk masalah backbone/ISP

### 7.3 Level 3: Senior Network Engineer + Vendor
- **Kapabilitas:** Core network issue, major configuration
- **Vendor coordination:** Cisco, HP, Mikrotik support
- **ISP escalation:** Provider internet coordination

### 7.4 Management Escalation
**Critical Impact (> 4 jam):**
- Kepala Diskominfo
- Koordinasi dengan pimpinan OPD terdampak
- Media communication (jika diperlukan)

## 8. TOOLS DAN RESOURCES

### 8.1 Network Monitoring Tools
- **PRTG/Nagios:** Real-time network monitoring
- **Wireshark:** Network packet analysis
- **SpeedTest:** Bandwidth measurement
- **Network Scanner:** Device discovery

### 8.2 Documentation Tools
- Network topology diagram
- IP Address management
- Configuration backup
- Change management log

### 8.3 Hardware Inventory
- Spare router dan switch
- Kabel jaringan various types
- Network tester dan crimping tools
- Wireless access point

## 9. PREVENTIVE MEASURES

### 9.1 Monitoring Proaktif
- **24/7 network monitoring**
- **Automated alerting**
- **Performance baseline**
- **Predictive maintenance**

### 9.2 Regular Maintenance
- **Monthly:** Physical check perangkat
- **Quarterly:** Configuration backup
- **Yearly:** Hardware lifecycle review
- **As needed:** Firmware update

### 9.3 Redundancy Planning
- **Backup internet connection**
- **Redundant core switches**
- **Alternative routing**
- **Disaster recovery site**

## 10. PERFORMANCE METRICS

### 10.1 Service Level Agreement (SLA)
| Tingkat Urgensi | Target Resolution | Uptime Target |
|-----------------|-------------------|---------------|
| Critical | 2 jam | 99.9% |
| High | 4 jam | 99.5% |
| Medium | 8 jam | 99.0% |
| Low | 1 hari kerja | 98.0% |

### 10.2 Key Performance Indicators
- **MTTR (Mean Time To Repair):** < 2 jam untuk critical
- **First Call Resolution:** > 70%
- **Customer Satisfaction:** > 4.5/5.0
- **Network Uptime:** > 99.5%

## 11. KONTAK DARURAT JARINGAN

### 11.1 Tim Network PurwakartaKab-CSIRT
- **Hotline:** [NOMOR TELEPON NETWORK]
- **WhatsApp:** [NOMOR WA NETWORK]
- **Email:** network-support@purwakartakab.go.id

### 11.2 Vendor & ISP Contacts
- **ISP Utama:** [CONTACT PROVIDER]
- **ISP Backup:** [CONTACT BACKUP]
- **Hardware Vendor:** [CONTACT VENDOR]

### 11.3 Eskalasi Management
- **Network Manager:** [NOMOR TELEPON]
- **IT Manager:** [NOMOR TELEPON]
- **Kepala Diskominfo:** [NOMOR TELEPON]

---

**Lampiran:**
- A: Network Topology Kabupaten Purwakarta
- B: IP Address Allocation Table
- C: Network Device Inventory
- D: Troubleshooting Quick Guide
- E: Escalation Contact Matrix

---

*Dokumen ini khusus untuk penanganan gangguan jaringan dan terintegrasi dengan SOP utama PurwakartaKab-CSIRT*