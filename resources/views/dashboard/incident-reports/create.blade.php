@extends('dashboard.layouts.main')

@section('container')
<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div class="d-flex align-items-center">
        <div class="bg-danger bg-gradient rounded-circle p-2 me-3">
            <i class="bi bi-exclamation-triangle text-white"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 text-danger fw-bold">Form Pelaporan Insiden Keamanan Siber</h1>
            <p class="text-muted mb-0">Diskominfo Kabupaten Purwakarta</p>
        </div>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pelaporan Insiden</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <form action="{{ route('incident-reports.store') }}" method="POST" enctype="multipart/form-data" id="incidentForm">
            @csrf
            
            <!-- Alert Information -->
            <div class="alert alert-warning border-0 shadow-sm mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                    <div>
                        <h6 class="mb-1">Petunjuk Pengisian</h6>
                        <p class="mb-0 small">Lengkapi semua field yang bertanda (*) wajib diisi. Pastikan informasi yang diberikan akurat dan lengkap.</p>
                    </div>
                </div>
            </div>

            <!-- Informasi Pelapor -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-person-badge me-2"></i>INFORMASI PELAPOR
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="reporter_name" class="form-label fw-semibold">
                                    Nama Lengkap Pelapor <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('reporter_name') is-invalid @enderror" 
                                       id="reporter_name" 
                                       name="reporter_name" 
                                       value="{{ old('reporter_name') }}" 
                                       placeholder="Masukkan nama lengkap"
                                       required>
                                @error('reporter_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="reporter_position" class="form-label fw-semibold">
                                    Jabatan <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('reporter_position') is-invalid @enderror" 
                                       id="reporter_position" 
                                       name="reporter_position" 
                                       value="{{ old('reporter_position') }}" 
                                       placeholder="Masukkan jabatan"
                                       required>
                                @error('reporter_position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="organization" class="form-label fw-semibold">
                                    Nama OPD/Instansi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('organization') is-invalid @enderror" 
                                        id="organization" 
                                        name="organization" 
                                        required>
                                    <option value="">Pilih OPD/Instansi</option>
                                    <option value="Diskominfo" {{ old('organization') == 'Diskominfo' ? 'selected' : '' }}>Dinas Komunikasi dan Informatika</option>
                                    <option value="Sekretariat Daerah" {{ old('organization') == 'Sekretariat Daerah' ? 'selected' : '' }}>Sekretariat Daerah</option>
                                    <option value="Dinas Pendidikan" {{ old('organization') == 'Dinas Pendidikan' ? 'selected' : '' }}>Dinas Pendidikan</option>
                                    <option value="Dinas Kesehatan" {{ old('organization') == 'Dinas Kesehatan' ? 'selected' : '' }}>Dinas Kesehatan</option>
                                    <option value="Dinas Sosial" {{ old('organization') == 'Dinas Sosial' ? 'selected' : '' }}>Dinas Sosial</option>
                                    <option value="RSUD" {{ old('organization') == 'RSUD' ? 'selected' : '' }}>RSUD Purwakarta</option>
                                    <option value="Kecamatan" {{ old('organization') == 'Kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                                    <option value="Kelurahan/Desa" {{ old('organization') == 'Kelurahan/Desa' ? 'selected' : '' }}>Kelurahan/Desa</option>
                                    <option value="Lainnya" {{ old('organization') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('organization')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone_number" class="form-label fw-semibold">
                                    Nomor Telepon <span class="text-danger">*</span>
                                </label>
                                <input type="tel" 
                                       class="form-control @error('phone_number') is-invalid @enderror" 
                                       id="phone_number" 
                                       name="phone_number" 
                                       value="{{ old('phone_number') }}" 
                                       placeholder="08xxxxxxxxxx"
                                       required>
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="email@purwakartakab.go.id"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Insiden -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-danger text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-exclamation-triangle me-2"></i>INFORMASI INSIDEN
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="incident_date" class="form-label fw-semibold">
                                    Tanggal Kejadian <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       class="form-control @error('incident_date') is-invalid @enderror" 
                                       id="incident_date" 
                                       name="incident_date" 
                                       value="{{ old('incident_date') }}" 
                                       required>
                                @error('incident_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="discovery_date" class="form-label fw-semibold">
                                    Tanggal Ditemukan <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       class="form-control @error('discovery_date') is-invalid @enderror" 
                                       id="discovery_date" 
                                       name="discovery_date" 
                                       value="{{ old('discovery_date') }}" 
                                       required>
                                @error('discovery_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="incident_title" class="form-label fw-semibold">
                                    Judul/Nama Insiden <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('incident_title') is-invalid @enderror" 
                                       id="incident_title" 
                                       name="incident_title" 
                                       value="{{ old('incident_title') }}" 
                                       placeholder="Contoh: Serangan Malware pada Server Email"
                                       required>
                                @error('incident_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="incident_type" class="form-label fw-semibold">
                                    Jenis Insiden <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('incident_type') is-invalid @enderror" 
                                        id="incident_type" 
                                        name="incident_type" 
                                        required>
                                    <option value="">Pilih Jenis Insiden</option>
                                    <option value="malware" {{ old('incident_type') == 'malware' ? 'selected' : '' }}>Malware</option>
                                    <option value="phishing" {{ old('incident_type') == 'phishing' ? 'selected' : '' }}>Phishing</option>
                                    <option value="dos_ddos" {{ old('incident_type') == 'dos_ddos' ? 'selected' : '' }}>DoS/DDoS</option>
                                    <option value="unauthorized_access" {{ old('incident_type') == 'unauthorized_access' ? 'selected' : '' }}>Akses Tidak Sah</option>
                                    <option value="data_breach" {{ old('incident_type') == 'data_breach' ? 'selected' : '' }}>Pembobolan Data</option>
                                    <option value="defacement" {{ old('incident_type') == 'defacement' ? 'selected' : '' }}>Defacement Website</option>
                                    <option value="spam" {{ old('incident_type') == 'spam' ? 'selected' : '' }}>Spam</option>
                                    <option value="social_engineering" {{ old('incident_type') == 'social_engineering' ? 'selected' : '' }}>Social Engineering</option>
                                    <option value="system_compromise" {{ old('incident_type') == 'system_compromise' ? 'selected' : '' }}>Kompromi Sistem</option>
                                    <option value="network_intrusion" {{ old('incident_type') == 'network_intrusion' ? 'selected' : '' }}>Intrusi Jaringan</option>
                                    <option value="other" {{ old('incident_type') == 'other' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('incident_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="severity_level" class="form-label fw-semibold">
                                    Tingkat Keparahan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('severity_level') is-invalid @enderror" 
                                        id="severity_level" 
                                        name="severity_level" 
                                        required>
                                    <option value="">Pilih Tingkat Keparahan</option>
                                    <option value="low" {{ old('severity_level') == 'low' ? 'selected' : '' }}>Rendah</option>
                                    <option value="medium" {{ old('severity_level') == 'medium' ? 'selected' : '' }}>Sedang</option>
                                    <option value="high" {{ old('severity_level') == 'high' ? 'selected' : '' }}>Tinggi</option>
                                    <option value="critical" {{ old('severity_level') == 'critical' ? 'selected' : '' }}>Kritis</option>
                                </select>
                                @error('severity_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sistem yang Terdampak -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-warning text-dark py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-hdd-network me-2"></i>SISTEM YANG TERDAMPAK
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="affected_system" class="form-label fw-semibold">
                                    Nama Sistem/Aplikasi <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('affected_system') is-invalid @enderror" 
                                       id="affected_system" 
                                       name="affected_system" 
                                       value="{{ old('affected_system') }}" 
                                       placeholder="Contoh: SIMPEG, Website Resmi, Server Email"
                                       required>
                                @error('affected_system')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="system_owner" class="form-label fw-semibold">
                                    Pemilik Sistem
                                </label>
                                <input type="text" 
                                       class="form-control @error('system_owner') is-invalid @enderror" 
                                       id="system_owner" 
                                       name="system_owner" 
                                       value="{{ old('system_owner') }}" 
                                       placeholder="Admin/PIC Sistem">
                                @error('system_owner')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ip_address" class="form-label fw-semibold">
                                    IP Address
                                </label>
                                <input type="text" 
                                       class="form-control @error('ip_address') is-invalid @enderror" 
                                       id="ip_address" 
                                       name="ip_address" 
                                       value="{{ old('ip_address') }}" 
                                       placeholder="192.168.1.1 atau domain.purwakartakab.go.id">
                                @error('ip_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="operating_system" class="form-label fw-semibold">
                                    Sistem Operasi
                                </label>
                                <select class="form-select @error('operating_system') is-invalid @enderror" 
                                        id="operating_system" 
                                        name="operating_system">
                                    <option value="">Pilih Sistem Operasi</option>
                                    <option value="Windows Server 2016" {{ old('operating_system') == 'Windows Server 2016' ? 'selected' : '' }}>Windows Server 2016</option>
                                    <option value="Windows Server 2019" {{ old('operating_system') == 'Windows Server 2019' ? 'selected' : '' }}>Windows Server 2019</option>
                                    <option value="Windows Server 2022" {{ old('operating_system') == 'Windows Server 2022' ? 'selected' : '' }}>Windows Server 2022</option>
                                    <option value="Ubuntu Server" {{ old('operating_system') == 'Ubuntu Server' ? 'selected' : '' }}>Ubuntu Server</option>
                                    <option value="CentOS" {{ old('operating_system') == 'CentOS' ? 'selected' : '' }}>CentOS</option>
                                    <option value="Red Hat Enterprise Linux" {{ old('operating_system') == 'Red Hat Enterprise Linux' ? 'selected' : '' }}>Red Hat Enterprise Linux</option>
                                    <option value="Other" {{ old('operating_system') == 'Other' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('operating_system')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deskripsi Insiden -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-file-earmark-text me-2"></i>DESKRIPSI INSIDEN
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="incident_description" class="form-label fw-semibold">
                                    Deskripsi Detail Insiden <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('incident_description') is-invalid @enderror" 
                                          id="incident_description" 
                                          name="incident_description" 
                                          rows="5" 
                                          placeholder="Jelaskan secara detail kronologi insiden, gejala yang terlihat, dan dampak yang terjadi..."
                                          required>{{ old('incident_description') }}</textarea>
                                @error('incident_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small class="text-muted">Sertakan informasi: kronologi kejadian, gejala yang terlihat, dampak yang terjadi, dan tindakan awal yang sudah dilakukan</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="initial_actions" class="form-label fw-semibold">
                                    Tindakan Awal yang Telah Dilakukan
                                </label>
                                <textarea class="form-control @error('initial_actions') is-invalid @enderror" 
                                          id="initial_actions" 
                                          name="initial_actions" 
                                          rows="3" 
                                          placeholder="Jelaskan tindakan penanganan awal yang sudah dilakukan (jika ada)...">{{ old('initial_actions') }}</textarea>
                                @error('initial_actions')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="impact_assessment" class="form-label fw-semibold">
                                    Dampak yang Terjadi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('impact_assessment') is-invalid @enderror" 
                                        id="impact_assessment" 
                                        name="impact_assessment" 
                                        required>
                                    <option value="">Pilih Dampak</option>
                                    <option value="no_impact" {{ old('impact_assessment') == 'no_impact' ? 'selected' : '' }}>Tidak Ada Dampak</option>
                                    <option value="minor_disruption" {{ old('impact_assessment') == 'minor_disruption' ? 'selected' : '' }}>Gangguan Kecil</option>
                                    <option value="service_disruption" {{ old('impact_assessment') == 'service_disruption' ? 'selected' : '' }}>Gangguan Layanan</option>
                                    <option value="data_loss" {{ old('impact_assessment') == 'data_loss' ? 'selected' : '' }}>Kehilangan Data</option>
                                    <option value="system_compromise" {{ old('impact_assessment') == 'system_compromise' ? 'selected' : '' }}>Sistem Terkompromi</option>
                                    <option value="financial_loss" {{ old('impact_assessment') == 'financial_loss' ? 'selected' : '' }}>Kerugian Finansial</option>
                                    <option value="reputation_damage" {{ old('impact_assessment') == 'reputation_damage' ? 'selected' : '' }}>Kerusakan Reputasi</option>
                                </select>
                                @error('impact_assessment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="current_status" class="form-label fw-semibold">
                                    Status Sistem Saat Ini <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('current_status') is-invalid @enderror" 
                                        id="current_status" 
                                        name="current_status" 
                                        required>
                                    <option value="">Pilih Status</option>
                                    <option value="normal" {{ old('current_status') == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="partially_affected" {{ old('current_status') == 'partially_affected' ? 'selected' : '' }}>Sebagian Terpengaruh</option>
                                    <option value="fully_compromised" {{ old('current_status') == 'fully_compromised' ? 'selected' : '' }}>Sepenuhnya Terkompromi</option>
                                    <option value="offline" {{ old('current_status') == 'offline' ? 'selected' : '' }}>Offline</option>
                                    <option value="under_investigation" {{ old('current_status') == 'under_investigation' ? 'selected' : '' }}>Dalam Investigasi</option>
                                </select>
                                @error('current_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Bukti -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-paperclip me-2"></i>BUKTI PENDUKUNG
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="evidence_files" class="form-label fw-semibold">
                                    Upload Bukti Insiden
                                </label>
                                <input type="file" 
                                       class="form-control @error('evidence_files') is-invalid @enderror" 
                                       id="evidence_files" 
                                       name="evidence_files[]" 
                                       multiple
                                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt,.log">
                                @error('evidence_files')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small class="text-muted">
                                        <strong>Jenis file yang diizinkan:</strong> JPG, PNG, PDF, DOC, DOCX, TXT, LOG<br>
                                        <strong>Maksimal:</strong> 5 file, masing-masing maksimal 10MB<br>
                                        <strong>Contoh bukti:</strong> Screenshot error, log file, foto kerusakan, laporan antivirus
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="evidence_description" class="form-label fw-semibold">
                                    Keterangan Bukti
                                </label>
                                <textarea class="form-control @error('evidence_description') is-invalid @enderror" 
                                          id="evidence_description" 
                                          name="evidence_description" 
                                          rows="3" 
                                          placeholder="Jelaskan file bukti yang di-upload (opsional)...">{{ old('evidence_description') }}</textarea>
                                @error('evidence_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permintaan Bantuan -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-secondary text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-question-circle me-2"></i>PERMINTAAN BANTUAN
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="assistance_needed" class="form-label fw-semibold">
                                    Jenis Bantuan yang Dibutuhkan <span class="text-danger">*</span>
                                </label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="incident_analysis" id="assistance_analysis">
                                            <label class="form-check-label" for="assistance_analysis">
                                                Analisis Insiden
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="malware_removal" id="assistance_malware">
                                            <label class="form-check-label" for="assistance_malware">
                                                Pembersihan Malware
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="system_recovery" id="assistance_recovery">
                                            <label class="form-check-label" for="assistance_recovery">
                                                Pemulihan Sistem
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="forensic_investigation" id="assistance_forensic">
                                            <label class="form-check-label" for="assistance_forensic">
                                                Investigasi Forensik
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="security_hardening" id="assistance_hardening">
                                            <label class="form-check-label" for="assistance_hardening">
                                                Penguatan Keamanan
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="vulnerability_assessment" id="assistance_vuln">
                                            <label class="form-check-label" for="assistance_vuln">
                                                Assessment Kerentanan
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="training" id="assistance_training">
                                            <label class="form-check-label" for="assistance_training">
                                                Pelatihan Keamanan
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="assistance_needed[]" value="consultation" id="assistance_consultation">
                                            <label class="form-check-label" for="assistance_consultation">
                                                Konsultasi
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('assistance_needed')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="urgency_level" class="form-label fw-semibold">
                                    Tingkat Urgensi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('urgency_level') is-invalid @enderror" 
                                        id="urgency_level" 
                                        name="urgency_level" 
                                        required>
                                    <option value="">Pilih Tingkat Urgensi</option>
                                    <option value="immediate" {{ old('urgency_level') == 'immediate' ? 'selected' : '' }}>Segera (0-4 jam)</option>
                                    <option value="urgent" {{ old('urgency_level') == 'urgent' ? 'selected' : '' }}>Mendesak (1 hari)</option>
                                    <option value="normal" {{ old('urgency_level') == 'normal' ? 'selected' : '' }}>Normal (2-3 hari)</option>
                                    <option value="low" {{ old('urgency_level') == 'low' ? 'selected' : '' }}>Rendah (1 minggu)</option>
                                </select>
                                @error('urgency_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="preferred_contact" class="form-label fw-semibold">
                                    Cara Kontak yang Diinginkan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('preferred_contact') is-invalid @enderror" 
                                        id="preferred_contact" 
                                        name="preferred_contact" 
                                        required>
                                    <option value="">Pilih Cara Kontak</option>
                                    <option value="email" {{ old('preferred_contact') == 'email' ? 'selected' : '' }}>Email</option>
                                    <option value="phone" {{ old('preferred_contact') == 'phone' ? 'selected' : '' }}>Telepon</option>
                                    <option value="whatsapp" {{ old('preferred_contact') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                    <option value="onsite" {{ old('preferred_contact') == 'onsite' ? 'selected' : '' }}>Kunjungan Langsung</option>
                                </select>
                                @error('preferred_contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="additional_notes" class="form-label fw-semibold">
                                    Catatan Tambahan
                                </label>
                                <textarea class="form-control @error('additional_notes') is-invalid @enderror" 
                                          id="additional_notes" 
                                          name="additional_notes" 
                                          rows="3" 
                                          placeholder="Informasi tambahan yang perlu diketahui tim CSIRT...">{{ old('additional_notes') }}</textarea>
                                @error('additional_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pernyataan -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-shield-check me-2"></i>PERNYATAAN PELAPOR
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input @error('agreement') is-invalid @enderror" 
                               type="checkbox" 
                               name="agreement" 
                               id="agreement" 
                               value="1" 
                               {{ old('agreement') ? 'checked' : '' }}
                               required>
                        <label class="form-check-label" for="agreement">
                            <strong>Saya menyatakan bahwa:</strong>
                            <ul class="mt-2 mb-0">
                                <li>Informasi yang saya berikan adalah benar dan akurat</li>
                                <li>Saya mengizinkan tim CSIRT untuk mengakses sistem yang terdampak untuk keperluan investigasi</li>
                                <li>Saya akan bekerja sama dalam proses penanganan insiden</li>
                                <li>Saya memahami bahwa informasi ini akan dijaga kerahasiaannya</li>
                            </ul>
                        </label>
                        @error('agreement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-danger btn-lg" id="submitBtn">
                            <i class="bi bi-send me-2"></i>Kirim Laporan Insiden
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('incidentForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        const assistanceCheckboxes = document.querySelectorAll('input[name="assistance_needed[]"]:checked');
        if (assistanceCheckboxes.length === 0) {
            e.preventDefault();
            alert('Silakan pilih minimal satu jenis bantuan yang dibutuhkan.');
            return false;
        }
        
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
        submitBtn.disabled = true;
    });
    
    // Auto-fill discovery date based on incident date
    const incidentDate = document.getElementById('incident_date');
    const discoveryDate = document.getElementById('discovery_date');
    
    incidentDate.addEventListener('change', function() {
        if (!discoveryDate.value) {
            discoveryDate.value = this.value;
        }
    });
});
</script>
@endsection