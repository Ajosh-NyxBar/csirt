# SOP PENGADUAN INSIDEN SIBER
## PurwakartaKab-CSIRT

---

**Dokumen:** Standard Operating Procedure (SOP) - Insiden Siber  
**Versi:** 1.0  
**Tanggal:** 09 Oktober 2025  
**Disetujui oleh:** Tim PurwakartaKab-CSIRT  
**Berlaku untuk:** Seluruh OPD Kabupaten Purwakarta  

---

## 1. TUJUAN

SOP ini bertujuan untuk:
- Memberikan panduan standar dalam melaporkan insiden keamanan siber
- Memastikan respon cepat terhadap ancaman keamanan siber
- Meminimalkan dampak serangan siber terhadap sistem pemerintahan
- Menjaga keamanan dan integritas data pemerintah daerah
- Memenuhi regulasi keamanan siber nasional

## 2. RUANG LINGKUP

SOP ini mencakup insiden keamanan siber pada:
- Sistem informasi pemerintah daerah
- Website resmi OPD
- Database dan server pemerintah
- Jaringan komunikasi data
- Perangkat endpoint (komputer, laptop, mobile)
- Infrastruktur cloud computing

## 3. JENIS INSIDEN SIBER

### 3.1 Malware dan Virus
- **Virus:** Program yang dapat mereplikasi diri
- **Worm:** Malware yang menyebar melalui jaringan
- **Trojan:** Malware yang menyamar sebagai software legitimate
- **Ransomware:** Malware yang mengenkripsi data untuk tebusan
- **Spyware:** Software yang mencuri informasi secara diam-diam
- **Adware:** Software yang menampilkan iklan tidak diinginkan

### 3.2 Serangan Jaringan
- **DDoS (Distributed Denial of Service):** Serangan untuk melumpuhkan layanan
- **Man-in-the-Middle:** Intersepsi komunikasi data
- **SQL Injection:** Serangan terhadap database
- **Cross-Site Scripting (XSS):** Injeksi script berbahaya
- **Network Scanning:** Pencarian kerentanan jaringan
- **Port Scanning:** Identifikasi layanan yang berjalan

### 3.3 Peretasan dan Intrusi
- **Unauthorized Access:** Akses tidak sah ke sistem
- **Privilege Escalation:** Peningkatan hak akses secara ilegal
- **Account Compromise:** Pembajakan akun pengguna
- **System Compromise:** Pengambilalihan kontrol sistem
- **Data Exfiltration:** Pencurian data dari sistem
- **Backdoor Installation:** Pemasangan pintu belakang

### 3.4 Social Engineering
- **Phishing:** Penipuan untuk mendapatkan credential
- **Spear Phishing:** Phishing yang ditargetkan spesifik
- **Vishing:** Phishing melalui panggilan telepon
- **Smishing:** Phishing melalui SMS
- **Baiting:** Umpan dengan perangkat atau file berbahaya
- **Pretexting:** Manipulasi dengan skenario palsu

### 3.5 Insider Threat
- **Malicious Insider:** Pegawai yang dengan sengaja merugikan
- **Negligent Insider:** Pegawai yang tidak sengaja membuat celah
- **Compromised Insider:** Pegawai yang akunnya dibajak
- **Data Theft:** Pencurian data oleh orang dalam
- **Sabotage:** Pengrusakan sistem dari dalam

### 3.6 Physical Security Breach
- **Device Theft:** Pencurian perangkat komputer/laptop
- **USB/Media Attacks:** Serangan melalui media removable
- **Shoulder Surfing:** Mengintip password/data sensitif
- **Tailgating:** Masuk tanpa izin mengikuti orang lain
- **Dumpster Diving:** Mencari informasi di tempat sampah

## 4. TINGKAT URGENSI INSIDEN SIBER

### 4.1 CRITICAL (Kritis) - Respons: 30 menit
**Kriteria:**
- Serangan aktif sedang berlangsung (real-time attack)
- Ransomware mengenkripsi data penting
- Defacement website utama Pemkab
- Kebocoran data pribadi/rahasia > 1000 records
- Sistem kritikal (keuangan, kepegawaian) dibobol
- APT (Advanced Persistent Threat) detection
- Serangan terhadap infrastruktur kritikal

**Dampak:**
- Gangguan layanan publik masif
- Kerugian finansial signifikan
- Kehilangan data sensitif
- Reputasi pemerintah terancam
- Potensi tuntutan hukum

**Immediate Actions:**
- Isolasi sistem terdampak
- Aktivasi incident response team
- Notifikasi ke pimpinan
- Koordinasi dengan BSSN
- Media monitoring

### 4.2 HIGH (Tinggi) - Respons: 1 jam  
**Kriteria:**
- Malware terdeteksi di multiple sistem
- Upaya intrusi yang sophisticated
- Phishing campaign targeting OPD
- Suspicious network activity (IOCs detected)
- Data integrity compromise
- Unauthorized access ke sistem penting
- Security control bypass

**Dampak:**
- Potensi gangguan operasional
- Risk escalation ke critical
- Kompromise sebagian data
- Ancaman reputasi moderate

**Response Actions:**
- Containment measures
- Forensic investigation
- Enhanced monitoring
- User notification (jika perlu)

### 4.3 MEDIUM (Sedang) - Respons: 2 jam
**Kriteria:**
- Malware di isolated system
- Failed intrusion attempts
- Policy violations moderate
- Suspicious email/attachments
- Minor data exposure
- Configuration weaknesses
- Social engineering attempts

**Dampak:**
- Gangguan minimal operasional  
- Low risk escalation
- Limited data exposure
- Reputational risk minimal

**Response Actions:**
- Investigation dan analysis
- System hardening
- User education
- Policy enforcement

### 4.4 LOW (Rendah) - Respons: 4 jam
**Kriteria:**
- Security awareness violations
- Minor policy breaches
- Informational alerts
- Vulnerability notifications
- Suspicious but benign activities
- False positive alerts

**Dampak:**
- No immediate operational impact
- Minimal security risk
- Educational opportunity
- Process improvement

**Response Actions:**
- Documentation
- Trend analysis  
- Training recommendation
- Process review

## 5. PROSEDUR PELAPORAN INSIDEN SIBER

### 5.1 Deteksi dan Identifikasi Awal

#### Automatic Detection
- **Security Tools Alerts:** Antivirus, IDS/IPS, SIEM
- **Network Monitoring:** Anomali traffic, suspicious connections  
- **System Monitoring:** Resource usage spikes, process anomalies
- **Log Analysis:** Error patterns, access anomalies

#### Manual Detection  
- **User Reports:** Suspicious emails, pop-ups, behavior
- **Admin Observation:** System performance issues
- **External Notification:** Threat intelligence feeds
- **Routine Audit:** Security assessment findings

### 5.2 Immediate Response (First 5 Minutes)

**DO NOT PANIC - Follow Protocol:**

1. **PRESERVE EVIDENCE**
   - DO NOT turn off affected systems immediately
   - DO NOT delete suspicious files
   - Take screenshots of error messages
   - Note exact time of incident

2. **INITIAL CONTAINMENT**
   - Disconnect affected system from network (if safe to do so)
   - Change passwords of potentially compromised accounts
   - Alert other users in the area
   - Document all actions taken

3. **IMMEDIATE NOTIFICATION**
   - Report to CSIRT immediately
   - Use multiple communication channels
   - Provide initial assessment

### 5.3 Akses Sistem Pelaporan

1. **Emergency Hotline (24/7)**
   - **Cyber Emergency:** [NOMOR DARURAT SIBER]
   - **WhatsApp CSIRT:** [NOMOR WA DARURAT]
   - **Secure Email:** incident@purwakartakab.go.id

2. **Online Reporting (jika sistem aman)**
   - Website CSIRT Portal
   - Secure incident reporting form
   - Encrypted communication channel

3. **Secure Communication**
   - Signal/Telegram untuk komunikasi sensitif
   - PGP encrypted email
   - Secure phone line

### 5.4 Informasi yang Harus Dilaporkan

#### A. Informasi Pelapor (Priority Data)
- **Nama:** [Nama lengkap]
- **Posisi:** [Jabatan dan OPD]  
- **Kontak:** [Telp/WA yang bisa dihubungi 24 jam]
- **Lokasi:** [Gedung, lantai, ruangan spesifik]
- **Clearance Level:** [Akses ke data sensitif]

#### B. Detail Insiden Siber

1. **Klasifikasi Insiden**
   - [ ] Malware/Virus
   - [ ] Hacking/Intrusion  
   - [ ] Phishing/Social Engineering
   - [ ] DDoS Attack
   - [ ] Data Breach
   - [ ] Defacement
   - [ ] Insider Threat
   - [ ] Physical Security Breach
   - [ ] Unknown/Suspicious Activity

2. **Tingkat Kepentingan**
   - [ ] Critical (Serangan aktif, data sensitif)
   - [ ] High (Ancaman immediate)  
   - [ ] Medium (Potensi ancaman)
   - [ ] Low (Suspicious activity)

3. **Timeline Insiden**
   - **First Detection:** DD/MM/YYYY HH:MM
   - **Estimated Start:** DD/MM/YYYY HH:MM (jika diketahui)
   - **Duration:** _____ jam/hari
   - **Current Status:** Ongoing/Stopped/Unknown

4. **Sistem dan Data Terdampak**
   ```
   Affected Systems:
   - Server/Workstation: ________________
   - IP Address: ________________________  
   - Operating System: __________________
   - Applications: ______________________
   
   Data Involved:
   - Type: Personal/Financial/Classified/Public
   - Volume: _____ records/GB
   - Classification Level: Confidential/Restricted/Public
   - Backup Status: Available/Not Available/Unknown
   ```

5. **Indikator Kompromi (IoCs)**
   ```
   Technical Indicators:
   - Suspicious Files: ___________________
   - Malicious URLs: ____________________  
   - IP Addresses: ______________________
   - Email Headers: _____________________
   - Registry Changes: ___________________
   - Network Connections: _______________
   ```

6. **Gejala dan Observasi**
   ```
   User Experience:
   - [ ] Pop-up warnings/alerts
   - [ ] System running very slow  
   - [ ] Files encrypted/inaccessible
   - [ ] Unauthorized access notifications
   - [ ] Unusual network activity
   - [ ] Suspicious emails received
   - [ ] Website defaced
   - [ ] Data missing/modified
   
   System Behavior:
   - [ ] High CPU/Memory usage
   - [ ] Network traffic spikes
   - [ ] Unknown processes running
   - [ ] Log entries suspicious  
   - [ ] Security software disabled
   - [ ] Configuration changes
   ```

7. **Actions Taken**
   ```
   Immediate Response:
   - [ ] Disconnected from network
   - [ ] Changed passwords
   - [ ] Informed supervisor
   - [ ] Preserved evidence
   - [ ] Documented incident
   - [ ] Isolated affected systems
   
   DO NOT DO:
   - [ ] Turn off systems abruptly
   - [ ] Delete suspicious files
   - [ ] Run suspicious attachments
   - [ ] Click unknown links
   ```

8. **Evidence Collection**
   - Screenshots of errors/alerts
   - Photos of physical evidence
   - Log files exports  
   - Network packet captures
   - Email headers/source
   - Malware samples (dalam format aman)

## 6. INCIDENT RESPONSE LIFECYCLE

### 6.1 Phase 1: Preparation (Ongoing)
**Aktivitas:**
- Incident response team formation
- Tools and resources preparation
- Communication procedures
- Training dan exercises
- Baseline security monitoring

**Deliverables:**
- IR plan dan playbooks
- Contact lists updated
- Tools inventory current
- Staff trained dan certified

### 6.2 Phase 2: Detection & Analysis (0-30 menit)
**Aktivitas:**
1. **Initial Triage**
   - Validate incident reports
   - Classify severity level
   - Assign incident handler
   - Activate response team

2. **Preliminary Analysis**
   - Gather additional information
   - Verify indicators of compromise
   - Assess scope and impact
   - Determine incident type

3. **Documentation Start**
   - Create incident ticket
   - Initialize evidence log
   - Begin timeline creation
   - Notify stakeholders

**Deliverables:**
- Incident classification
- Initial impact assessment
- Resource allocation plan
- Stakeholder notification

### 6.3 Phase 3: Containment (30 menit - 2 jam)
**Short-term Containment:**
- Isolate affected systems
- Preserve volatile evidence
- Implement immediate controls
- Prevent lateral movement

**Long-term Containment:**  
- Deploy monitoring tools
- Apply temporary fixes
- Rebuild clean systems
- Enhanced security monitoring

**System Recovery:**
- Remove malware/threats
- Patch vulnerabilities
- Restore from clean backups
- Verify system integrity

**Deliverables:**
- Containment report
- Evidence preservation
- Clean system baseline
- Security enhancements

### 6.4 Phase 4: Eradication & Recovery (2-8 jam)
**Eradication:**
- Remove threat completely
- Eliminate vulnerabilities
- Apply security patches  
- Update security controls

**Recovery:**
- Restore systems from clean state
- Implement additional monitoring
- Validate system functionality
- Return to normal operations

**Validation:**
- Confirm threat elimination
- Test system functionality
- Monitor for reinfection
- Verify data integrity

**Deliverables:**
- Clean systems restored
- Threat elimination confirmed
- Enhanced monitoring active
- Recovery validation report

### 6.5 Phase 5: Post-Incident Activity (Ongoing)
**Documentation:**
- Complete incident report
- Timeline of events
- Lessons learned analysis
- Evidence documentation

**Improvement:**
- Update response procedures
- Enhanced security controls
- Staff training updates
- Tool/process improvements

**Legal/Regulatory:**
- Regulatory notifications
- Law enforcement coordination
- Legal consultation
- Compliance reporting

**Deliverables:**
- Final incident report
- Lessons learned document
- Improvement action plan
- Regulatory submissions

## 7. ESKALASI DAN KOORDINASI

### 7.1 Internal Escalation Matrix

| Incident Level | Notification Time | Escalation To |
|----------------|------------------|---------------|
| Critical | Immediate (0-15 min) | Kepala Diskominfo, Sekda |
| High | 30 minutes | Manager IT, Kepala Diskominfo |
| Medium | 1 hour | Supervisor, Manager IT |
| Low | 2 hours | Team Lead |

### 7.2 External Coordination

#### Mandatory Reporting
**BSSN (Badan Siber dan Sandi Negara):**
- Critical incidents: Dalam 1 jam
- High incidents: Dalam 4 jam  
- Data breach: Dalam 24 jam
- APT detection: Immediate

**Law Enforcement:**
- Criminal activities suspected
- Financial fraud cases  
- Terrorism-related incidents
- Cross-border attacks

#### Optional Coordination  
**Industry Partners:**
- Threat intelligence sharing
- IOC collaboration
- Best practices exchange
- Joint response exercises

### 7.3 Communication Protocols

#### Internal Communication
- **Secure Channels:** Signal, encrypted email
- **Regular Updates:** Every 2-4 hours during active incident
- **Stakeholder Briefings:** Daily untuk critical incidents
- **Documentation:** Real-time incident logs

#### External Communication  
- **Media Relations:** Koordinasi dengan Humas
- **Customer Communication:** Transparent, timely updates
- **Regulatory Reporting:** Legal compliance requirements
- **Partner Notification:** Relevant stakeholders

## 8. FORENSICS DAN EVIDENCE HANDLING

### 8.1 Digital Evidence Types
- **Volatile Evidence:** Memory dumps, running processes
- **Non-volatile Evidence:** Hard drives, logs, configuration files
- **Network Evidence:** Packet captures, flow records  
- **Physical Evidence:** Hardware, documents, photos

### 8.2 Chain of Custody
1. **Evidence Identification**
   - Unique evidence number
   - Date/time of collection
   - Location and source
   - Collector identification

2. **Evidence Collection**
   - Use forensic tools
   - Maintain integrity
   - Document procedures
   - Multiple copies/hashes

3. **Evidence Storage**
   - Secure physical storage
   - Access control
   - Environmental protection
   - Audit trail maintenance

4. **Evidence Transfer**
   - Documented handoffs
   - Receipt acknowledgment
   - Integrity verification
   - Purpose documentation

### 8.3 Forensic Analysis
- **Timeline Analysis:** Event reconstruction
- **Malware Analysis:** Reverse engineering
- **Network Analysis:** Traffic patterns  
- **Log Analysis:** System activities
- **Attribution Analysis:** Threat actor identification

## 9. THREAT INTELLIGENCE

### 9.1 Intelligence Sources
- **Commercial Feeds:** Paid threat intelligence
- **Government Sources:** BSSN, other agencies
- **Open Source:** Public indicators, reports
- **Industry Sharing:** Sector-specific intel
- **Internal Analysis:** Historical incidents

### 9.2 Intelligence Application
- **Preventive Measures:** Proactive blocking
- **Detection Enhancement:** Signature updates
- **Incident Analysis:** Attribution support  
- **Risk Assessment:** Threat landscape evaluation

### 9.3 Intelligence Sharing
- **Sanitization:** Remove sensitive details
- **Classification:** Appropriate markings
- **Distribution:** Trusted partners only
- **Feedback Loop:** Continuous improvement

## 10. TRAINING DAN AWARENESS

### 10.1 Staff Training Programs

#### CSIRT Team Training
- **Incident Response Procedures:** Quarterly
- **Technical Skills:** Ongoing certification  
- **Forensics Training:** Annual workshop
- **Threat Intelligence:** Monthly briefings
- **Communication Skills:** Bi-annual training

#### OPD Staff Training  
- **Security Awareness:** Annual mandatory
- **Phishing Recognition:** Quarterly simulations
- **Incident Reporting:** Bi-annual refresher
- **Social Engineering:** Annual workshop
- **Data Protection:** Role-based training

### 10.2 Simulation Exercises

#### Table-top Exercises
- **Scenario-based Discussions:** Monthly
- **Decision Making Practice:** Quarterly  
- **Communication Testing:** Bi-annual
- **Process Validation:** Annual review

#### Technical Drills
- **Malware Response:** Quarterly
- **Network Intrusion:** Bi-annual
- **Data Breach:** Annual
- **DDoS Response:** Bi-annual
- **Physical Security:** Annual

### 10.3 Awareness Campaigns
- **Security Newsletters:** Monthly
- **Incident Alerts:** As needed
- **Best Practices Tips:** Weekly
- **Threat Briefings:** Quarterly
- **Success Stories:** Bi-annual

## 11. TOOLS DAN TEKNOLOGI

### 11.1 Detection Tools
- **SIEM Platform:** Centralized log monitoring
- **IDS/IPS:** Network intrusion detection
- **EDR Solutions:** Endpoint detection response
- **Network Monitoring:** Traffic analysis tools
- **Vulnerability Scanners:** Regular assessments

### 11.2 Response Tools
- **Forensics Kits:** Digital investigation tools
- **Incident Management:** Ticketing systems
- **Communication:** Secure messaging platforms
- **Documentation:** Knowledge management
- **Evidence Storage:** Secure repositories

### 11.3 Recovery Tools
- **Backup Solutions:** Data recovery systems  
- **System Imaging:** Clean baseline images
- **Patch Management:** Automated updates
- **Configuration Management:** System hardening
- **Monitoring Dashboards:** Real-time visibility

## 12. COMPLIANCE DAN REGULASI

### 12.1 Regulatory Requirements
- **PP 71/2019:** Penyelenggaraan Sistem Elektronik
- **UU ITE 11/2008:** Informasi dan Transaksi Elektronik  
- **Permen Kominfo 4/2016:** Sistem Manajemen Keamanan Informasi
- **ISO 27035:** Incident Management Standard
- **NIST Framework:** Cybersecurity framework

### 12.2 Compliance Checklist
- [ ] Incident response plan documented
- [ ] Staff training records current
- [ ] Reporting procedures established
- [ ] Evidence handling procedures
- [ ] Regular exercise documentation
- [ ] Vendor security assessments
- [ ] Risk assessment updated
- [ ] Business continuity plans

## 13. PERFORMANCE METRICS

### 13.1 Response Time Metrics
| Incident Type | Detection | Response | Containment | Recovery |
|---------------|-----------|----------|-------------|----------|
| Critical | < 15 min | < 30 min | < 2 hour | < 8 hour |
| High | < 30 min | < 1 hour | < 4 hour | < 24 hour |  
| Medium | < 1 hour | < 2 hour | < 8 hour | < 48 hour |
| Low | < 2 hour | < 4 hour | < 24 hour | < 72 hour |

### 13.2 Quality Metrics
- **Detection Accuracy:** > 95% (low false positives)
- **Containment Effectiveness:** > 98% (no spread)
- **Recovery Success Rate:** > 99% (full restoration)
- **Customer Satisfaction:** > 4.5/5.0
- **Compliance Score:** 100% (regulatory requirements)

### 13.3 Continuous Improvement
- **Monthly Reviews:** Process effectiveness
- **Quarterly Assessments:** Capability maturity
- **Annual Audits:** Comprehensive evaluation
- **Benchmarking:** Industry comparisons
- **Feedback Integration:** Stakeholder input

## 14. KONTAK DARURAT SIBER

### 14.1 PurwakartaKab-CSIRT Emergency Contacts
- **Cyber Emergency Hotline:** [NOMOR DARURAT 24/7]
- **CSIRT Manager:** [NOMOR MANAGER CSIRT]  
- **Incident Commander:** [NOMOR INCIDENT COMMANDER]
- **Forensics Specialist:** [NOMOR FORENSICS]
- **Secure Email:** emergency@purwakartakab.go.id

### 14.2 External Emergency Contacts
- **BSSN SOC:** 0804-1-500-117
- **Polda Cyber Crime:** [NOMOR POLDA]
- **CERT-ID:** cert@cert.id
- **ISP Security:** [NOMOR ISP SECURITY]

### 14.3 Vendor Emergency Support
- **Antivirus Vendor:** [VENDOR CONTACT]
- **Firewall Vendor:** [VENDOR CONTACT]  
- **Cloud Security:** [CLOUD PROVIDER]
- **Hardware Vendor:** [HARDWARE SUPPORT]

---

**Lampiran:**
- A: Incident Response Playbooks (per jenis serangan)
- B: Technical Procedures dan Checklists  
- C: Evidence Collection Templates
- D: Communication Templates
- E: Legal dan Regulatory Requirements Matrix
- F: Threat Intelligence Sources List
- G: Training Curriculum Detail
- H: Tool Configuration Guides

---

**Klasifikasi:** CONFIDENTIAL - INTERNAL USE ONLY  
*Dokumen ini mengandung informasi sensitif tentang prosedur keamanan siber dan hanya untuk penggunaan internal PurwakartaKab-CSIRT*