@extends('layouts.app')

@section('title', 'Edit Laporan Insiden - ' . $report->report_number)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-gradient-warning text-dark py-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-1">
                                <i class="fas fa-edit me-2"></i>
                                Edit Laporan Insiden
                            </h3>
                            <p class="mb-0 opacity-75">{{ $report->report_number }} - {{ $report->incident_title }}</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('incident-reports.show', $report) }}" class="btn btn-outline-dark">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('incident-reports.update', $report) }}" method="POST" enctype="multipart/form-data" id="incidentReportForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Informasi Pelapor -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Informasi Pelapor
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="reporter_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('reporter_name') is-invalid @enderror" 
                                           id="reporter_name" name="reporter_name" 
                                           value="{{ old('reporter_name', $report->reporter_name) }}" required>
                                    @error('reporter_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="reporter_position" class="form-label">Jabatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('reporter_position') is-invalid @enderror" 
                                           id="reporter_position" name="reporter_position" 
                                           value="{{ old('reporter_position', $report->reporter_position) }}" required>
                                    @error('reporter_position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="organization" class="form-label">Organisasi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('organization') is-invalid @enderror" 
                                           id="organization" name="organization" 
                                           value="{{ old('organization', $report->organization) }}" required>
                                    @error('organization')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone_number" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                                           id="phone_number" name="phone_number" 
                                           value="{{ old('phone_number', $report->phone_number) }}" required>
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" 
                                           value="{{ old('email', $report->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="preferred_contact" class="form-label">Kontak yang Disukai <span class="text-danger">*</span></label>
                                    <select class="form-select @error('preferred_contact') is-invalid @enderror" 
                                            id="preferred_contact" name="preferred_contact" required>
                                        <option value="">Pilih Kontak...</option>
                                        <option value="email" {{ old('preferred_contact', $report->preferred_contact) == 'email' ? 'selected' : '' }}>Email</option>
                                        <option value="phone" {{ old('preferred_contact', $report->preferred_contact) == 'phone' ? 'selected' : '' }}>Telepon</option>
                                        <option value="whatsapp" {{ old('preferred_contact', $report->preferred_contact) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                    </select>
                                    @error('preferred_contact')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Insiden -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>Detail Insiden
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="incident_title" class="form-label">Judul Insiden <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('incident_title') is-invalid @enderror" 
                                   id="incident_title" name="incident_title" 
                                   value="{{ old('incident_title', $report->incident_title) }}" required>
                            @error('incident_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="incident_type" class="form-label">Jenis Insiden <span class="text-danger">*</span></label>
                                    <select class="form-select @error('incident_type') is-invalid @enderror" 
                                            id="incident_type" name="incident_type" required>
                                        <option value="">Pilih Jenis Insiden...</option>
                                        <option value="malware_infection" {{ old('incident_type', $report->incident_type) == 'malware_infection' ? 'selected' : '' }}>Infeksi Malware</option>
                                        <option value="unauthorized_access" {{ old('incident_type', $report->incident_type) == 'unauthorized_access' ? 'selected' : '' }}>Akses Tidak Sah</option>
                                        <option value="data_breach" {{ old('incident_type', $report->incident_type) == 'data_breach' ? 'selected' : '' }}>Pelanggaran Data</option>
                                        <option value="ddos_attack" {{ old('incident_type', $report->incident_type) == 'ddos_attack' ? 'selected' : '' }}>Serangan DDoS</option>
                                        <option value="phishing" {{ old('incident_type', $report->incident_type) == 'phishing' ? 'selected' : '' }}>Phishing</option>
                                        <option value="website_defacement" {{ old('incident_type', $report->incident_type) == 'website_defacement' ? 'selected' : '' }}>Defacement Website</option>
                                        <option value="social_engineering" {{ old('incident_type', $report->incident_type) == 'social_engineering' ? 'selected' : '' }}>Social Engineering</option>
                                        <option value="ransomware" {{ old('incident_type', $report->incident_type) == 'ransomware' ? 'selected' : '' }}>Ransomware</option>
                                        <option value="system_compromise" {{ old('incident_type', $report->incident_type) == 'system_compromise' ? 'selected' : '' }}>Kompromi Sistem</option>
                                        <option value="insider_threat" {{ old('incident_type', $report->incident_type) == 'insider_threat' ? 'selected' : '' }}>Ancaman Internal</option>
                                        <option value="other" {{ old('incident_type', $report->incident_type) == 'other' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('incident_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="affected_system" class="form-label">Sistem yang Terdampak <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('affected_system') is-invalid @enderror" 
                                           id="affected_system" name="affected_system" 
                                           value="{{ old('affected_system', $report->affected_system) }}" 
                                           placeholder="Contoh: Web Server, Database, Email Server" required>
                                    @error('affected_system')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="incident_date" class="form-label">Tanggal Kejadian <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control @error('incident_date') is-invalid @enderror" 
                                           id="incident_date" name="incident_date" 
                                           value="{{ old('incident_date', $report->incident_date ? \Carbon\Carbon::parse($report->incident_date)->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('incident_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="discovery_date" class="form-label">Tanggal Ditemukan <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control @error('discovery_date') is-invalid @enderror" 
                                           id="discovery_date" name="discovery_date" 
                                           value="{{ old('discovery_date', $report->discovery_date ? \Carbon\Carbon::parse($report->discovery_date)->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('discovery_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="severity_level" class="form-label">Tingkat Keparahan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('severity_level') is-invalid @enderror" 
                                            id="severity_level" name="severity_level" required>
                                        <option value="">Pilih Tingkat Keparahan...</option>
                                        <option value="low" {{ old('severity_level', $report->severity_level) == 'low' ? 'selected' : '' }}>Rendah</option>
                                        <option value="medium" {{ old('severity_level', $report->severity_level) == 'medium' ? 'selected' : '' }}>Sedang</option>
                                        <option value="high" {{ old('severity_level', $report->severity_level) == 'high' ? 'selected' : '' }}>Tinggi</option>
                                        <option value="critical" {{ old('severity_level', $report->severity_level) == 'critical' ? 'selected' : '' }}>Kritis</option>
                                    </select>
                                    @error('severity_level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="urgency_level" class="form-label">Tingkat Urgensi <span class="text-danger">*</span></label>
                                    <select class="form-select @error('urgency_level') is-invalid @enderror" 
                                            id="urgency_level" name="urgency_level" required>
                                        <option value="">Pilih Tingkat Urgensi...</option>
                                        <option value="low" {{ old('urgency_level', $report->urgency_level) == 'low' ? 'selected' : '' }}>Rendah</option>
                                        <option value="normal" {{ old('urgency_level', $report->urgency_level) == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="urgent" {{ old('urgency_level', $report->urgency_level) == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                                        <option value="immediate" {{ old('urgency_level', $report->urgency_level) == 'immediate' ? 'selected' : '' }}>Segera</option>
                                    </select>
                                    @error('urgency_level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="incident_description" class="form-label">Deskripsi Detail Insiden <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('incident_description') is-invalid @enderror" 
                                      id="incident_description" name="incident_description" rows="4" required 
                                      placeholder="Jelaskan secara detail kronologi insiden, dampak yang terjadi, dan kondisi saat ini...">{{ old('incident_description', $report->incident_description) }}</textarea>
                            @error('incident_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="initial_actions" class="form-label">Tindakan Awal yang Dilakukan</label>
                            <textarea class="form-control @error('initial_actions') is-invalid @enderror" 
                                      id="initial_actions" name="initial_actions" rows="3" 
                                      placeholder="Deskripsikan tindakan yang sudah dilakukan untuk mengatasi insiden ini...">{{ old('initial_actions', $report->initial_actions) }}</textarea>
                            @error('initial_actions')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Sistem Terdampak -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-server me-2"></i>Sistem Terdampak
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ip_address" class="form-label">Alamat IP</label>
                                    <input type="text" class="form-control @error('ip_address') is-invalid @enderror" 
                                           id="ip_address" name="ip_address" 
                                           value="{{ old('ip_address', $report->ip_address) }}" 
                                           placeholder="Contoh: 192.168.1.100">
                                    @error('ip_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="operating_system" class="form-label">Sistem Operasi</label>
                                    <input type="text" class="form-control @error('operating_system') is-invalid @enderror" 
                                           id="operating_system" name="operating_system" 
                                           value="{{ old('operating_system', $report->operating_system) }}" 
                                           placeholder="Contoh: Windows Server 2019, Ubuntu 20.04">
                                    @error('operating_system')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="impact_assessment" class="form-label">Penilaian Dampak <span class="text-danger">*</span></label>
                                    <select class="form-select @error('impact_assessment') is-invalid @enderror" 
                                            id="impact_assessment" name="impact_assessment" required>
                                        <option value="">Pilih Penilaian Dampak...</option>
                                        <option value="no_impact" {{ old('impact_assessment', $report->impact_assessment) == 'no_impact' ? 'selected' : '' }}>Tidak Ada Dampak</option>
                                        <option value="minor_impact" {{ old('impact_assessment', $report->impact_assessment) == 'minor_impact' ? 'selected' : '' }}>Dampak Kecil</option>
                                        <option value="moderate_impact" {{ old('impact_assessment', $report->impact_assessment) == 'moderate_impact' ? 'selected' : '' }}>Dampak Sedang</option>
                                        <option value="major_impact" {{ old('impact_assessment', $report->impact_assessment) == 'major_impact' ? 'selected' : '' }}>Dampak Besar</option>
                                        <option value="severe_impact" {{ old('impact_assessment', $report->impact_assessment) == 'severe_impact' ? 'selected' : '' }}>Dampak Parah</option>
                                    </select>
                                    @error('impact_assessment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="current_status" class="form-label">Status Sistem Saat Ini <span class="text-danger">*</span></label>
                                    <select class="form-select @error('current_status') is-invalid @enderror" 
                                            id="current_status" name="current_status" required>
                                        <option value="">Pilih Status...</option>
                                        <option value="operational" {{ old('current_status', $report->current_status) == 'operational' ? 'selected' : '' }}>Operasional</option>
                                        <option value="degraded" {{ old('current_status', $report->current_status) == 'degraded' ? 'selected' : '' }}>Menurun</option>
                                        <option value="partial_outage" {{ old('current_status', $report->current_status) == 'partial_outage' ? 'selected' : '' }}>Sebagian Down</option>
                                        <option value="full_outage" {{ old('current_status', $report->current_status) == 'full_outage' ? 'selected' : '' }}>Sepenuhnya Down</option>
                                        <option value="unknown" {{ old('current_status', $report->current_status) == 'unknown' ? 'selected' : '' }}>Tidak Diketahui</option>
                                    </select>
                                    @error('current_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bukti Pendukung -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-paperclip me-2"></i>Bukti Pendukung
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($report->evidence_files && count($report->evidence_files) > 0)
                        <div class="mb-3">
                            <label class="form-label">File yang Sudah Diupload</label>
                            <div class="row">
                                @foreach($report->evidence_files as $index => $file)
                                <div class="col-md-6 mb-2">
                                    <div class="border rounded p-2 d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-alt text-primary me-2"></i>
                                            <span class="small">{{ basename($file) }}</span>
                                        </div>
                                        <a href="{{ Storage::url($file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="evidence_files" class="form-label">Upload File Baru (Opsional)</label>
                            <input type="file" class="form-control @error('evidence_files.*') is-invalid @enderror" 
                                   id="evidence_files" name="evidence_files[]" multiple 
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt,.zip">
                            <div class="form-text">
                                Format yang didukung: JPG, PNG, PDF, DOC, DOCX, TXT, ZIP. Maksimal 5 file, masing-masing 10MB.
                            </div>
                            @error('evidence_files.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="evidence_description" class="form-label">Keterangan Bukti</label>
                            <textarea class="form-control @error('evidence_description') is-invalid @enderror" 
                                      id="evidence_description" name="evidence_description" rows="2" 
                                      placeholder="Jelaskan keterangan file bukti yang diupload...">{{ old('evidence_description', $report->evidence_description) }}</textarea>
                            @error('evidence_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-sticky-note me-2"></i>Catatan Tambahan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="additional_notes" class="form-label">Catatan Tambahan</label>
                            <textarea class="form-control @error('additional_notes') is-invalid @enderror" 
                                      id="additional_notes" name="additional_notes" rows="3" 
                                      placeholder="Tambahkan informasi penting lainnya yang belum tercover di atas...">{{ old('additional_notes', $report->additional_notes) }}</textarea>
                            @error('additional_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Bantuan yang Dibutuhkan -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-hands-helping me-2"></i>Bantuan yang Dibutuhkan
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $assistanceOptions = [
                                'technical_analysis' => 'Analisis Teknis',
                                'incident_response' => 'Respon Insiden',
                                'forensic_investigation' => 'Investigasi Forensik',
                                'malware_analysis' => 'Analisis Malware',
                                'vulnerability_assessment' => 'Assessment Kerentanan',
                                'system_recovery' => 'Pemulihan Sistem',
                                'security_consultation' => 'Konsultasi Keamanan',
                                'training_awareness' => 'Pelatihan & Awareness',
                                'communication_coordination' => 'Komunikasi & Koordinasi',
                                'documentation_reporting' => 'Dokumentasi & Pelaporan'
                            ];
                            $selectedAssistance = old('assistance_needed', $report->assistance_needed ?? []);
                        @endphp

                        @foreach($assistanceOptions as $value => $label)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" 
                                   name="assistance_needed[]" value="{{ $value }}" 
                                   id="assistance_{{ $value }}"
                                   {{ in_array($value, $selectedAssistance) ? 'checked' : '' }}>
                            <label class="form-check-label" for="assistance_{{ $value }}">
                                {{ $label }}
                            </label>
                        </div>
                        @endforeach

                        @error('assistance_needed')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save me-2"></i>Update Laporan
                            </button>
                            <a href="{{ route('incident-reports.show', $report) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('incidentReportForm');
    
    form.addEventListener('submit', function(e) {
        const requiredFields = [
            'reporter_name', 'reporter_position', 'organization', 
            'phone_number', 'email', 'preferred_contact',
            'incident_title', 'incident_type', 'affected_system',
            'incident_date', 'discovery_date', 'severity_level', 
            'urgency_level', 'incident_description', 'impact_assessment', 
            'current_status'
        ];
        
        let isValid = true;
        
        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (field && !field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else if (field) {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Silakan lengkapi semua field yang wajib diisi (bertanda *)');
            return false;
        }
    });
    
    // Remove validation styling on input
    document.querySelectorAll('input, select, textarea').forEach(function(element) {
        element.addEventListener('input', function() {
            this.classList.remove('is-invalid');
        });
    });
});
</script>
@endsection