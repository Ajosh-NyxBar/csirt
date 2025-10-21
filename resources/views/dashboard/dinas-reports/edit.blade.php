@extends('dashboard.layouts.main')

@section('container')
<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div class="d-flex align-items-center">
        <div class="bg-warning bg-gradient rounded-circle p-2 me-3">
            <i class="bi bi-pencil text-white"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 text-warning fw-bold">Edit Laporan Dinas</h1>
            <p class="text-muted mb-0">{{ $dinasReport->report_number }}</p>
        </div>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dinas-reports.index') }}" class="text-decoration-none">Laporan Dinas</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dinas-reports.show', $dinasReport) }}" class="text-decoration-none">{{ $dinasReport->report_number }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <form action="{{ route('dinas-reports.update', $dinasReport) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Report Summary Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle text-primary me-2"></i>Ringkasan Laporan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted fw-semibold">Judul</label>
                            <p class="mb-0 fw-bold">{{ $dinasReport->title }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Dinas</label>
                            <p class="mb-0">{{ $dinasReport->dinas_name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Bidang</label>
                            <p class="mb-0">{{ $dinasReport->field_type_display }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Prioritas</label>
                            <span class="badge bg-{{ $dinasReport->priority_color }}">
                                {{ ucfirst($dinasReport->priority) }}
                            </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Tanggal Laporan</label>
                            <p class="mb-0">{{ $dinasReport->created_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Update Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-gear text-primary me-2"></i>Update Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">
                                    Status Laporan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="open" {{ $dinasReport->status == 'open' ? 'selected' : '' }}>
                                        Baru (Belum Ditangani)
                                    </option>
                                    <option value="in_progress" {{ $dinasReport->status == 'in_progress' ? 'selected' : '' }}>
                                        Sedang Diproses
                                    </option>
                                    <option value="investigating" {{ $dinasReport->status == 'investigating' ? 'selected' : '' }}>
                                        Sedang Dianalisis - Mengidentifikasi masalah
                                    </option>
                                    <option value="coordinating" {{ $dinasReport->status == 'coordinating' ? 'selected' : '' }}>
                                        Sedang Koordinasi - Menghubungi pihak terkait
                                    </option>
                                    <option value="implementing" {{ $dinasReport->status == 'implementing' ? 'selected' : '' }}>
                                        Sedang Implementasi - Menjalankan solusi
                                    </option>
                                    <option value="testing" {{ $dinasReport->status == 'testing' ? 'selected' : '' }}>
                                        Sedang Pengujian - Memverifikasi solusi
                                    </option>
                                    <option value="resolved" {{ $dinasReport->status == 'resolved' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                    <option value="closed" {{ $dinasReport->status == 'closed' ? 'selected' : '' }}>
                                        Ditutup
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small class="text-muted">
                                        Ubah status sesuai dengan perkembangan penanganan laporan
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="admin_notes" class="form-label fw-semibold">
                                    Catatan Admin
                                </label>
                                <textarea class="form-control @error('admin_notes') is-invalid @enderror" 
                                          id="admin_notes" 
                                          name="admin_notes" 
                                          rows="5" 
                                          placeholder="Tambahkan catatan, update progress, atau instruksi...">{{ old('admin_notes', $dinasReport->admin_notes) }}</textarea>
                                @error('admin_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small class="text-muted">
                                        Catatan ini akan terlihat oleh pelapor dan dapat membantu memberikan informasi tentang perkembangan penanganan
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Information Display -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-file-earmark-text text-primary me-2"></i>Deskripsi Masalah
                    </h6>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-light rounded">
                        {!! nl2br(e($dinasReport->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Incident Response Tracking -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-shield-check text-primary me-2"></i>Incident Response Tracking
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Identification Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #28a745 !important;">
                        <h6 class="fw-bold text-success mb-3">
                            <i class="bi bi-search me-2"></i>Identification
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="incident_date" class="form-label fw-semibold">Tanggal Insiden</label>
                                <input type="date" 
                                       class="form-control @error('incident_date') is-invalid @enderror" 
                                       id="incident_date" 
                                       name="incident_date" 
                                       value="{{ old('incident_date', $dinasReport->incident_date ? $dinasReport->incident_date->format('Y-m-d') : '') }}">
                                @error('incident_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="receiver_name" class="form-label fw-semibold">Penerima Laporan</label>
                                <input type="text" 
                                       class="form-control @error('receiver_name') is-invalid @enderror" 
                                       id="receiver_name" 
                                       name="receiver_name" 
                                       value="{{ old('receiver_name', $dinasReport->receiver_name ?? 'Admin CSIRT') }}">
                                @error('receiver_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Containment Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #ffc107 !important;">
                        <h6 class="fw-bold text-warning mb-3">
                            <i class="bi bi-shield-slash me-2"></i>Containment
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cause_analysis" class="form-label fw-semibold">Analisis Penyebab</label>
                                <textarea class="form-control @error('cause_analysis') is-invalid @enderror" 
                                          id="cause_analysis" 
                                          name="cause_analysis" 
                                          rows="3" 
                                          placeholder="Analisis penyebab masalah...">{{ old('cause_analysis', $dinasReport->cause_analysis) }}</textarea>
                                @error('cause_analysis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="impact_analysis" class="form-label fw-semibold">Dampak Insiden</label>
                                <textarea class="form-control @error('impact_analysis') is-invalid @enderror" 
                                          id="impact_analysis" 
                                          name="impact_analysis" 
                                          rows="3" 
                                          placeholder="Analisis dampak yang terjadi...">{{ old('impact_analysis', $dinasReport->impact_analysis) }}</textarea>
                                @error('impact_analysis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Eradication Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #fd7e14 !important;">
                        <h6 class="fw-bold text-warning mb-3">
                            <i class="bi bi-tools me-2"></i>Eradication
                        </h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="incident_category" class="form-label fw-semibold">Kategori Insiden</label>
                                <select class="form-select @error('incident_category') is-invalid @enderror" 
                                        id="incident_category" 
                                        name="incident_category">
                                    <option value="">Pilih Kategori</option>
                                    <option value="Jaringan" {{ old('incident_category', $dinasReport->incident_category) == 'Jaringan' ? 'selected' : '' }}>Jaringan</option>
                                    <option value="Keamanan Siber" {{ old('incident_category', $dinasReport->incident_category) == 'Keamanan Siber' ? 'selected' : '' }}>Keamanan Siber</option>
                                    <option value="Aplikasi" {{ old('incident_category', $dinasReport->incident_category) == 'Aplikasi' ? 'selected' : '' }}>Aplikasi</option>
                                    <option value="Hardware" {{ old('incident_category', $dinasReport->incident_category) == 'Hardware' ? 'selected' : '' }}>Hardware</option>
                                    <option value="Software" {{ old('incident_category', $dinasReport->incident_category) == 'Software' ? 'selected' : '' }}>Software</option>
                                </select>
                                @error('incident_category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="corrective_action" class="form-label fw-semibold">Tindakan Koreksi</label>
                                <textarea class="form-control @error('corrective_action') is-invalid @enderror" 
                                          id="corrective_action" 
                                          name="corrective_action" 
                                          rows="3" 
                                          placeholder="Tindakan yang diambil untuk mengatasi masalah...">{{ old('corrective_action', $dinasReport->corrective_action) }}</textarea>
                                @error('corrective_action')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="control_date" class="form-label fw-semibold">Tanggal Pengendalian</label>
                                <input type="date" 
                                       class="form-control @error('control_date') is-invalid @enderror" 
                                       id="control_date" 
                                       name="control_date" 
                                       value="{{ old('control_date', $dinasReport->control_date ? $dinasReport->control_date->format('Y-m-d') : '') }}">
                                @error('control_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Recovery Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #6f42c1 !important;">
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-arrow-repeat me-2"></i>Recovery
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="root_cause" class="form-label fw-semibold">Root Cause</label>
                                <textarea class="form-control @error('root_cause') is-invalid @enderror" 
                                          id="root_cause" 
                                          name="root_cause" 
                                          rows="3" 
                                          placeholder="Akar permasalahan utama...">{{ old('root_cause', $dinasReport->root_cause) }}</textarea>
                                @error('root_cause')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="corrective_measures" class="form-label fw-semibold">Tindakan Korektif</label>
                                <textarea class="form-control @error('corrective_measures') is-invalid @enderror" 
                                          id="corrective_measures" 
                                          name="corrective_measures" 
                                          rows="3" 
                                          placeholder="Tindakan perbaikan dan pencegahan...">{{ old('corrective_measures', $dinasReport->corrective_measures) }}</textarea>
                                @error('corrective_measures')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="corrective_completion_date" class="form-label fw-semibold">Tanggal Selesai Korektif</label>
                                <input type="date" 
                                       class="form-control @error('corrective_completion_date') is-invalid @enderror" 
                                       id="corrective_completion_date" 
                                       name="corrective_completion_date" 
                                       value="{{ old('corrective_completion_date', $dinasReport->corrective_completion_date ? $dinasReport->corrective_completion_date->format('Y-m-d') : '') }}">
                                @error('corrective_completion_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="pic_name" class="form-label fw-semibold">Nama PIC Perbaikan</label>
                                <input type="text" 
                                       class="form-control @error('pic_name') is-invalid @enderror" 
                                       id="pic_name" 
                                       name="pic_name" 
                                       value="{{ old('pic_name', $dinasReport->pic_name) }}" 
                                       placeholder="Person In Charge untuk perbaikan">
                                @error('pic_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="lesson_learned" class="form-label fw-semibold">Lesson Learned</label>
                                <textarea class="form-control @error('lesson_learned') is-invalid @enderror" 
                                          id="lesson_learned" 
                                          name="lesson_learned" 
                                          rows="3" 
                                          placeholder="Pelajaran yang diperoleh dari insiden...">{{ old('lesson_learned', $dinasReport->lesson_learned) }}</textarea>
                                @error('lesson_learned')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($dinasReport->attachments && count($dinasReport->attachments) > 0)
            <!-- Attachments Display -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-paperclip text-primary me-2"></i>Lampiran
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($dinasReport->attachments as $index => $attachment)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="me-3">
                                    @if(str_contains($attachment['mime_type'], 'image'))
                                        <i class="bi bi-image text-primary fs-4"></i>
                                    @elseif(str_contains($attachment['mime_type'], 'pdf'))
                                        <i class="bi bi-filetype-pdf text-danger fs-4"></i>
                                    @else
                                        <i class="bi bi-file-earmark text-info fs-4"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-1 fw-semibold">{{ $attachment['original_name'] }}</p>
                                    <small class="text-muted">{{ number_format($attachment['size'] / 1024, 2) }} KB</small>
                                </div>
                                <div>
                                    <a href="{{ Storage::url($attachment['path']) }}" 
                                       class="btn btn-sm btn-outline-primary"
                                       target="_blank">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Form Actions -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dinas-reports.show', $dinasReport) }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-2"></i>Update Status
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection