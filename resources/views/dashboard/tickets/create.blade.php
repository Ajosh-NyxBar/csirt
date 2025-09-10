@extends('dashboard.layouts.main')

@section('container')
    <!-- Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                <i class="fas fa-plus-circle text-white"></i>
            </div>
            <div>
                <h1 class="h2 mb-0 text-primary fw-bold">Create New Ticket</h1>
                <p class="text-muted mb-0">Create a new incident report</p>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard.tickets.index') }}" class="text-decoration-none">Tickets</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="fas fa-edit text-primary me-2"></i>Ticket Information
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.tickets.store') }}" method="POST" enctype="multipart/form-data" id="ticketForm">
                @csrf
                
                <!-- Basic Information -->
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">
                                Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title') }}" 
                                   placeholder="Brief description of the incident"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      placeholder="Detailed description of the incident"
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Incident Details -->
                        <div class="mb-3">
                            <label for="incident_details" class="form-label fw-semibold">
                                Incident Details
                            </label>
                            <textarea class="form-control @error('incident_details') is-invalid @enderror" 
                                      id="incident_details" 
                                      name="incident_details" 
                                      rows="5" 
                                      placeholder="Technical details, logs, error messages, etc.">{{ old('incident_details') }}</textarea>
                            @error('incident_details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Affected Systems -->
                        <div class="mb-3">
                            <label for="affected_systems" class="form-label fw-semibold">
                                Affected Systems
                            </label>
                            <input type="text" 
                                   class="form-control @error('affected_systems') is-invalid @enderror" 
                                   id="affected_systems" 
                                   name="affected_systems" 
                                   value="{{ old('affected_systems') }}" 
                                   placeholder="System names, IP addresses, URLs (comma separated)">
                            @error('affected_systems')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Reporter Information -->
                        <div class="card bg-light border-0 mb-3">
                            <div class="card-header bg-transparent border-0 py-3">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="fas fa-user text-primary me-2"></i>Reporter Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reporter_name" class="form-label fw-semibold">
                                                Name <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('reporter_name') is-invalid @enderror" 
                                                   id="reporter_name" 
                                                   name="reporter_name" 
                                                   value="{{ old('reporter_name') }}" 
                                                   required>
                                            @error('reporter_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reporter_email" class="form-label fw-semibold">
                                                Email <span class="text-danger">*</span>
                                            </label>
                                            <input type="email" 
                                                   class="form-control @error('reporter_email') is-invalid @enderror" 
                                                   id="reporter_email" 
                                                   name="reporter_email" 
                                                   value="{{ old('reporter_email') }}" 
                                                   required>
                                            @error('reporter_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reporter_phone" class="form-label fw-semibold">
                                                Phone
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('reporter_phone') is-invalid @enderror" 
                                                   id="reporter_phone" 
                                                   name="reporter_phone" 
                                                   value="{{ old('reporter_phone') }}">
                                            @error('reporter_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reporter_organization" class="form-label fw-semibold">
                                                Organization
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('reporter_organization') is-invalid @enderror" 
                                                   id="reporter_organization" 
                                                   name="reporter_organization" 
                                                   value="{{ old('reporter_organization') }}">
                                            @error('reporter_organization')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Attachments -->
                        <div class="mb-3">
                            <label for="attachments" class="form-label fw-semibold">
                                Attachments
                            </label>
                            <input type="file" 
                                   class="form-control @error('attachments.*') is-invalid @enderror" 
                                   id="attachments" 
                                   name="attachments[]" 
                                   multiple
                                   accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.zip">
                            <div class="form-text">
                                Max 10MB per file. Allowed: PDF, DOC, DOCX, TXT, JPG, PNG, ZIP
                            </div>
                            @error('attachments.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Sidebar with Settings -->
                    <div class="col-lg-4">
                        <div class="sticky-top" style="top: 20px;">
                            <!-- Priority & Category -->
                            <div class="card bg-light border-0 mb-3">
                                <div class="card-header bg-transparent border-0 py-3">
                                    <h6 class="mb-0 fw-semibold">
                                        <i class="fas fa-cogs text-primary me-2"></i>Ticket Settings
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Category -->
                                    <div class="mb-3">
                                        <label for="category_id" class="form-label fw-semibold">
                                            Category <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('category_id') is-invalid @enderror" 
                                                id="category_id" 
                                                name="category_id" 
                                                required>
                                            <option value="">Select Category</option>
                                            @if(isset($categories))
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Priority -->
                                    <div class="mb-3">
                                        <label for="priority" class="form-label fw-semibold">
                                            Priority <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('priority') is-invalid @enderror" 
                                                id="priority" 
                                                name="priority" 
                                                required>
                                            <option value="">Select Priority</option>
                                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                            <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                            <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                                        </select>
                                        @error('priority')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label for="status" class="form-label fw-semibold">
                                            Status
                                        </label>
                                        <select class="form-select @error('status') is-invalid @enderror" 
                                                id="status" 
                                                name="status">
                                            <option value="new" {{ old('status', 'new') == 'new' ? 'selected' : '' }}>New</option>
                                            <option value="assigned" {{ old('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Assign To -->
                                    <div class="mb-3">
                                        <label for="assigned_to" class="form-label fw-semibold">
                                            Assign To
                                        </label>
                                        <select class="form-select @error('assigned_to') is-invalid @enderror" 
                                                id="assigned_to" 
                                                name="assigned_to">
                                            <option value="">Unassigned</option>
                                            @if(isset($users))
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('assigned_to')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="card bg-light border-0">
                                <div class="card-header bg-transparent border-0 py-3">
                                    <h6 class="mb-0 fw-semibold">
                                        <i class="fas fa-info-circle text-primary me-2"></i>Additional Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Incident Date -->
                                    <div class="mb-3">
                                        <label for="incident_date" class="form-label fw-semibold">
                                            Incident Date
                                        </label>
                                        <input type="datetime-local" 
                                               class="form-control @error('incident_date') is-invalid @enderror" 
                                               id="incident_date" 
                                               name="incident_date" 
                                               value="{{ old('incident_date') }}">
                                        @error('incident_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Reporter IP -->
                                    <div class="mb-3">
                                        <label for="reporter_ip" class="form-label fw-semibold">
                                            Reporter IP
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('reporter_ip') is-invalid @enderror" 
                                               id="reporter_ip" 
                                               name="reporter_ip" 
                                               value="{{ old('reporter_ip', request()->ip()) }}" 
                                               placeholder="IP Address">
                                        @error('reporter_ip')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.tickets.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-primary me-2" onclick="saveDraft()">
                                    <i class="fas fa-save me-2"></i>Save as Draft
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check me-2"></i>Create Ticket
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Scripts -->
    <script>
        // Auto-save draft functionality
        let autoSaveInterval;
        
        document.addEventListener('DOMContentLoaded', function() {
            // Start auto-save after 30 seconds of inactivity
            startAutoSave();
            
            // Reset auto-save on form input
            document.getElementById('ticketForm').addEventListener('input', function() {
                clearInterval(autoSaveInterval);
                startAutoSave();
            });
            
            // Character counter for description
            const description = document.getElementById('description');
            if (description) {
                description.addEventListener('input', function() {
                    updateCharCount(this, 'description-count');
                });
            }
            
            // Auto-fill current date for incident date if empty
            const incidentDate = document.getElementById('incident_date');
            if (incidentDate && !incidentDate.value) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                incidentDate.value = now.toISOString().slice(0, 16);
            }
        });
        
        function startAutoSave() {
            autoSaveInterval = setInterval(saveDraft, 30000); // Auto-save every 30 seconds
        }
        
        function saveDraft() {
            const formData = new FormData(document.getElementById('ticketForm'));
            formData.append('is_draft', '1');
            
            fetch('{{ route("dashboard.tickets.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Draft saved successfully', 'success');
                }
            })
            .catch(error => {
                console.log('Auto-save failed:', error);
            });
        }
        
        function updateCharCount(element, counterId) {
            const counter = document.getElementById(counterId);
            if (counter) {
                counter.textContent = element.value.length;
            }
        }
        
        function showToast(message, type = 'info') {
            // Simple toast notification
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
            toast.style.zIndex = '9999';
            toast.innerHTML = message;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
        
        // Form validation enhancement
        document.getElementById('ticketForm').addEventListener('submit', function(e) {
            const required = this.querySelectorAll('[required]');
            let isValid = true;
            
            required.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showToast('Please fill in all required fields', 'danger');
            }
        });
    </script>

    <!-- Custom Styles -->
    <style>
        .sticky-top {
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        .card {
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .btn {
            transition: all 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-1px);
        }
    </style>
@endsection
