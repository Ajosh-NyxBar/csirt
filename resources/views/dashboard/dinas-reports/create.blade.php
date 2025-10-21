@extends('dashboard.layouts.main')

@section('container')
<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div class="d-flex align-items-center">
        <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
            <i class="bi bi-plus-circle text-white"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 text-primary fw-bold">Buat Laporan Dinas</h1>
            <p class="text-muted mb-0">Buat laporan baru untuk dinas/instansi</p>
        </div>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dinas-reports.index') }}" class="text-decoration-none">Laporan Dinas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Buat Baru</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <form action="{{ route('dinas-reports.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Report Information Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-file-earmark-text text-primary me-2"></i>Informasi Laporan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">
                                    Judul Laporan <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title') }}" 
                                       placeholder="Masukkan judul laporan"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="field_type" class="form-label fw-semibold">
                                    Bidang <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('field_type') is-invalid @enderror" 
                                        id="field_type" 
                                        name="field_type" 
                                        required>
                                    <option value="">Pilih Bidang</option>
                                    <option value="jaringan" {{ old('field_type') == 'jaringan' ? 'selected' : '' }}>Jaringan</option>
                                    <option value="cyber" {{ old('field_type') == 'cyber' ? 'selected' : '' }}>Keamanan Siber</option>
                                    <option value="aplikasi" {{ old('field_type') == 'aplikasi' ? 'selected' : '' }}>Aplikasi</option>
                                </select>
                                @error('field_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="priority" class="form-label fw-semibold">
                                    Prioritas <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('priority') is-invalid @enderror" 
                                        id="priority" 
                                        name="priority" 
                                        required>
                                    <option value="">Pilih Prioritas</option>
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Rendah</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Sedang</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Tinggi</option>
                                    <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Kritis</option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">
                                    Deskripsi Masalah <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="5" 
                                          placeholder="Jelaskan masalah secara detail..."
                                          required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-building text-primary me-2"></i>Informasi Dinas
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="dinas_name" class="form-label fw-semibold">
                                    Nama Dinas/Instansi <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('dinas_name') is-invalid @enderror" 
                                       id="dinas_name" 
                                       name="dinas_name" 
                                       value="{{ old('dinas_name') }}" 
                                       placeholder="Contoh: Dinas Komunikasi dan Informatika"
                                       required>
                                @error('dinas_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_person" class="form-label fw-semibold">
                                    Nama PIC <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('contact_person') is-invalid @enderror" 
                                       id="contact_person" 
                                       name="contact_person" 
                                       value="{{ old('contact_person') }}" 
                                       placeholder="Nama penanggung jawab"
                                       required>
                                @error('contact_person')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_phone" class="form-label fw-semibold">
                                    No. Telepon <span class="text-danger">*</span>
                                </label>
                                <input type="tel" 
                                       class="form-control @error('contact_phone') is-invalid @enderror" 
                                       id="contact_phone" 
                                       name="contact_phone" 
                                       value="{{ old('contact_phone') }}" 
                                       placeholder="0812-3456-7890"
                                       required>
                                @error('contact_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="contact_email" class="form-label fw-semibold">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control @error('contact_email') is-invalid @enderror" 
                                       id="contact_email" 
                                       name="contact_email" 
                                       value="{{ old('contact_email') }}" 
                                       placeholder="email@dinas.purwakartakab.go.id"
                                       required>
                                @error('contact_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attachments Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-paperclip text-primary me-2"></i>Lampiran
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="attachments" class="form-label fw-semibold">File Bukti/Pendukung</label>
                        <input type="file" 
                               class="form-control @error('attachments.*') is-invalid @enderror" 
                               id="attachments" 
                               name="attachments[]" 
                               multiple
                               accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xlsx,.xls">
                        <div class="form-text">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Upload file gambar, dokumen, atau screenshot. Maksimal 10MB per file.
                            </small>
                        </div>
                        @error('attachments.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dinas-reports.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Buat Laporan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection