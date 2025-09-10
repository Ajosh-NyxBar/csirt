@extends('dashboard.layouts.main')

@section('container')
    <!-- Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-warning bg-gradient rounded-circle p-2 me-3">
                <i class="fas fa-edit text-white"></i>
            </div>
            <div>
                <h1 class="h2 mb-0 text-warning fw-bold">Edit Service</h1>
                <p class="text-muted mb-0">Update service information</p>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/dashboard/services" class="text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Main Content Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-cog text-warning me-2"></i>
                            <h5 class="mb-0 fw-semibold">Update Service Information</h5>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>Last updated: {{ $service->updated_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="/dashboard/services/{{ $service->slug }}" class="needs-validation" novalidate>
                        @method('put')
                        @csrf
                        
                        <!-- Service Name Field -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="fas fa-tag text-warning me-2"></i>Service Name
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-signature text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control border-start-0 @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       required 
                                       autofocus 
                                       value="{{ old('name', $service->name) }}"
                                       placeholder="Enter service name">
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>Choose a clear and descriptive name for your service
                            </div>
                        </div>

                        <!-- Service Content Field -->
                        <div class="mb-4">
                            <label for="content" class="form-label fw-semibold">
                                <i class="fas fa-file-alt text-warning me-2"></i>Service Content
                                <span class="text-danger">*</span>
                            </label>
                            @error('content')
                                <div class="alert alert-danger py-2 px-3 mb-2">
                                    <i class="fas fa-exclamation-triangle me-2"></i>{{ $message }}
                                </div>
                            @enderror
                            <div class="border rounded-3 overflow-hidden">
                                <input id="content" type="hidden" name="content" value="{{ old('content', $service->content) }}">
                                <trix-editor class="trix-content border-0" input="content"></trix-editor>
                            </div>
                            <div class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>Describe your service with rich text formatting
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-warning btn-lg px-4">
                                <i class="fas fa-save me-2"></i>Update Service
                            </button>
                            <a href="/dashboard/services/{{ $service->slug }}" class="btn btn-outline-info btn-lg px-4">
                                <i class="fas fa-eye me-2"></i>View Service
                            </a>
                            <a href="/dashboard/services" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="fas fa-arrow-left me-2"></i>Back to List
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Info Panel -->
        <div class="col-lg-4">
            <!-- Service Status Card -->
            <div class="card border-0 bg-light mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-warning mb-3">
                        <i class="fas fa-info-circle me-2"></i>Service Details
                    </h6>
                    <div class="mb-2">
                        <small class="text-muted">Created:</small>
                        <div class="fw-semibold">{{ $service->created_at->format('M d, Y H:i') }}</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Last Updated:</small>
                        <div class="fw-semibold">{{ $service->updated_at->format('M d, Y H:i') }}</div>
                    </div>
                    <div>
                        <small class="text-muted">Slug:</small>
                        <div class="fw-semibold text-break">{{ $service->slug }}</div>
                    </div>
                </div>
            </div>

            <!-- Help Panel -->
            <div class="card border-0 bg-light">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-warning mb-3">
                        <i class="fas fa-lightbulb me-2"></i>Edit Tips
                    </h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small>Keep service names descriptive</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small>Update content regularly</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small>Preview changes before saving</small>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small>Maintain consistent formatting</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .card {
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }
        .input-group-text {
            background: #f8f9fa;
            border-right: none;
        }
        .form-control:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255,193,7,.25);
        }
        .trix-content {
            min-height: 200px;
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
    </style>

    <script>
        document.addEventListener('trix-file-accept', function(e){
            e.preventDefault();
        });

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            'use strict';
            
            const forms = document.querySelectorAll('.needs-validation');
            
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        });
    </script>
@endsection


