@extends('dashboard.layouts.main')

@section('container')
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Manajemen File RFC2350
            </h1>
            <p class="text-muted mb-0">Kelola dokumen RFC2350 organisasi CSIRT</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/files/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Upload File Baru
            </a>
        </div>
    </div>

    <!-- Success Alert -->
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-5 me-3"></i>
                <div>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-files fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-primary">{{ $files->count() }}</h3>
                    <p class="text-muted mb-0">Total File</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cloud-check fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-success">{{ $files->count() > 0 ? 'Aktif' : 'Tidak Ada' }}</h3>
                    <p class="text-muted mb-0">Status RFC2350</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-info bg-opacity-10 text-info">
                        <i class="bi bi-download fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-info">Publik</h3>
                    <p class="text-muted mb-0">Akses Download</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Files Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar File RFC2350
                </h5>
                @if($files->count() > 0)
                    <span class="badge bg-light text-dark">{{ $files->count() }} file tersedia</span>
                @endif
            </div>
        </div>

        @if($files->count() > 0)
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-4 py-3" style="width: 80px;">
                                    <i class="bi bi-hash me-1"></i>No
                                </th>
                                <th scope="col" class="py-3">
                                    <i class="bi bi-file-earmark me-1"></i>Nama File
                                </th>
                                <th scope="col" class="py-3">
                                    <i class="bi bi-folder me-1"></i>Path File
                                </th>
                                <th scope="col" class="py-3" style="width: 150px;">
                                    <i class="bi bi-calendar me-1"></i>Upload
                                </th>
                                <th scope="col" class="py-3 text-center" style="width: 200px;">
                                    <i class="bi bi-gear me-1"></i>Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($files as $file)
                                <tr class="align-middle">
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary rounded-pill">{{ $loop->iteration }}</span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="file-icon me-3">
                                                @if(Str::endsWith($file->name, '.pdf'))
                                                    <i class="bi bi-file-earmark-pdf text-danger fs-4"></i>
                                                @elseif(Str::endsWith($file->name, ['.doc', '.docx']))
                                                    <i class="bi bi-file-earmark-word text-primary fs-4"></i>
                                                @else
                                                    <i class="bi bi-file-earmark-text text-secondary fs-4"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-1 text-dark">{{ $file->name }}</h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    RFC2350 Document
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <code class="bg-light px-2 py-1 rounded small">{{ $file->path }}</code>
                                    </td>
                                    <td class="py-3">
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $file->created_at ? $file->created_at->format('d M Y') : 'N/A' }}
                                        </small>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ asset('storage/' . $file->path) }}" 
                                               target="_blank"
                                               class="btn btn-outline-info btn-sm"
                                               title="Preview File">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ asset('storage/' . $file->path) }}" 
                                               download
                                               class="btn btn-outline-success btn-sm"
                                               title="Download File">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="confirmDelete('{{ $file->name }}')"
                                                    title="Hapus File">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Hidden delete form -->
                                        <form id="delete-form-{{ $loop->iteration }}" 
                                              action="/dashboard/files/{{ $file->name }}" 
                                              method="post" 
                                              class="d-none">
                                            @method('delete')
                                            @csrf
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- File Actions Footer -->
            <div class="card-footer bg-light border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        File RFC2350 dapat diakses publik melalui website
                    </small>
                    <a href="/RFC2350-Purwakarta-CSIRT-id.pdf" 
                       target="_blank" 
                       class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-globe me-1"></i>
                        Lihat Publik
                    </a>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="card-body text-center py-5">
                <div class="empty-state">
                    <div class="empty-icon mb-4">
                        <i class="bi bi-file-earmark-x display-1 text-muted"></i>
                    </div>
                    <h4 class="text-muted mb-3">Belum Ada File RFC2350</h4>
                    <p class="text-muted mb-4">
                        Belum ada dokumen RFC2350 yang diupload. Upload file pertama untuk memulai.
                    </p>
                    <a href="/dashboard/files/create" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>
                        Upload File Pertama
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Information Card -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="bi bi-info-circle display-4 text-info"></i>
                        </div>
                        <div class="col-md-10">
                            <h5 class="mb-2">Tentang RFC2350</h5>
                            <p class="text-muted mb-3">
                                RFC2350 adalah standar yang mendefinisikan informasi yang harus dipublikasikan oleh 
                                Computer Security Incident Response Teams (CSIRTs). Dokumen ini berisi informasi tentang:
                            </p>
                            <ul class="text-muted mb-3">
                                <li>Layanan yang disediakan CSIRT</li>
                                <li>Informasi kontak dan cara berkomunikasi</li>
                                <li>Prosedur pelaporan insiden</li>
                                <li>Kebijakan dan batasan layanan</li>
                            </ul>
                            <a href="https://tools.ietf.org/html/rfc2350" 
                               target="_blank" 
                               class="btn btn-outline-info btn-sm">
                                <i class="bi bi-book me-1"></i>
                                Pelajari Lebih Lanjut
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .stat-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            transition: background-color 0.3s ease;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .empty-icon {
            opacity: 0.5;
        }

        .btn-group .btn {
            border-radius: 0;
        }

        .btn-group .btn:first-child {
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
        }

        .btn-group .btn:last-child {
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }
    </style>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Apakah Anda yakin ingin menghapus file ini?</p>
                    <div class="alert alert-warning border-0">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan. 
                        File akan dihapus secara permanen dari server.
                    </div>
                    <p class="text-muted small mb-0">
                        File: <strong id="fileName"></strong>
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i>
                        Hapus File
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteFormId = null;

        function confirmDelete(fileName) {
            const index = Array.from(document.querySelectorAll('tbody tr')).findIndex(row => 
                row.querySelector('h6').textContent === fileName
            ) + 1;
            
            deleteFormId = `delete-form-${index}`;
            document.getElementById('fileName').textContent = fileName;
            
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (deleteFormId) {
                document.getElementById(deleteFormId).submit();
            }
        });

        // Auto dismiss alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
@endsection