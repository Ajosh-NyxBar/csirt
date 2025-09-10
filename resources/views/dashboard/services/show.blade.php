@extends('dashboard.layouts.main')

@section('container')
    <!-- Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-info bg-gradient rounded-circle p-2 me-3">
                <i class="fas fa-eye text-white"></i>
            </div>
            <div>
                <h1 class="h2 mb-0 text-info fw-bold">Service Details</h1>
                <p class="text-muted mb-0">View service information</p>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/dashboard/services" class="text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($service->name, 20) }}</li>
            </ol>
        </nav>
    </div>

    <div class="container-fluid px-0">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Service Header Card -->
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-info bg-gradient rounded-circle p-2 me-3">
                                        <i class="fas fa-cog text-white"></i>
                                    </div>
                                    <h1 class="h3 mb-0 fw-bold text-primary">{{ $service->name }}</h1>
                                </div>
                                <div class="d-flex align-items-center text-muted">
                                    <i class="fas fa-link me-2"></i>
                                    <code class="bg-light px-2 py-1 rounded">{{ $service->slug }}</code>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                            <a href="/dashboard/services" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Services
                            </a>
                            <a href="/dashboard/services/{{ $service->slug }}/edit" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Service
                            </a>
                            <form action="/dashboard/services/{{ $service->slug }}" method="post" class="d-inline">
                                @method('delete')
                                @csrf
                                <button class="btn btn-danger" onclick="return confirmDelete('{{ $service->name }}')">
                                    <i class="fas fa-trash me-2"></i>Delete Service
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Service Content Card -->
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-file-alt text-info me-2"></i>
                            <h5 class="mb-0 fw-semibold">Service Content</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <article class="service-content">
                            {!! $service->content !!}
                        </article>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Service Information Card -->
                <div class="card border-0 bg-light mb-3">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>Service Information
                        </h6>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar-plus text-muted me-2"></i>
                                <small class="text-muted">Created Date</small>
                            </div>
                            <div class="fw-semibold">{{ $service->created_at->format('F d, Y') }}</div>
                            <small class="text-muted">{{ $service->created_at->diffForHumans() }}</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar-check text-muted me-2"></i>
                                <small class="text-muted">Last Updated</small>
                            </div>
                            <div class="fw-semibold">{{ $service->updated_at->format('F d, Y') }}</div>
                            <small class="text-muted">{{ $service->updated_at->diffForHumans() }}</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-muted me-2"></i>
                                <small class="text-muted">Reading Time</small>
                            </div>
                            <div class="fw-semibold">{{ ceil(str_word_count(strip_tags($service->content)) / 200) }} min read</div>
                        </div>
                        
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-file-word text-muted me-2"></i>
                                <small class="text-muted">Word Count</small>
                            </div>
                            <div class="fw-semibold">{{ str_word_count(strip_tags($service->content)) }} words</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Card -->
                <div class="card border-0 bg-light mb-3">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-info mb-3">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h6>
                        <div class="d-grid gap-2">
                            <a href="/dashboard/services/{{ $service->slug }}/edit" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-edit me-2"></i>Edit Content
                            </a>
                            <button type="button" class="btn btn-outline-info btn-sm" onclick="copySlug()">
                                <i class="fas fa-copy me-2"></i>Copy Slug
                            </button>
                            <a href="/dashboard/services/create" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Create New Service
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Tips Card -->
                <div class="card border-0 bg-light">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-info mb-3">
                            <i class="fas fa-lightbulb me-2"></i>Management Tips
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <small>Regular content updates improve SEO</small>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <small>Use clear and descriptive titles</small>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <small>Keep content relevant and useful</small>
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <small>Monitor user engagement</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .service-content {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #333;
        }
        .service-content h1, .service-content h2, .service-content h3 {
            color: #2c3e50;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }
        .service-content p {
            margin-bottom: 1rem;
        }
        .service-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .card {
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }
        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            font-weight: bold;
        }
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        code {
            font-size: 0.9rem;
        }
        .bg-light {
            background-color: #f8f9fa !important;
        }
    </style>

    <!-- JavaScript -->
    <script>
        function confirmDelete(serviceName) {
            return confirm(`Are you sure you want to delete the service "${serviceName}"? This action cannot be undone.`);
        }

        function copySlug() {
            const slug = '{{ $service->slug }}';
            navigator.clipboard.writeText(slug).then(function() {
                // Show success message
                const btn = event.target.closest('button');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
                btn.classList.remove('btn-outline-info');
                btn.classList.add('btn-success');
                
                setTimeout(function() {
                    btn.innerHTML = originalText;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-info');
                }, 2000);
            });
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection

