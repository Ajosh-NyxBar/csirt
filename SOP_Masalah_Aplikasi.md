# SOP PENGADUAN MASALAH APLIKASI
## PurwakartaKab-CSIRT

---

**Dokumen:** Standard Operating Procedure (SOP) - Masalah Aplikasi  
**Versi:** 1.0  
**Tanggal:** 09 Oktober 2025  
**Disetujui oleh:** Tim PurwakartaKab-CSIRT  
**Berlaku untuk:** Seluruh OPD Kabupaten Purwakarta  

---

## 1. TUJUAN

SOP ini bertujuan untuk:
- Memberikan panduan standar dalam melaporkan masalah aplikasi
- Memastikan penanganan masalah aplikasi yang cepat dan tepat
- Menjaga kontinuitas layanan aplikasi di seluruh OPD
- Meningkatkan kualitas dan reliability aplikasi

## 2. RUANG LINGKUP

SOP ini mencakup masalah pada:
- Aplikasi web-based (SIMDA, E-Office, Website, dll)
- Aplikasi desktop (Office, Antivirus, Software khusus)
- Aplikasi mobile (Android/iOS apps)
- Database dan sistem backend
- Integrasi antar aplikasi

## 3. JENIS MASALAH APLIKASI

### 3.1 Masalah Akses dan Login
- Tidak bisa login ke aplikasi
- Password tidak bisa direset
- Session timeout berulang kali
- Error otentikasi
- Hak akses tidak sesuai role

### 3.2 Masalah Fungsionalitas
- Fitur aplikasi tidak berfungsi
- Error saat input/simpan data
- Report tidak bisa di-generate
- Upload file gagal
- Proses bisnis terputus

### 3.3 Masalah Performa
- Aplikasi berjalan sangat lambat
- Timeout saat proses data
- Loading yang lama
- Memory usage tinggi
- CPU usage berlebihan

### 3.4 Masalah Data
- Data tidak tersimpan/hilang
- Data tidak sinkron antar modul
- Inkonsistensi data
- Backup/restore bermasalah
- Migration data gagal

### 3.5 Masalah Interface dan User Experience
- Tampilan tidak sesuai/berantakan
- Broken layout/responsive design
- Button/link tidak berfungsi
- Error message tidak jelas
- Compatibility browser

## 4. TINGKAT URGENSI MASALAH APLIKASI

### 4.1 CRITICAL (Kritis) - Respons: 1 jam
**Kriteria:**
- Aplikasi kritikal tidak dapat diakses sama sekali
- Data loss atau corruption yang signifikan
- Security breach atau unauthorized access
- Sistem payment/financial bermasalah
- Aplikasi pelayanan publik down

**Contoh:**
- SIMDA tidak bisa diakses menjelang closing
- Website utama Pemkab di-hack
- Database corruption pada sistem keuangan
- E-Office tidak bisa digunakan saat rapat penting

### 4.2 HIGH (Tinggi) - Respons: 2 jam
**Kriteria:**
- Sebagian besar fitur aplikasi tidak berfungsi
- Masalah yang mempengaruhi banyak user
- Proses bisnis kritikal terganggu
- Performance degradation severe (>75%)
- Integration failure antar sistem penting

**Contoh:**
- Modul laporan keuangan error
- Sistem absensi tidak record
- E-procurement tidak bisa submit proposal
- Dashboard monitoring tidak update

### 4.3 MEDIUM (Sedang) - Respons: 4 jam
**Kriteria:**
- Beberapa fitur aplikasi bermasalah
- Masalah yang mempengaruhi sebagian user
- Ada workaround yang bisa digunakan
- Performance issue moderate (25-75%)
- Non-critical integration issue

**Contoh:**
- Beberapa report tidak bisa di-export
- Upload file kadang gagal
- Notifikasi email tidak terkirim
- Search function tidak akurat

### 4.4 LOW (Rendah) - Respons: 8 jam
**Kriteria:**
- Masalah minor pada aplikasi
- Hanya mempengaruhi 1-2 user
- Tidak mengganggu proses bisnis utama
- Cosmetic/UI issue
- Enhancement request

**Contoh:**
- Typo pada label/text
- Minor UI/UX improvement
- Feature request baru
- Compatibility issue browser lama

## 5. PROSEDUR PELAPORAN MASALAH APLIKASI

### 5.1 Langkah Awal Sebelum Melaporkan

**Troubleshooting Dasar:**
1. **Clear browser cache dan cookies**
   - Ctrl+Shift+Delete (Chrome/Firefox)
   - Restart browser setelah clear cache

2. **Coba browser lain**
   - Test di Chrome, Firefox, atau Edge
   - Disable extension/add-ons browser
   - Coba mode incognito/private

3. **Check basic requirement**
   - Pastikan koneksi internet stabil
   - Cek apakah aplikasi dalam maintenance
   - Verify login credentials

4. **Screenshot error message**
   - Capture full screen error
   - Include timestamp jika ada
   - Document step by step untuk reproduce

### 5.2 Akses Sistem Pelaporan

1. **Via Website (Prioritas Utama)**
   - Akses website PurwakartaKab-CSIRT
   - Pilih kategori "Masalah Aplikasi"
   - Login dengan akun terdaftar

2. **Via Telepon (untuk masalah CRITICAL)**
   - Hotline: [NOMOR TELEPON KHUSUS APLIKASI]
   - WhatsApp: [NOMOR WA TIM APLIKASI]

3. **Via Email**
   - Email: app-support@purwakartakab.go.id
   - Subject: [URGENT-APP] untuk masalah kritis

### 5.3 Informasi yang Harus Dilaporkan

#### A. Informasi Pelapor
- Nama lengkap
- Jabatan dan unit kerja
- OPD/Instansi
- Username aplikasi (jika relevan)
- Nomor telepon aktif
- Email

#### B. Detail Masalah Aplikasi

1. **Aplikasi Terdampak**
   - [ ] SIMDA (Sistem Informasi Manajemen Daerah)
   - [ ] E-Office/Surat Menyurat
   - [ ] Website OPD
   - [ ] E-Procurement
   - [ ] Aplikasi Absensi
   - [ ] Sistem Keuangan
   - [ ] Aplikasi Mobile
   - [ ] Lainnya: ___________

2. **Kategori Masalah**
   - [ ] Login/Akses
   - [ ] Fungsionalitas
   - [ ] Performance/Kecepatan
   - [ ] Data/Database
   - [ ] Interface/Tampilan
   - [ ] Integrasi Sistem
   - [ ] Lainnya: ___________

3. **Tingkat Urgensi**
   - [ ] Critical (Aplikasi tidak bisa digunakan)
   - [ ] High (Sebagian besar fitur bermasalah)
   - [ ] Medium (Beberapa fitur bermasalah)
   - [ ] Low (Masalah minor)

4. **Waktu Kejadian**
   - Tanggal: DD/MM/YYYY
   - Waktu mulai: HH:MM WIB
   - Frekuensi: Sekali/Berulang/Konsisten

5. **Deskripsi Detail Masalah**
   ```
   Langkah untuk reproduce masalah:
   1. ___________________________
   2. ___________________________
   3. ___________________________
   
   Yang seharusnya terjadi:
   ___________________________
   
   Yang aktually terjadi:
   ___________________________
   
   Error message (jika ada):
   ___________________________
   ```

6. **Environment Information**
   - Browser: Chrome/Firefox/Edge/Safari + Version
   - Operating System: Windows/Mac/Linux + Version
   - Device: Desktop/Laptop/Mobile/Tablet
   - Screen Resolution: ___________
   - Internet Speed: _____ Mbps

7. **Impact Assessment**
   - Jumlah user terdampak: ___________
   - Proses bisnis yang terganggu: ___________
   - Estimasi kerugian (jika ada): ___________
   - Deadline kritikal (jika ada): ___________

8. **Troubleshooting yang Sudah Dilakukan**
   - [ ] Clear cache browser
   - [ ] Coba browser lain
   - [ ] Restart komputer
   - [ ] Coba dari komputer lain
   - [ ] Check dengan user lain
   - [ ] Hubungi admin aplikasi
   - [ ] Lainnya: ___________

9. **Bukti Pendukung**
   - Screenshot error message
   - Video recording (untuk masalah kompleks)
   - Log file aplikasi (jika ada)
   - Network trace (jika perlu)

## 6. ALUR PENANGANAN MASALAH APLIKASI

### 6.1 Tahap Penerimaan dan Klasifikasi (0-15 menit)
1. **Intake dan Validasi**
   - Review kelengkapan informasi
   - Verifikasi tingkat urgensi
   - Klasifikasi jenis masalah

2. **Assignment**
   - Route ke specialist yang tepat
   - Generate ticket number
   - Set SLA sesuai priority

3. **Initial Response**
   - Acknowledge receipt ke pelapor
   - Provide ticket number
   - Set expectation timeline

### 6.2 Tahap Investigasi dan Diagnosis (Sesuai SLA)
1. **Problem Reproduction**
   - Attempt to reproduce issue
   - Verify environment setup
   - Check application logs

2. **Root Cause Analysis**
   - Analyze error logs
   - Check database integrity
   - Review recent changes/deployments
   - Coordinate dengan tim development (jika perlu)

3. **Impact Assessment**
   - Determine scope of impact
   - Identify affected users/processes
   - Assess business criticality

### 6.3 Tahap Resolution dan Testing (Sesuai SLA)
1. **Solution Implementation**
   - **Quick Fix:** Restart services, clear cache
   - **Configuration Change:** Update settings
   - **Code Fix:** Development team involvement
   - **Data Fix:** Database correction

2. **Testing dan Validation**
   - Unit testing untuk fix
   - User acceptance testing
   - Performance impact assessment
   - Regression testing

3. **Deployment**
   - Coordinate maintenance window (jika perlu)
   - Apply fix to production
   - Monitor post-deployment

### 6.4 Tahap Verifikasi dan Closure
1. **User Confirmation**
   - Confirm fix with original reporter
   - Test dengan affected users
   - Validate business process restored

2. **Documentation**
   - Update knowledge base
   - Document solution steps
   - Create prevention recommendations

3. **Case Closure**
   - Final status update
   - Close ticket
   - Follow-up survey (optional)

## 7. ESKALASI MASALAH APLIKASI

### 7.1 Level 1: Application Support
- **Kapabilitas:** 
  - Basic troubleshooting
  - User account management
  - Configuration changes
  - Data entry corrections
- **Resolve Rate:** 60-70% of tickets
- **Eskalasi:** Complex technical issues

### 7.2 Level 2: Application Specialist
- **Kapabilitas:**
  - Advanced troubleshooting
  - Database queries/fixes
  - Integration debugging
  - Performance tuning
- **Resolve Rate:** 25-30% of tickets  
- **Eskalasi:** Development-level fixes

### 7.3 Level 3: Development Team
- **Kapabilitas:**
  - Code-level fixes
  - Architecture changes
  - New feature development
  - Security patches
- **Resolve Rate:** 5-10% of tickets
- **Eskalasi:** Vendor support (jika aplikasi vendor)

### 7.4 Vendor Escalation
- **Untuk aplikasi vendor (Oracle, SAP, dll)**
- **Critical issues dengan impact bisnis tinggi**
- **Security vulnerabilities**
- **License dan compliance issues**

## 8. KATEGORI APLIKASI DAN SLA

### 8.1 Aplikasi Tier 1 (Mission Critical)
**Aplikasi:** SIMDA, E-Office, Website Utama, Sistem Keuangan
**SLA:**
- Critical: 1 jam resolution
- High: 2 jam resolution
- Uptime: 99.5%

### 8.2 Aplikasi Tier 2 (Business Important) 
**Aplikasi:** E-Procurement, Absensi, Aplikasi Sektoral
**SLA:**
- Critical: 2 jam resolution
- High: 4 jam resolution  
- Uptime: 99.0%

### 8.3 Aplikasi Tier 3 (Supporting)
**Aplikasi:** Tools internal, Aplikasi development
**SLA:**
- Critical: 4 jam resolution
- High: 8 jam resolution
- Uptime: 98.0%

## 9. KNOWLEDGE BASE DAN FAQ

### 9.1 Common Issues dan Solutions

#### Login Issues
**Problem:** Tidak bisa login
**Solution:** 
1. Reset password via admin
2. Clear browser cache
3. Check browser compatibility
4. Verify user account status

#### Performance Issues  
**Problem:** Aplikasi lambat
**Solution:**
1. Check network connectivity
2. Clear browser data
3. Monitor server resource
4. Database optimization

#### Data Issues
**Problem:** Data tidak tersimpan
**Solution:**
1. Check user permissions
2. Verify data validation rules
3. Check database connectivity
4. Review application logs

### 9.2 Preventive Maintenance

#### Regular Tasks
- **Daily:** Monitor application logs
- **Weekly:** Performance health check
- **Monthly:** Database maintenance
- **Quarterly:** Security assessment
- **Yearly:** Application audit

#### Proactive Monitoring
- **Application Performance Monitoring (APM)**
- **Database performance metrics**
- **User activity analytics**
- **Error rate monitoring**

## 10. TOOLS DAN RESOURCES

### 10.1 Monitoring Tools
- **Application Performance:** New Relic, AppDynamics
- **Database:** SQL Profiler, pgAdmin
- **Log Analysis:** ELK Stack, Splunk
- **Uptime Monitoring:** Pingdom, UptimeRobot

### 10.2 Development Tools
- **Version Control:** Git, SVN
- **Bug Tracking:** Jira, Bugzilla  
- **Testing:** Selenium, JMeter
- **Documentation:** Confluence, Wiki

### 10.3 Communication Tools
- **Ticket System:** ServiceNow, OTRS
- **Chat:** Slack, Microsoft Teams
- **Video Conference:** Zoom, Google Meet
- **Knowledge Base:** Internal Wiki

## 11. PERFORMANCE METRICS

### 11.1 Service Level Agreement (SLA)
| Tingkat Urgensi | Target Resolution | Availability |
|-----------------|-------------------|--------------|
| Critical | 1-4 jam | 99.5% |
| High | 2-8 jam | 99.0% |
| Medium | 4-24 jam | 98.5% |
| Low | 1-3 hari kerja | 98.0% |

### 11.2 Key Performance Indicators
- **First Call Resolution Rate:** > 65%
- **Mean Time To Resolution (MTTR):** < 4 jam (High priority)
- **Customer Satisfaction Score:** > 4.5/5.0
- **Application Uptime:** > 99.0%
- **Response Time:** < 30 menit (acknowledgment)

## 12. KONTAK SUPPORT APLIKASI

### 12.1 Tim Application Support PurwakartaKab-CSIRT
- **Hotline:** [NOMOR TELEPON APPLICATION]
- **WhatsApp:** [NOMOR WA APPLICATION] 
- **Email:** app-support@purwakartakab.go.id
- **Portal:** https://csirt.purwakartakab.go.id

### 12.2 Application Specialists
- **SIMDA Specialist:** [CONTACT INFO]
- **E-Office Specialist:** [CONTACT INFO]
- **Website Developer:** [CONTACT INFO]
- **Database Administrator:** [CONTACT INFO]

### 12.3 Vendor Contacts
- **Oracle Support:** [VENDOR CONTACT]
- **Microsoft Support:** [VENDOR CONTACT]
- **Custom Apps Developer:** [VENDOR CONTACT]

---

**Lampiran:**
- A: Daftar Aplikasi dan Tier Classification
- B: Browser Compatibility Matrix
- C: Common Error Messages dan Solutions
- D: Application Architecture Diagram
- E: User Access Management Procedure

---

*Dokumen ini khusus untuk penanganan masalah aplikasi dan terintegrasi dengan SOP utama PurwakartaKab-CSIRT*