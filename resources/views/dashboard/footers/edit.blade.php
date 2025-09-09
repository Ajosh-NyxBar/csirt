@extends('dashboard.layouts.main')

@section('container')
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-pencil-square me-2 text-primary"></i>
                Edit Footer
            </h1>
            <p class="text-muted mb-0">Edit informasi footer: {{ $footer->name }}</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/footers" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-square me-2"></i>
                        Edit Informasi Footer
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="/dashboard/footers/{{ $footer->slug }}" id="footerForm">
                        @method('put')
                        @csrf
                        
                        <!-- CSIRT Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="bi bi-building me-1"></i>
                                Nama CSIRT <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   required 
                                   autofocus 
                                   value="{{ old('name', $footer->name) }}"
                                   placeholder="Contoh: Purwakarta-CSIRT">
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Nama resmi organisasi CSIRT yang akan ditampilkan di footer
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">
                                <i class="bi bi-geo-alt me-1"></i>
                                Alamat Lengkap <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      required 
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap kantor CSIRT">{{ old('address', $footer->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Alamat fisik kantor CSIRT yang lengkap dengan kode pos
                            </div>
                        </div>

                        <!-- Maps Embed -->
                        <div class="mb-4">
                            <label for="maps" class="form-label fw-semibold">
                                <i class="bi bi-map me-1"></i>
                                Embed Peta <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('maps') is-invalid @enderror" 
                                      id="maps" 
                                      name="maps" 
                                      required 
                                      rows="5"
                                      placeholder="Paste kode embed Google Maps atau iframe peta lainnya">{{ old('maps', $footer->maps) }}</textarea>
                            @error('maps')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Kode HTML embed dari Google Maps untuk menampilkan lokasi kantor
                            </div>
                        </div>

                        <!-- Telephone -->
                        <div class="mb-4">
                            <label for="telephone" class="form-label fw-semibold">
                                <i class="bi bi-telephone me-1"></i>
                                Nomor Telepon <span class="text-danger">*</span>
                            </label>
                            <input type="tel" 
                                   class="form-control @error('telephone') is-invalid @enderror" 
                                   id="telephone" 
                                   name="telephone" 
                                   required 
                                   value="{{ old('telephone', $footer->telephone) }}"
                                   placeholder="Contoh: (0264) 210082">
                            @error('telephone')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Nomor telepon utama yang dapat dihubungi untuk layanan CSIRT
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="bi bi-envelope me-1"></i>
                                Email Resmi <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   required 
                                   value="{{ old('email', $footer->email) }}"
                                   placeholder="Contoh: csirt@purwakartakab.go.id">
                            @error('email')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Email resmi CSIRT untuk kontak dan komunikasi
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="bi bi-clock-history me-1"></i>
                                Terakhir diupdate: {{ $footer->updated_at->format('d M Y, H:i') }}
                            </div>
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <span class="btn-text">
                                    <i class="bi bi-check-lg me-2"></i>
                                    Update Footer
                                </span>
                                <span class="btn-loading d-none">
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                    Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <!-- Current Info Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Saat Ini
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="current-info">
                        <div class="info-item mb-3">
                            <h6 class="small text-primary mb-1">Nama CSIRT</h6>
                            <p class="small text-muted mb-0">{{ $footer->name }}</p>
                        </div>
                        <div class="info-item mb-3">
                            <h6 class="small text-primary mb-1">Alamat</h6>
                            <p class="small text-muted mb-0">{{ Str::limit($footer->address, 100) }}</p>
                        </div>
                        <div class="info-item mb-3">
                            <h6 class="small text-primary mb-1">Telepon</h6>
                            <p class="small text-muted mb-0">{{ $footer->telephone }}</p>
                        </div>
                        <div class="info-item mb-0">
                            <h6 class="small text-primary mb-1">Email</h6>
                            <p class="small text-muted mb-0">{{ $footer->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightbulb me-2"></i>
                        Tips Edit
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="tip-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Konsistensi
                        </h6>
                        <p class="small text-muted mb-0">
                            Pastikan informasi yang diupdate konsisten dengan data resmi organisasi.
                        </p>
                    </div>

                    <div class="tip-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Verifikasi
                        </h6>
                        <p class="small text-muted mb-0">
                            Cek kembali nomor telepon dan email sebelum menyimpan perubahan.
                        </p>
                    </div>

                    <div class="tip-item mb-0">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Peta
                        </h6>
                        <p class="small text-muted mb-0">
                            Pastikan embed peta masih berfungsi dan menampilkan lokasi yang benar.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Preview Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-eye me-2"></i>
                        Live Preview
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="footer-preview bg-dark text-white p-3 rounded">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-light" id="preview-name">{{ $footer->name }}</h6>
                                <p class="small mb-2" id="preview-address">{{ $footer->address }}</p>
                                <p class="small mb-1">
                                    <i class="bi bi-telephone me-1"></i>
                                    <span id="preview-phone">{{ $footer->telephone }}</span>
                                </p>
                                <p class="small mb-0">
                                    <i class="bi bi-envelope me-1"></i>
                                    <span id="preview-email">{{ $footer->email }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .info-item, .tip-item {
            padding: 0.75rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 8px;
            border-left: 3px solid #667eea;
        }

        .footer-preview {
            font-size: 0.875rem;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        #submitBtn:disabled {
            transform: none;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('footerForm');
            const submitBtn = document.getElementById('submitBtn');
            
            // Real-time preview
            document.getElementById('name').addEventListener('input', function() {
                document.getElementById('preview-name').textContent = this.value;
            });

            document.getElementById('address').addEventListener('input', function() {
                document.getElementById('preview-address').textContent = this.value;
            });

            document.getElementById('telephone').addEventListener('input', function() {
                document.getElementById('preview-phone').textContent = this.value;
            });

            document.getElementById('email').addEventListener('input', function() {
                document.getElementById('preview-email').textContent = this.value;
            });

            // Form submission
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                document.querySelector('.btn-text').classList.add('d-none');
                document.querySelector('.btn-loading').classList.remove('d-none');
            });

            // Form validation
            const inputs = form.querySelectorAll('input[required], textarea[required]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (!this.value.trim()) {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid') && this.value.trim()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                });
            });
        });
    </script>
@endsection


