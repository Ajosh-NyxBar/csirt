@extends('dashboard.layouts.main')

@section('container')
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-cloud-upload me-2 text-primary"></i>
                Upload File RFC2350
            </h1>
            <p class="text-muted mb-0">Upload dokumen RFC2350 untuk organisasi CSIRT</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/files" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Upload Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>
                        Form Upload File
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="/dashboard/files" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        
                        <!-- File Upload Area -->
                        <div class="mb-4">
                            <label for="file" class="form-label fw-semibold">
                                <i class="bi bi-paperclip me-1"></i>
                                Pilih File RFC2350
                            </label>
                            
                            <div class="upload-area border rounded-3 p-4 text-center position-relative @error('file') border-danger @enderror">
                                <input type="file" 
                                       class="form-control position-absolute w-100 h-100 opacity-0" 
                                       id="file" 
                                       name="file" 
                                       required 
                                       accept=".pdf,.doc,.docx,.txt"
                                       style="top: 0; left: 0; cursor: pointer;">
                                
                                <div class="upload-content">
                                    <div class="upload-icon mb-3">
                                        <i class="bi bi-cloud-upload display-4 text-muted"></i>
                                    </div>
                                    <h6 class="mb-2">Drag & Drop file di sini atau klik untuk browse</h6>
                                    <p class="text-muted small mb-2">
                                        Format yang didukung: PDF, DOC, DOCX, TXT
                                    </p>
                                    <p class="text-muted small mb-0">
                                        Maksimal ukuran file: 10MB
                                    </p>
                                </div>
                                
                                <!-- File Preview -->
                                <div class="file-preview d-none">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="file-icon me-3">
                                            <i class="bi bi-file-earmark-text display-6 text-primary"></i>
                                        </div>
                                        <div class="file-info text-start">
                                            <h6 class="mb-1 file-name"></h6>
                                            <small class="text-muted file-size"></small>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger ms-3" onclick="removeFile()">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            @error('file')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- File Information -->
                        <div class="alert alert-info border-0">
                            <div class="d-flex">
                                <i class="bi bi-info-circle fs-5 me-3 text-info"></i>
                                <div>
                                    <h6 class="alert-heading">Tentang RFC2350</h6>
                                    <p class="mb-0">
                                        RFC2350 adalah standar dokumentasi yang menjelaskan harapan untuk Computer Security Incident Response Teams (CSIRTs). 
                                        Dokumen ini berisi informasi tentang layanan, kontak, dan prosedur organisasi CSIRT.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="bi bi-shield-check me-1"></i>
                                File akan diverifikasi setelah upload
                            </div>
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <span class="btn-text">
                                    <i class="bi bi-cloud-upload me-2"></i>
                                    Upload File
                                </span>
                                <span class="btn-loading d-none">
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                    Uploading...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-question-circle me-2"></i>
                        Bantuan Upload
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="help-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Format File
                        </h6>
                        <p class="small text-muted mb-0">
                            Pastikan file dalam format PDF, DOC, DOCX, atau TXT untuk kompatibilitas terbaik.
                        </p>
                    </div>

                    <div class="help-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Ukuran File
                        </h6>
                        <p class="small text-muted mb-0">
                            Maksimal ukuran file adalah 10MB. Kompres file jika diperlukan.
                        </p>
                    </div>

                    <div class="help-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Konten Dokumen
                        </h6>
                        <p class="small text-muted mb-0">
                            Pastikan dokumen berisi informasi lengkap sesuai standar RFC2350.
                        </p>
                    </div>

                    <hr class="my-3">

                    <div class="text-center">
                        <a href="https://tools.ietf.org/html/rfc2350" 
                           target="_blank" 
                           class="btn btn-outline-info btn-sm">
                            <i class="bi bi-book me-1"></i>
                            Pelajari RFC2350
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .upload-area {
            transition: all 0.3s ease;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(102, 126, 234, 0.02);
        }

        .upload-area:hover {
            background: rgba(102, 126, 234, 0.05);
            border-color: #667eea !important;
        }

        .upload-area.dragover {
            background: rgba(102, 126, 234, 0.1);
            border-color: #667eea !important;
            border-style: dashed;
        }

        .file-icon {
            width: 60px;
            height: 60px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .help-item {
            padding: 0.75rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 8px;
            border-left: 3px solid #667eea;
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
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('file');
            const uploadArea = document.querySelector('.upload-area');
            const uploadContent = document.querySelector('.upload-content');
            const filePreview = document.querySelector('.file-preview');
            const submitBtn = document.getElementById('submitBtn');
            const uploadForm = document.getElementById('uploadForm');

            // File input change handler
            fileInput.addEventListener('change', function(e) {
                handleFile(e.target.files[0]);
            });

            // Drag and drop handlers
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    handleFile(files[0]);
                }
            });

            // Handle file selection
            function handleFile(file) {
                if (file) {
                    const fileName = file.name;
                    const fileSize = formatFileSize(file.size);
                    
                    document.querySelector('.file-name').textContent = fileName;
                    document.querySelector('.file-size').textContent = fileSize;
                    
                    uploadContent.classList.add('d-none');
                    filePreview.classList.remove('d-none');
                }
            }

            // Remove file
            window.removeFile = function() {
                fileInput.value = '';
                uploadContent.classList.remove('d-none');
                filePreview.classList.add('d-none');
            };

            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Form submit handler
            uploadForm.addEventListener('submit', function() {
                submitBtn.disabled = true;
                document.querySelector('.btn-text').classList.add('d-none');
                document.querySelector('.btn-loading').classList.remove('d-none');
            });
        });
    </script>
@endsection


