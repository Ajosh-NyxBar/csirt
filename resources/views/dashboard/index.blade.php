@extends('dashboard.layouts.main')

@section('container')
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>
                Dashboard CSIRT
            </h1>
            <p class="text-muted mb-0">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong></p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ now()->format('d M Y') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-newspaper fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Total Berita</div>
                            <div class="fs-4 fw-bold">{{ \App\Models\Post::count() }}</div>
                            <div class="text-success small">
                                <i class="bi bi-arrow-up"></i>
                                {{ \App\Models\Post::where('created_at', '>=', now()->subDays(7))->count() }} minggu ini
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-file-earmark-text fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Panduan</div>
                            <div class="fs-4 fw-bold">{{ \App\Models\Guidance::count() }}</div>
                            <div class="text-info small">
                                <i class="bi bi-info-circle"></i>
                                Dokumen tersedia
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-gear fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Layanan</div>
                            <div class="fs-4 fw-bold">{{ \App\Models\Service::count() }}</div>
                            <div class="text-primary small">
                                <i class="bi bi-check-circle"></i>
                                Aktif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-people fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Total Users</div>
                            <div class="fs-4 fw-bold">{{ \App\Models\User::count() }}</div>
                            <div class="text-secondary small">
                                <i class="bi bi-shield-check"></i>
                                {{ \App\Models\User::where('is_admin', 1)->count() }} admin
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ticket Statistics Card -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-ticket-perforated fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Need Response</div>
                            @php
                                $needsResponseCount = \App\Models\Ticket::whereDoesntHave('responses', function($q) {
                                    $q->where('is_visible_to_reporter', true);
                                })->where('status', '!=', 'closed')->count();
                            @endphp
                            <div class="fs-4 fw-bold">{{ $needsResponseCount }}</div>
                            <div class="text-warning small">
                                <i class="bi bi-reply"></i>
                                <a href="/dashboard/tickets?needs_response=1" class="text-decoration-none">View all</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities and Quick Actions -->
    <div class="row mb-4">
        <!-- Recent Posts -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        Berita Terbaru
                    </h5>
                </div>
                <div class="card-body p-0">
                    @php
                        $recentPosts = \App\Models\Post::with(['author', 'category'])
                                                      ->latest()
                                                      ->take(5)
                                                      ->get();
                    @endphp
                    
                    @if($recentPosts->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentPosts as $post)
                                <div class="list-group-item border-0 py-3">
                                    <div class="d-flex align-items-center">
                                        @if($post->image)
                                            <img src="{{ asset('storage/' . $post->image) }}" 
                                                 alt="{{ $post->title }}" 
                                                 class="rounded me-3"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                                 style="width: 60px; height: 60px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <a href="/dashboard/posts/{{ $post->id }}" 
                                                   class="text-decoration-none text-dark">
                                                    {{ Str::limit($post->title, 50) }}
                                                </a>
                                            </h6>
                                            <small class="text-muted">
                                                <i class="bi bi-person"></i> {{ $post->author->name }}
                                                <span class="mx-1">•</span>
                                                <i class="bi bi-tag"></i> {{ $post->category->name }}
                                                <span class="mx-1">•</span>
                                                <i class="bi bi-calendar"></i> {{ $post->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        <div class="flex-shrink-0">
                                            @if($post->published)
                                                <span class="badge bg-success">Published</span>
                                            @else
                                                <span class="badge bg-warning">Draft</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="card-footer bg-white border-0 text-center">
                            <a href="/dashboard/posts" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>
                                Lihat Semua Berita
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-newspaper fs-1 text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada berita</h6>
                            <a href="/dashboard/posts/create" class="btn btn-primary btn-sm mt-2">
                                <i class="bi bi-plus-lg me-1"></i>
                                Buat Berita Baru
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning me-2 text-primary"></i>
                        Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/dashboard/posts/create" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i>
                            Buat Berita Baru
                        </a>
                        <a href="/dashboard/guidance" class="btn btn-outline-success">
                            <i class="bi bi-file-earmark-plus me-2"></i>
                            Upload Panduan
                        </a>
                        <a href="/dashboard/services" class="btn btn-outline-info">
                            <i class="bi bi-gear-wide-connected me-2"></i>
                            Kelola Layanan
                        </a>
                        <a href="/dashboard/categories" class="btn btn-outline-warning">
                            <i class="bi bi-tags me-2"></i>
                            Kelola Kategori
                        </a>
                    </div>

                    <hr class="my-3">

                    <h6 class="small text-muted mb-3">SISTEM</h6>
                    <div class="d-grid gap-2">
                        <a href="/dashboard/users" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-people me-2"></i>
                            Manajemen User
                        </a>
                        <a href="/dashboard/profile" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-building me-2"></i>
                            Profil Organisasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-activity me-2 text-primary"></i>
                        Status Sistem
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="status-item">
                                <div class="status-icon bg-success bg-opacity-10 text-success mb-2">
                                    <i class="bi bi-database fs-4"></i>
                                </div>
                                <h6 class="small mb-1">Database</h6>
                                <span class="badge bg-success">Online</span>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="status-item">
                                <div class="status-icon bg-success bg-opacity-10 text-success mb-2">
                                    <i class="bi bi-server fs-4"></i>
                                </div>
                                <h6 class="small mb-1">Web Server</h6>
                                <span class="badge bg-success">Running</span>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="status-item">
                                <div class="status-icon bg-success bg-opacity-10 text-success mb-2">
                                    <i class="bi bi-envelope fs-4"></i>
                                </div>
                                <h6 class="small mb-1">Email Service</h6>
                                <span class="badge bg-success">Active</span>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="status-item">
                                <div class="status-icon bg-info bg-opacity-10 text-info mb-2">
                                    <i class="bi bi-cloud-arrow-up fs-4"></i>
                                </div>
                                <h6 class="small mb-1">Storage</h6>
                                <span class="badge bg-info">{{ round(disk_free_space(storage_path()) / 1024 / 1024 / 1024, 1) }}GB Free</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }

        .list-group-item {
            transition: background-color 0.3s ease;
        }

        .list-group-item:hover {
            background-color: rgba(0,0,0,0.02);
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .status-item {
            padding: 1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .status-item:hover {
            background-color: rgba(0,0,0,0.02);
        }
    </style>
@endsection