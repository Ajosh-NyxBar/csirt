<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ticket {{ $ticket->ticket_number }} - CSIRT Portal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Box Icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <style>
        :root {
            --csirt-primary: #2c3e50;
            --csirt-secondary: #e74c3c;
            --csirt-accent: #3498db;
            --csirt-success: #27ae60;
            --csirt-warning: #f39c12;
            --csirt-info: #3498db;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .ticket-header {
            background: linear-gradient(135deg, var(--csirt-primary) 0%, var(--csirt-accent) 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        
        .ticket-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }
        
        .status-new { background: #3498db; color: white; }
        .status-assigned { background: #f39c12; color: white; }
        .status-in_progress { background: #e67e22; color: white; }
        .status-resolved { background: #27ae60; color: white; }
        .status-closed { background: #95a5a6; color: white; }
        
        .priority-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .priority-low { background: #d4edda; color: #155724; }
        .priority-medium { background: #fff3cd; color: #856404; }
        .priority-high { background: #f8d7da; color: #721c24; }
        .priority-critical { background: #721c24; color: white; }
        
        .ticket-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border: none;
        }
        
        .card-body-custom {
            padding: 2rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            border-left: 4px solid var(--csirt-accent);
        }
        
        .info-label {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .info-value {
            font-size: 1rem;
            color: var(--csirt-primary);
            font-weight: 500;
        }
        
        .response-timeline {
            position: relative;
            padding-left: 2rem;
        }
        
        .response-timeline::before {
            content: '';
            position: absolute;
            left: 1rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        
        .response-item {
            position: relative;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            margin-left: 1rem;
        }
        
        .response-item::before {
            content: '';
            position: absolute;
            left: -1.5rem;
            top: 1.5rem;
            width: 12px;
            height: 12px;
            background: var(--csirt-accent);
            border: 3px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 3px #dee2e6;
        }
        
        .response-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        
        .response-author {
            font-weight: 600;
            color: var(--csirt-primary);
        }
        
        .response-time {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .response-content {
            color: #495057;
            line-height: 1.6;
        }
        
        .btn-back {
            background: transparent;
            border: 2px solid var(--csirt-accent);
            color: var(--csirt-accent);
            border-radius: 10px;
            padding: 0.7rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-back:hover {
            background: var(--csirt-accent);
            color: white;
            text-decoration: none;
        }
        
        .empty-responses {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .empty-responses i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .ticket-number {
                font-size: 1.5rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .response-timeline {
                padding-left: 1rem;
            }
            
            .response-item {
                margin-left: 0.5rem;
            }
            
            .response-item::before {
                left: -1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="ticket-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="ticket-number">{{ $ticket->ticket_number }}</div>
                    <h4 class="mb-3">{{ $ticket->title }}</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="status-badge status-{{ $ticket->status }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                        <span class="priority-badge priority-{{ $ticket->priority }}">
                            {{ ucfirst($ticket->priority) }} Priority
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('public.tickets.track') }}" class="btn-back">
                        <i class="bx bx-arrow-back me-2"></i>Back to Tracking
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Ticket Details -->
                <div class="ticket-card">
                    <div class="card-header-custom">
                        <h5 class="mb-0">
                            <i class="bx bx-info-circle me-2"></i>Incident Details
                        </h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="mb-4">
                            <h6 class="info-label">Description</h6>
                            <div class="info-value">{{ $ticket->description }}</div>
                        </div>
                        
                        @if($ticket->affected_systems)
                        <div class="mb-4">
                            <h6 class="info-label">Affected Systems</h6>
                            <div class="info-value">{{ $ticket->affected_systems }}</div>
                        </div>
                        @endif
                        
                        @if($ticket->incident_date)
                        <div class="mb-4">
                            <h6 class="info-label">Incident Date</h6>
                            <div class="info-value">{{ \Carbon\Carbon::parse($ticket->incident_date)->format('F j, Y g:i A') }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Responses -->
                <div class="ticket-card">
                    <div class="card-header-custom">
                        <h5 class="mb-0">
                            <i class="bx bx-message-dots me-2"></i>Communication History
                        </h5>
                    </div>
                    <div class="card-body-custom">
                        @if($ticket->responses && $ticket->responses->count() > 0)
                            <div class="response-timeline">
                                @foreach($ticket->responses->where('is_visible_to_reporter', true)->sortBy('created_at') as $response)
                                <div class="response-item">
                                    <div class="response-header">
                                        <div class="response-author">
                                            @if($response->sender_type === 'staff')
                                                <i class="bx bx-user-check text-primary me-1"></i>
                                                CSIRT Team
                                                <span class="badge bg-primary ms-2">{{ ucfirst(str_replace('_', ' ', $response->type)) }}</span>
                                            @elseif($response->sender_type === 'system')
                                                <i class="bx bx-bot text-info me-1"></i>
                                                System
                                            @else
                                                <i class="bx bx-user text-secondary me-1"></i>
                                                You
                                            @endif
                                        </div>
                                        <div class="response-time">
                                            {{ $response->created_at->format('M j, Y g:i A') }}
                                        </div>
                                    </div>
                                    <div class="response-content">
                                        {!! nl2br(e($response->message)) !!}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-responses">
                                <i class="bx bx-message-x"></i>
                                <h6>No responses yet</h6>
                                <p class="mb-0">Our team will respond to your incident report soon.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Ticket Information -->
                <div class="ticket-card">
                    <div class="card-header-custom">
                        <h6 class="mb-0">
                            <i class="bx bx-info me-2"></i>Ticket Information
                        </h6>
                    </div>
                    <div class="card-body-custom">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Category</div>
                                <div class="info-value">
                                    <i class="bx bx-tag me-1"></i>
                                    {{ $ticket->category->name }}
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">Submitted</div>
                                <div class="info-value">
                                    <i class="bx bx-calendar me-1"></i>
                                    {{ $ticket->created_at->format('M j, Y g:i A') }}
                                </div>
                            </div>
                            
                            @if($ticket->assigned_to)
                            <div class="info-item">
                                <div class="info-label">Assigned To</div>
                                <div class="info-value">
                                    <i class="bx bx-user-check me-1"></i>
                                    CSIRT Team
                                </div>
                            </div>
                            @endif
                            
                            @if($ticket->resolved_at)
                            <div class="info-item">
                                <div class="info-label">Resolved</div>
                                <div class="info-value">
                                    <i class="bx bx-check-circle me-1"></i>
                                    {{ \Carbon\Carbon::parse($ticket->resolved_at)->format('M j, Y g:i A') }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Reporter Information -->
                <div class="ticket-card">
                    <div class="card-header-custom">
                        <h6 class="mb-0">
                            <i class="bx bx-user me-2"></i>Reporter Information
                        </h6>
                    </div>
                    <div class="card-body-custom">
                        <div class="info-item mb-3">
                            <div class="info-label">Name</div>
                            <div class="info-value">{{ $ticket->reporter_name }}</div>
                        </div>
                        
                        <div class="info-item mb-3">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $ticket->reporter_email }}</div>
                        </div>
                        
                        @if($ticket->reporter_organization)
                        <div class="info-item mb-3">
                            <div class="info-label">Organization</div>
                            <div class="info-value">{{ $ticket->reporter_organization }}</div>
                        </div>
                        @endif
                        
                        @if($ticket->reporter_phone)
                        <div class="info-item">
                            <div class="info-label">Phone</div>
                            <div class="info-value">{{ $ticket->reporter_phone }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Help Section -->
                <div class="ticket-card">
                    <div class="card-header-custom">
                        <h6 class="mb-0">
                            <i class="bx bx-help-circle me-2"></i>Need Help?
                        </h6>
                    </div>
                    <div class="card-body-custom">
                        <div class="info-item mb-3">
                            <div class="info-label">Emergency Hotline</div>
                            <div class="info-value">
                                <i class="bx bx-phone me-1"></i>
                                +62-XXX-XXXX-XXXX
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Email Support</div>
                            <div class="info-value">
                                <i class="bx bx-envelope me-1"></i>
                                csirt@purwakartakab.go.id
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Spacing -->
    <div style="height: 100px;"></div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
