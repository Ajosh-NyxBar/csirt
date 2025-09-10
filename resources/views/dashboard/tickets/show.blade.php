@extends('dashboard.layouts.main')

@section('container')
    <!-- Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                <i class="fas fa-ticket-alt text-white"></i>
            </div>
            <div>
                <h1 class="h2 mb-0 text-primary fw-bold">Ticket Details</h1>
                <p class="text-muted mb-0">{{ $ticket->ticket_number }}</p>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard.tickets.index') }}" class="text-decoration-none">Tickets</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $ticket->ticket_number }}</li>
            </ol>
        </nav>
    </div>

    <!-- Ticket Information -->
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Ticket Details Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-info-circle text-primary me-2"></i>Ticket Information
                        </h5>
                        <div class="d-flex gap-2">
                            <a href="{{ route('dashboard.tickets.edit', $ticket->ticket_number) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <button type="button" class="btn btn-outline-primary btn-sm" 
                                    data-bs-toggle="modal" data-bs-target="#assignModal">
                                <i class="fas fa-user-plus me-1"></i>Assign
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="fw-bold text-dark mb-3">{{ $ticket->title }}</h4>
                            <div class="mb-3">
                                <strong>Description:</strong>
                                <div class="mt-2 p-3 bg-light rounded">
                                    {{ $ticket->description }}
                                </div>
                            </div>
                            
                            @if($ticket->incident_details)
                                <div class="mb-3">
                                    <strong>Incident Details:</strong>
                                    <div class="mt-2 p-3 bg-light rounded">
                                        {!! nl2br(e($ticket->incident_details)) !!}
                                    </div>
                                </div>
                            @endif

                            @if($ticket->affected_systems)
                                <div class="mb-3">
                                    <strong>Affected Systems:</strong>
                                    <div class="mt-2">
                                        @foreach(explode(',', $ticket->affected_systems) as $system)
                                            <span class="badge bg-secondary me-1">{{ trim($system) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block">Status</small>
                                        <span class="{{ $ticket->status_badge }}">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block">Priority</small>
                                        <span class="{{ $ticket->priority_badge }}">
                                            {{ ucfirst($ticket->priority) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block">Category</small>
                                        @if($ticket->category)
                                            <span class="badge" style="background-color: {{ $ticket->category->color }}">
                                                <i class="{{ $ticket->category->icon }} me-1"></i>
                                                {{ $ticket->category->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">No Category</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block">Assigned To</small>
                                        @if($ticket->assignedTo)
                                            <div class="d-flex align-items-center">
                                                <div class="bg-info rounded-circle me-2" style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user text-white" style="font-size: 0.7rem;"></i>
                                                </div>
                                                <small>{{ $ticket->assignedTo->name }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Unassigned</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block">Created</small>
                                        <div>{{ $ticket->created_at->format('M d, Y H:i') }}</div>
                                        <small class="text-muted">{{ $ticket->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block">Last Updated</small>
                                        <div>{{ $ticket->updated_at->format('M d, Y H:i') }}</div>
                                        <small class="text-muted">{{ $ticket->updated_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reporter Information -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-user text-primary me-2"></i>Reporter Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Name:</strong> {{ $ticket->reporter_name }}
                            </div>
                            <div class="mb-3">
                                <strong>Email:</strong> 
                                <a href="mailto:{{ $ticket->reporter_email }}" class="text-decoration-none">
                                    {{ $ticket->reporter_email }}
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if($ticket->reporter_phone)
                                <div class="mb-3">
                                    <strong>Phone:</strong> {{ $ticket->reporter_phone }}
                                </div>
                            @endif
                            @if($ticket->reporter_organization)
                                <div class="mb-3">
                                    <strong>Organization:</strong> {{ $ticket->reporter_organization }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attachments -->
            @if($ticket->attachments && count($ticket->attachments) > 0)
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-paperclip text-primary me-2"></i>Attachments
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($ticket->attachments as $attachment)
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center p-3 border rounded">
                                        <div class="me-3">
                                            <i class="fas fa-file fa-2x text-muted"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">{{ $attachment['name'] }}</div>
                                            <small class="text-muted">{{ $attachment['size'] }}</small>
                                        </div>
                                        <div>
                                            <a href="{{ $attachment['url'] }}" class="btn btn-sm btn-outline-primary" 
                                               target="_blank">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Response Timeline -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-comments text-primary me-2"></i>Response Timeline
                        </h5>
                        <button type="button" class="btn btn-primary btn-sm" 
                                data-bs-toggle="modal" data-bs-target="#responseModal">
                            <i class="fas fa-reply me-1"></i>Add Response
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($ticket->responses && $ticket->responses->count() > 0)
                        <div class="timeline">
                            @foreach($ticket->responses->sortBy('created_at') as $response)
                                <div class="timeline-item">
                                    <div class="timeline-marker {{ $response->is_visible_to_reporter ? '' : 'bg-warning' }}"></div>
                                    <div class="timeline-content {{ $response->is_visible_to_reporter ? '' : 'border-warning' }}">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <div class="fw-semibold">{{ $response->user->name }}</div>
                                                <div class="d-flex gap-2 mt-1">
                                                    <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $response->type)) }}</span>
                                                    @if(!$response->is_visible_to_reporter)
                                                        <span class="badge bg-warning">Internal</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $response->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="mb-0">
                                            {!! nl2br(e($response->message)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-comments text-muted mb-3" style="font-size: 2rem; opacity: 0.3;"></i>
                            <p class="text-muted">No responses yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-bolt text-primary me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($ticket->status === 'new')
                            <form action="{{ route('dashboard.tickets.update', $ticket->ticket_number) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="assigned">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-play me-2"></i>Start Working
                                </button>
                            </form>
                        @endif

                        @if(in_array($ticket->status, ['assigned', 'in_progress']))
                            <form action="{{ route('dashboard.tickets.update', $ticket->ticket_number) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="btn btn-info w-100">
                                    <i class="fas fa-check me-2"></i>Mark as Resolved
                                </button>
                            </form>
                        @endif

                        @if($ticket->status === 'resolved')
                            <form action="{{ route('dashboard.tickets.update', $ticket->ticket_number) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="closed">
                                <button type="submit" class="btn btn-secondary w-100">
                                    <i class="fas fa-times me-2"></i>Close Ticket
                                </button>
                            </form>
                        @endif

                        <button type="button" class="btn btn-outline-primary w-100" 
                                data-bs-toggle="modal" data-bs-target="#priorityModal">
                            <i class="fas fa-flag me-2"></i>Change Priority
                        </button>
                    </div>
                </div>
            </div>

            <!-- Related Information -->
            @if($ticket->reporter_ip || $ticket->incident_date)
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-info text-primary me-2"></i>Technical Details
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($ticket->reporter_ip)
                            <div class="mb-3">
                                <strong>Reporter IP:</strong>
                                <div class="mt-1">
                                    <code>{{ $ticket->reporter_ip }}</code>
                                </div>
                            </div>
                        @endif
                        
                        @if($ticket->incident_date)
                            <div class="mb-3">
                                <strong>Incident Date:</strong>
                                <div class="mt-1">{{ $ticket->incident_date->format('M d, Y H:i') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modals -->
    @include('dashboard.tickets.modals.assign')
    @include('dashboard.tickets.modals.response')
    @include('dashboard.tickets.modals.priority')

    <!-- Timeline Styles -->
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }
        .timeline-marker {
            position: absolute;
            left: -23px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #007bff;
            border: 3px solid #fff;
            box-shadow: 0 0 0 2px #dee2e6;
        }
        .timeline-marker.bg-warning {
            background: #ffc107;
        }
        .timeline-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        .timeline-content.border-warning {
            border-left-color: #ffc107;
            background: #fff8e1;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto open response modal if URL has #addResponse
            if (window.location.hash === '#addResponse') {
                const responseModal = new bootstrap.Modal(document.getElementById('responseModal'));
                responseModal.show();
            }
        });
    </script>
@endsection
