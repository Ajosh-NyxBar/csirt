@extends('dashboard.layouts.main')

@section('container')
    <!-- Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                <i class="fas fa-ticket-alt text-white"></i>
            </div>
            <div>
                <h1 class="h2 mb-0 text-primary fw-bold">Ticketing System</h1>
                <p class="text-muted mb-0">Manage incident reports and responses</p>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tickets</li>
            </ol>
        </nav>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-white-50 mb-1">Total Tickets</h6>
                            <h3 class="mb-0">{{ $stats['total'] ?? 0 }}</h3>
                        </div>
                        <div class="ms-3">
                            <i class="fas fa-ticket-alt fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-white-50 mb-1">New Tickets</h6>
                            <h3 class="mb-0">{{ $stats['new'] ?? 0 }}</h3>
                        </div>
                        <div class="ms-3">
                            <i class="fas fa-plus-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-white-50 mb-1">In Progress</h6>
                            <h3 class="mb-0">{{ $stats['in_progress'] ?? 0 }}</h3>
                        </div>
                        <div class="ms-3">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-white-50 mb-1">Overdue</h6>
                            <h3 class="mb-0">{{ $stats['overdue'] ?? 0 }}</h3>
                        </div>
                        <div class="ms-3">
                            <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-header bg-white border-0 py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-filter text-primary me-2"></i>Filters & Actions
                    </h5>
                </div>
                <div class="col-md-6 text-end">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('dashboard.tickets.index', ['needs_response' => '1']) }}" 
                           class="btn {{ request('needs_response') == '1' ? 'btn-warning' : 'btn-outline-warning' }}">
                            <i class="fas fa-reply me-2"></i>Need Response
                        </a>
                        <a href="{{ route('dashboard.tickets.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Ticket
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.tickets.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Search</label>
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" 
                               placeholder="Ticket number, title, reporter...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Priority</label>
                        <select class="form-select" name="priority">
                            <option value="">All Priorities</option>
                            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                            <option value="critical" {{ request('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Category</label>
                        <select class="form-select" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Assigned To</label>
                        <select class="form-select" name="assigned_to">
                            <option value="">All Assignees</option>
                            @foreach($users ?? [] as $user)
                                <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <a href="{{ route('dashboard.tickets.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tickets Table -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-list text-primary me-2"></i>Tickets List
                </h5>
                <span class="text-muted">
                    Showing {{ $tickets->firstItem() ?? 0 }} to {{ $tickets->lastItem() ?? 0 }} 
                    of {{ $tickets->total() ?? 0 }} results
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            @if(isset($tickets) && $tickets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 py-3 px-4">Ticket #</th>
                                <th class="border-0 py-3">Title & Reporter</th>
                                <th class="border-0 py-3">Category</th>
                                <th class="border-0 py-3">Priority</th>
                                <th class="border-0 py-3">Status</th>
                                <th class="border-0 py-3">Assigned To</th>
                                <th class="border-0 py-3">Created</th>
                                <th class="border-0 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                                @php
                                    $needsResponse = $ticket->responses->where('is_visible_to_reporter', true)->isEmpty() && $ticket->status != 'closed';
                                @endphp
                                <tr class="ticket-row {{ $needsResponse ? 'table-warning' : '' }}">
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <div class="fw-bold text-primary">{{ $ticket->ticket_number }}</div>
                                                @if($needsResponse)
                                                    <span class="badge bg-warning text-dark small">Needs Response</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="fw-semibold">{{ Str::limit($ticket->subject, 50) }}</div>
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i>{{ $ticket->reporter_name }}
                                            <br><i class="fas fa-envelope me-1"></i>{{ $ticket->reporter_email }}
                                        </small>
                                    </td>
                                    <td class="py-3">
                                        @if($ticket->category)
                                            <span class="badge" style="background-color: {{ $ticket->category->color }}">
                                                <i class="{{ $ticket->category->icon }} me-1"></i>
                                                {{ $ticket->category->name }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <span class="{{ $ticket->priority_badge }}">
                                            {{ ucfirst($ticket->priority) }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <span class="{{ $ticket->status_badge }}">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        @if($ticket->assignedTo)
                                            <div class="d-flex align-items-center">
                                                <div class="bg-info rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user text-white small"></i>
                                                </div>
                                                <small>{{ $ticket->assignedTo->name }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Unassigned</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div>{{ $ticket->created_at->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $ticket->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('dashboard.tickets.show', $ticket->ticket_number) }}" 
                                               class="btn btn-sm btn-outline-info" 
                                               data-bs-toggle="tooltip" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($needsResponse)
                                                <a href="{{ route('dashboard.tickets.show', $ticket->ticket_number) }}#addResponse" 
                                                   class="btn btn-sm btn-warning" 
                                                   data-bs-toggle="tooltip" title="Reply to Ticket">
                                                    <i class="fas fa-reply"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('dashboard.tickets.edit', $ticket->ticket_number) }}" 
                                               class="btn btn-sm btn-outline-warning" 
                                               data-bs-toggle="tooltip" title="Edit Ticket">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('dashboard.tickets.destroy', $ticket->ticket_number) }}" 
                                                  method="post" class="d-inline">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this ticket?')"
                                                        data-bs-toggle="tooltip" title="Delete Ticket">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($tickets->hasPages())
                    <div class="px-4 py-3 border-top">
                        {{ $tickets->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-ticket-alt text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                    </div>
                    <h5 class="text-muted mb-2">No Tickets Found</h5>
                    <p class="text-muted mb-4">No tickets match your current filters or none have been created yet.</p>
                    <a href="{{ route('dashboard.tickets.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Ticket
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .ticket-row {
            transition: all 0.3s ease;
        }
        .ticket-row:hover {
            background-color: #f8f9ff;
            transform: scale(1.01);
        }
        .card {
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .btn-group .btn {
            transition: all 0.2s ease;
        }
        .btn-group .btn:hover {
            transform: translateY(-1px);
        }
    </style>

    <!-- JavaScript -->
    <script>
        // Auto-submit form when filters change
        document.querySelectorAll('#filterForm select').forEach(select => {
            select.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
@endsection
