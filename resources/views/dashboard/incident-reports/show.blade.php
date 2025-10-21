@extends('layouts.app')

@section('title', 'Detail Laporan Insiden - ' . $report->report_number)

@section('content')
<div class="container-fluid">
    <!-- Header dengan informasi status -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-gradient-danger text-white py-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-1">
                                <i class="fas fa-shield-alt me-2"></i>
                                {{ $report->incident_title }}
                            </h3>
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge bg-light text-dark fs-6">{{ $report->report_number }}</span>
                                @php
                                    $severityColors = [
                                        'low' => 'success',
                                        'medium' => 'warning', 
                                        'high' => 'danger',
                                        'critical' => 'dark'
                                    ];
                                    $urgencyColors = [
                                        'low' => 'success',
                                        'normal' => 'info',
                                        'urgent' => 'warning',
                                        'immediate' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $severityColors[$report->severity_level] ?? 'secondary' }} fs-6">
                                    {{ $report->severity_level_display }}
                                </span>
                                <span class="badge bg-{{ $urgencyColors[$report->urgency_level] ?? 'secondary' }} fs-6">
                                    {{ $report->urgency_level_display }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="btn-group" role="group">
                                <a href="{{ route('incident-reports.index') }}" class="btn btn-light">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali
                                </a>
                                <a href="{{ route('incident-reports.edit', $report) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <button type="button" class="btn btn-info" onclick="window.print()">
                                    <i class="fas fa-print me-1"></i> Print
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Kolom kiri - Informasi utama -->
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
                                <label class="text-muted small">Nama Lengkap</label>
                                <p class="fw-bold mb-1">{{ $report->reporter_name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Jabatan</label>
                                <p class="mb-1">{{ $report->reporter_position }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Organisasi</label>
                                <p class="mb-1">{{ $report->organization }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">Nomor Telepon</label>
                                <p class="mb-1">
                                    <a href="tel:{{ $report->phone_number }}" class="text-decoration-none">
                                        <i class="fas fa-phone me-1"></i>{{ $report->phone_number }}
                                    </a>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Email</label>
                                <p class="mb-1">
                                    <a href="mailto:{{ $report->email }}" class="text-decoration-none">
                                        <i class="fas fa-envelope me-1"></i>{{ $report->email }}
                                    </a>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Kontak Disukai</label>
                                <p class="mb-1">
                                    <span class="badge bg-info">{{ ucfirst($report->preferred_contact) }}</span>
                                </p>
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
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Jenis Insiden</label>
                            <p class="fw-bold mb-1">{{ $report->incident_type_display }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Sistem Terdampak</label>
                            <p class="fw-bold mb-1">{{ $report->affected_system }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal Kejadian</label>
                            <p class="mb-1">
                                <i class="fas fa-calendar-times text-danger me-1"></i>
                                {{ \Carbon\Carbon::parse($report->incident_date)->format('d F Y, H:i') }} WIB
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal Ditemukan</label>
                            <p class="mb-1">
                                <i class="fas fa-calendar-check text-warning me-1"></i>
                                {{ \Carbon\Carbon::parse($report->discovery_date)->format('d F Y, H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Deskripsi Insiden</label>
                        <div class="bg-light p-3 border-start border-4 border-danger">
                            <p class="mb-0" style="white-space: pre-line;">{{ $report->incident_description }}</p>
                        </div>
                    </div>

                    @if($report->initial_actions)
                    <div class="mb-3">
                        <label class="text-muted small">Tindakan Awal yang Dilakukan</label>
                        <div class="bg-light p-3 border-start border-4 border-info">
                            <p class="mb-0" style="white-space: pre-line;">{{ $report->initial_actions }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Dampak dan Status -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Dampak dan Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">Penilaian Dampak</label>
                                <p class="fw-bold mb-1">{{ ucfirst(str_replace('_', ' ', $report->impact_assessment)) }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Status Sistem Saat Ini</label>
                                <p class="fw-bold mb-1">{{ ucfirst(str_replace('_', ' ', $report->current_status)) }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if($report->ip_address)
                            <div class="mb-3">
                                <label class="text-muted small">IP Address</label>
                                <p class="mb-1 font-monospace">{{ $report->ip_address }}</p>
                            </div>
                            @endif
                            @if($report->operating_system)
                            <div class="mb-3">
                                <label class="text-muted small">Sistem Operasi</label>
                                <p class="mb-1">{{ $report->operating_system }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bukti dan Dokumentasi -->
            @if($report->evidence_files && count($report->evidence_files) > 0)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-paperclip me-2"></i>Bukti Pendukung
                    </h5>
                </div>
                <div class="card-body">
                    @if($report->evidence_description)
                    <div class="mb-3">
                        <label class="text-muted small">Keterangan Bukti</label>
                        <p class="mb-3">{{ $report->evidence_description }}</p>
                    </div>
                    @endif
                    
                    <div class="row">
                        @foreach($report->evidence_files as $index => $file)
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-file-alt text-primary me-2"></i>
                                    <span class="fw-bold">File {{ $index + 1 }}</span>
                                </div>
                                <p class="small text-muted mb-2">{{ basename($file) }}</p>
                                <a href="{{ Storage::url($file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if($report->additional_notes)
            <!-- Catatan Tambahan -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-sticky-note me-2"></i>Catatan Tambahan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="bg-light p-3 border-start border-4 border-info">
                        <p class="mb-0" style="white-space: pre-line;">{{ $report->additional_notes }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Kolom kanan - Informasi bantuan dan timeline -->
        <div class="col-lg-4">
            <!-- Bantuan yang Dibutuhkan -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-hands-helping me-2"></i>Bantuan Dibutuhkan
                    </h5>
                </div>
                <div class="card-body">
                    @if($report->assistance_needed && count($report->assistance_needed) > 0)
                    <div class="list-group list-group-flush">
                        @foreach($report->assistance_needed as $assistance)
                        <div class="list-group-item border-0 px-0">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            {{ ucfirst(str_replace('_', ' ', $assistance)) }}
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted mb-0">Tidak ada bantuan khusus yang diminta</p>
                    @endif
                </div>
            </div>

            <!-- Timeline Laporan -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Laporan Dibuat</h6>
                                <p class="small text-muted mb-0">
                                    {{ $report->created_at->format('d F Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Insiden Terjadi</h6>
                                <p class="small text-muted mb-0">
                                    {{ \Carbon\Carbon::parse($report->incident_date)->format('d F Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Insiden Ditemukan</h6>
                                <p class="small text-muted mb-0">
                                    {{ \Carbon\Carbon::parse($report->discovery_date)->format('d F Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Tracking -->
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>Status Tracking
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-success" type="button">
                            <i class="fas fa-play me-2"></i>Mulai Investigasi
                        </button>
                        <button class="btn btn-outline-warning" type="button">
                            <i class="fas fa-phone me-2"></i>Hubungi Pelapor
                        </button>
                        <button class="btn btn-outline-info" type="button">
                            <i class="fas fa-clipboard-check me-2"></i>Update Status
                        </button>
                        <button class="btn btn-outline-danger" type="button">
                            <i class="fas fa-exclamation-triangle me-2"></i>Eskalasi
                        </button>
                    </div>
                    
                    <hr class="my-3">
                    
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>
                            Dilaporkan oleh: {{ $report->user->name ?? 'Guest' }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.timeline-content {
    padding-left: 10px;
}

@media print {
    .btn-group, .card-header .btn, .btn {
        display: none !important;
    }
    
    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }
    
    .bg-gradient-danger, .bg-danger {
        background: #dc3545 !important;
        -webkit-print-color-adjust: exact;
    }
    
    .text-white {
        color: white !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>
@endsection