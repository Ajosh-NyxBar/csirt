@extends('dashboard.layouts.main')

@section('container')
    <!-- Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-warning bg-gradient rounded-circle p-2 me-3">
                <i class="fas fa-edit text-white"></i>
            </div>
            <div>
                <h1 class="h2 mb-0 text-warning fw-bold">Edit Ticket</h1>
                <p class="text-muted mb-0">{{ $ticket->ticket_number }}</p>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard.tickets.index') }}" class="text-decoration-none">Tickets</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard.tickets.show', $ticket->ticket_number) }}" class="text-decoration-none">{{ $ticket->ticket_number }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-edit text-warning me-2"></i>Update Ticket Information
                </h5>
                <div class="d-flex gap-2">
                    <span class="{{ $ticket->status_badge }}">
                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                    </span>
                    <span class="{{ $ticket->priority_badge }}">
                        {{ ucfirst($ticket->priority) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.tickets.update', $ticket->ticket_number) }}" method="POST" enctype="multipart/form-data" id="ticketForm">
                @csrf
                @method('PUT')
                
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
                                   value="{{ old('title', $ticket->title) }}" 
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
                                      required>{{ old('description', $ticket->description) }}</textarea>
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
                                      placeholder="Technical details, logs, error messages, etc.">{{ old('incident_details', $ticket->incident_details) }}</textarea>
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
                                   value="{{ old('affected_systems', $ticket->affected_systems) }}" 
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
                                                   value="{{ old('reporter_name', $ticket->reporter_name) }}" 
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
                                                   value="{{ old('reporter_email', $ticket->reporter_email) }}" 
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
                                                   value="{{ old('reporter_phone', $ticket->reporter_phone) }}">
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
                                                   value="{{ old('reporter_organization', $ticket->reporter_organization) }}">
                                            @error('reporter_organization')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Attachments -->
                        @if($ticket->attachments && count($ticket->attachments) > 0)
                            <div class="card bg-light border-0 mb-3">
                                <div class="card-header bg-transparent border-0 py-3">
                                    <h6 class="mb-0 fw-semibold">
                                        <i class="fas fa-paperclip text-primary me-2"></i>Current Attachments
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($ticket->attachments as $index => $attachment)
                                            <div class="col-md-6 mb-2">
                                                <div class="d-flex align-items-center justify-content-between p-2 border rounded">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file me-2"></i>
                                                        <span>{{ $attachment['name'] }}</span>
                                                    </div>
                                                    <div>
                                                        <a href="{{ $attachment['url'] }}" class="btn btn-sm btn-outline-primary me-1" target="_blank">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="removeAttachment({{ $index }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="remove_attachments[]" id="remove_attachment_{{ $index }}" value="">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- New Attachments -->
                        <div class="mb-3">
                            <label for="attachments" class="form-label fw-semibold">
                                Add New Attachments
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
                            <!-- Ticket Info -->
                            <div class="card bg-info text-white mb-3">
                                <div class="card-body text-center">
                                    <h6 class="text-white-50">Ticket Number</h6>
                                    <h4 class="mb-1">{{ $ticket->ticket_number }}</h4>
                                    <small>Created {{ $ticket->created_at->diffForHumans() }}</small>
                                </div>
                            </div>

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
                                                    <option value="{{ $category->id }}" 
                                                            {{ old('category_id', $ticket->category_id) == $category->id ? 'selected' : '' }}>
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
                                            <option value="low" {{ old('priority', $ticket->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                            <option value="medium" {{ old('priority', $ticket->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="high" {{ old('priority', $ticket->priority) == 'high' ? 'selected' : '' }}>High</option>
                                            <option value="critical" {{ old('priority', $ticket->priority) == 'critical' ? 'selected' : '' }}>Critical</option>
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
                                            <option value="new" {{ old('status', $ticket->status) == 'new' ? 'selected' : '' }}>New</option>
                                            <option value="assigned" {{ old('status', $ticket->status) == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                            <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="resolved" {{ old('status', $ticket->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                            <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>Closed</option>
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
                                                    <option value="{{ $user->id }}" 
                                                            {{ old('assigned_to', $ticket->assigned_to) == $user->id ? 'selected' : '' }}>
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
                                               value="{{ old('incident_date', $ticket->incident_date ? $ticket->incident_date->format('Y-m-d\TH:i') : '') }}">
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
                                               value="{{ old('reporter_ip', $ticket->reporter_ip) }}" 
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
                            <a href="{{ route('dashboard.tickets.show', $ticket->ticket_number) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Ticket
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-primary me-2" onclick="saveDraft()">
                                    <i class="fas fa-save me-2"></i>Save as Draft
                                </button>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-check me-2"></i>Update Ticket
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
        // Auto-save functionality
        let autoSaveInterval;
        
        document.addEventListener('DOMContentLoaded', function() {
            startAutoSave();
            
            document.getElementById('ticketForm').addEventListener('input', function() {
                clearInterval(autoSaveInterval);
                startAutoSave();
            });
        });
        
        function startAutoSave() {
            autoSaveInterval = setInterval(saveDraft, 30000);
        }
        
        function saveDraft() {
            const formData = new FormData(document.getElementById('ticketForm'));
            formData.append('is_draft', '1');
            
            fetch('{{ route("dashboard.tickets.update", $ticket->ticket_number) }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Changes saved automatically', 'success');
                }
            })
            .catch(error => {
                console.log('Auto-save failed:', error);
            });
        }
        
        function removeAttachment(index) {
            if (confirm('Are you sure you want to remove this attachment?')) {
                document.getElementById('remove_attachment_' + index).value = '1';
                event.target.closest('.col-md-6').style.display = 'none';
            }
        }
        
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
            toast.style.zIndex = '9999';
            toast.innerHTML = message;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
        
        // Status change tracking
        const originalStatus = '{{ $ticket->status }}';
        document.getElementById('status').addEventListener('change', function() {
            if (this.value !== originalStatus) {
                showToast('Status will be updated when you save the ticket', 'info');
            }
        });
        
        // Form validation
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
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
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
        
        .attachment-item {
            transition: all 0.3s ease;
        }
        
        .attachment-item.removing {
            opacity: 0.5;
            transform: scale(0.95);
        }
    </style>
@endsection
