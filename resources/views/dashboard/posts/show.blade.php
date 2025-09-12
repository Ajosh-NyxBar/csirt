@extends('dashboard.layouts.main')

@section('container')
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-eye me-2 text-info"></i>
                Detail Post
            </h1>
            <p class="text-muted mb-0">Lihat informasi lengkap post</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="/dashboard/posts" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali ke Daftar
                </a>
                <a href="/posts/{{ $post->slug }}" target="_blank" class="btn btn-outline-success">
                    <i class="bi bi-globe me-2"></i>
                    Lihat di Website
                </a>
            </div>
            @can('admin')
                <div class="btn-group">
                    <a href="/dashboard/posts/{{ $post->slug }}/edit" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>
                        Edit
                    </a>
                    <button type="button" 
                            class="btn btn-danger"
                            onclick="confirmDelete()">
                        <i class="bi bi-trash me-2"></i>
                        Hapus
                    </button>
                </div>
            @endcan
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Post Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h1 class="display-6 fw-bold text-dark mb-3">{{ $post->title }}</h1>
                            <div class="post-meta d-flex flex-wrap gap-3 text-muted">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-circle me-2"></i>
                                    <span>{{ $post->author->name }}</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    <span>{{ $post->created_at->format('d F Y') }}</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-bookmark me-2"></i>
                                    <span>{{ $post->category ? $post->category->name : 'Tidak ada kategori' }}</span>
                                </div>
                                @if($post->created_at != $post->updated_at)
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        <span>Update: {{ $post->updated_at->diffForHumans() }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="post-status">
                            @if($post->published)
                                <span class="badge bg-success fs-6">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Terpublikasi
                                </span>
                            @else
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="bi bi-clock me-1"></i>
                                    Draft
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Post Image -->
            @if($post->image)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="post-image-container">
                        <img src="{{ asset('storage/' . $post->image) }}" 
                             alt="{{ $post->title }}" 
                             class="img-fluid rounded-top">
                        <div class="image-overlay">
                            <div class="image-info">
                                <span class="badge bg-dark bg-opacity-75">
                                    <i class="bi bi-image me-1"></i>
                                    Gambar Post
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Post Content -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-text me-2"></i>
                        Konten Artikel
                    </h5>
                </div>
                <div class="card-body">
                    <article class="post-content">
                        {!! $post->body !!}
                    </article>
                </div>
                <div class="card-footer bg-light border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            Dipublikasi {{ $post->created_at->diffForHumans() }}
                        </small>
                        <div class="d-flex gap-2">
                            @can('admin')
                                <a href="/dashboard/posts/{{ $post->slug }}/edit" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil me-1"></i>
                                    Edit Post
                                </a>
                            @endcan
                            <a href="/posts/{{ $post->slug }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-globe me-1"></i>
                                Lihat Publik
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Post Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Post
                    </h6>
                </div>
                <div class="card-body">
                    <div class="info-item mb-3">
                        <label class="text-muted small">URL Slug:</label>
                        <div class="d-flex align-items-center">
                            <code class="bg-light px-2 py-1 rounded flex-grow-1">{{ $post->slug }}</code>
                            <button class="btn btn-outline-secondary btn-sm ms-2" 
                                    onclick="copyToClipboard('{{ $post->slug }}')"
                                    title="Copy slug">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="info-item mb-3">
                        <label class="text-muted small">Kategori:</label>
                        <div>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-tag me-1"></i>
                                {{ $post->category ? $post->category->name : 'Tidak ada kategori' }}
                            </span>
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="text-muted small">Penulis:</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-circle text-primary me-2 fs-5"></i>
                            <span class="fw-bold">{{ $post->author->name }}</span>
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="text-muted small">Tanggal Dibuat:</label>
                        <div>
                            <i class="bi bi-calendar-plus text-success me-2"></i>
                            {{ $post->created_at->format('d F Y, H:i') }}
                        </div>
                    </div>

                    @if($post->created_at != $post->updated_at)
                        <div class="info-item mb-0">
                            <label class="text-muted small">Terakhir Diupdate:</label>
                            <div>
                                <i class="bi bi-pencil-square text-warning me-2"></i>
                                {{ $post->updated_at->format('d F Y, H:i') }}
                                <small class="text-muted d-block">({{ $post->updated_at->diffForHumans() }})</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightning me-2"></i>
                        Aksi Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/posts/{{ $post->slug }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-globe me-2"></i>
                            Buka di Website
                        </a>
                        @can('admin')
                            <a href="/dashboard/posts/{{ $post->slug }}/edit" class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-pencil me-2"></i>
                                Edit Post
                            </a>
                            @if($post->published)
                                <button class="btn btn-outline-secondary btn-sm" disabled>
                                    <i class="bi bi-eye-slash me-2"></i>
                                    Sudah Dipublikasi
                                </button>
                            @else
                                <button class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-upload me-2"></i>
                                    Publikasikan
                                </button>
                            @endif
                        @endcan
                        <hr class="my-2">
                        <a href="/dashboard/posts" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-list me-2"></i>
                            Semua Post
                        </a>
                        <a href="/dashboard/posts/create" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-2"></i>
                            Buat Post Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- Post Stats -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-graph-up me-2"></i>
                        Statistik Post
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="stat-box py-2">
                                <h4 class="fw-bold text-primary mb-1">{{ strlen(strip_tags($post->body)) }}</h4>
                                <small class="text-muted">Karakter</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box py-2">
                                <h4 class="fw-bold text-success mb-1">{{ str_word_count(strip_tags($post->body)) }}</h4>
                                <small class="text-muted">Kata</small>
                            </div>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="bi bi-stopwatch me-1"></i>
                            Estimasi waktu baca: {{ ceil(str_word_count(strip_tags($post->body)) / 200) }} menit
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Konfirmasi Hapus Post
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Apakah Anda yakin ingin menghapus post ini?</p>
                    <div class="alert alert-danger border-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan. 
                        Post akan dihapus secara permanen.
                    </div>
                    <p class="text-muted small mb-0">
                        Post: <strong>{{ $post->title }}</strong>
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" onclick="deletePost()">
                        <i class="bi bi-trash me-1"></i>
                        Hapus Post
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden delete form -->
    <form id="delete-form" action="/dashboard/posts/{{ $post->slug }}" method="post" class="d-none">
        @method('delete')
        @csrf
    </form>

    <style>
        .post-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .post-image-container img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .post-image-container:hover img {
            transform: scale(1.05);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.3) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            padding: 1rem;
        }

        .post-image-container:hover .image-overlay {
            opacity: 1;
        }

        .post-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #444;
        }

        .post-content h1, .post-content h2, .post-content h3,
        .post-content h4, .post-content h5, .post-content h6 {
            color: #2c3e50;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .post-content p {
            margin-bottom: 1.5rem;
            text-align: justify;
        }

        .post-content img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 1.5rem 0;
        }

        .post-content blockquote {
            border-left: 4px solid #007bff;
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            margin: 1.5rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
        }

        .post-content ul, .post-content ol {
            margin-bottom: 1.5rem;
            padding-left: 2rem;
        }

        .post-content li {
            margin-bottom: 0.5rem;
        }

        .info-item label {
            font-weight: 600;
            display: block;
            margin-bottom: 0.25rem;
        }

        .stat-box h4 {
            font-size: 1.5rem;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }

        .post-meta > div {
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .post-meta {
                flex-direction: column;
                gap: 0.5rem !important;
            }
        }
    </style>

    <script>
        function confirmDelete() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function deletePost() {
            document.getElementById('delete-form').submit();
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Show success feedback
                const button = event.target.closest('button');
                const originalIcon = button.innerHTML;
                button.innerHTML = '<i class="bi bi-check text-success"></i>';
                
                setTimeout(function() {
                    button.innerHTML = originalIcon;
                }, 2000);
            });
        }

        // Smooth scrolling for internal links
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.post-content a[href^="#"]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endsection

