<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Submitted Successfully - CSIRT Portal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --csirt-primary: #2c3e50;
            --csirt-secondary: #e74c3c;
            --csirt-accent: #3498db;
            --csirt-success: #27ae60;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .success-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .success-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, var(--csirt-success), #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px auto;
            animation: successPulse 2s infinite;
        }
        
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .ticket-number {
            background: linear-gradient(135deg, var(--csirt-accent), #2980b9);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 20px 0;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--csirt-accent), #2980b9);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--csirt-accent);
            color: var(--csirt-accent);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--csirt-accent);
            border-color: var(--csirt-accent);
            transform: translateY(-2px);
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid var(--csirt-accent);
        }
        
        .timeline-item {
            position: relative;
            padding-left: 40px;
            margin-bottom: 20px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 12px;
            top: 0;
            width: 2px;
            height: 100%;
            background: #e9ecef;
        }
        
        .timeline-icon {
            position: absolute;
            left: 0;
            top: 0;
            width: 24px;
            height: 24px;
            background: var(--csirt-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
        }
        
        .timeline-item.active .timeline-icon {
            background: var(--csirt-success);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="fas fa-shield-alt me-2"></i>CSIRT Portal
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="/contact">Contact</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message -->
                <div class="success-container p-5 text-center">
                    <div class="success-icon">
                        <i class="fas fa-check fa-3x text-white"></i>
                    </div>
                    
                    <h1 class="display-5 fw-bold text-success mb-3">
                        Ticket Submitted Successfully!
                    </h1>
                    
                    <p class="lead text-muted mb-4">
                        Thank you for reporting the security incident. Your ticket has been received 
                        and our CSIRT team has been notified.
                    </p>
                    
                    <!-- Ticket Information -->
                    <div class="ticket-number">
                        {{ $ticket->ticket_number }}
                    </div>
                    
                    <div class="info-card text-start">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            Ticket Details
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Title:</strong><br>{{ $ticket->title }}</p>
                                <p><strong>Priority:</strong><br>
                                    <span class="{{ $ticket->priority_badge }}">
                                        {{ ucfirst($ticket->priority) }}
                                    </span>
                                </p>
                                <p><strong>Category:</strong><br>
                                    <span class="badge" style="background-color: {{ $ticket->category->color }}">
                                        <i class="{{ $ticket->category->icon }} me-1"></i>
                                        {{ $ticket->category->name }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Reporter:</strong><br>{{ $ticket->reporter_name }}</p>
                                <p><strong>Email:</strong><br>{{ $ticket->reporter_email }}</p>
                                <p><strong>Submitted:</strong><br>{{ $ticket->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- What Happens Next -->
                    <div class="info-card text-start">
                        <h5 class="mb-3">
                            <i class="fas fa-route text-primary me-2"></i>
                            What Happens Next?
                        </h5>
                        
                        <div class="timeline-item active">
                            <div class="timeline-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <strong>Ticket Submitted</strong>
                                <p class="text-muted mb-0">Your incident report has been successfully submitted and assigned ticket number {{ $ticket->ticket_number }}.</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div>
                                <strong>Initial Review</strong>
                                <p class="text-muted mb-0">Our CSIRT team will review your ticket within 1 hour and may contact you for additional information.</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div>
                                <strong>Assignment & Investigation</strong>
                                <p class="text-muted mb-0">A specialist will be assigned to investigate and respond to your incident.</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>
                                <strong>Updates & Resolution</strong>
                                <p class="text-muted mb-0">You'll receive email updates on the progress and final resolution of your incident.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Important Information -->
                    <div class="alert alert-info text-start">
                        <h6><i class="fas fa-exclamation-circle me-2"></i>Important Information</h6>
                        <ul class="mb-0">
                            <li><strong>Save your ticket number</strong> ({{ $ticket->ticket_number }}) for future reference</li>
                            <li><strong>Check your email</strong> for confirmation and updates</li>
                            <li><strong>Response time:</strong> We aim to respond within 1-4 hours depending on priority</li>
                            <li><strong>Track your ticket:</strong> Use the tracking system below to monitor progress</li>
                        </ul>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center mt-4">
                        <a href="{{ route('public.tickets.track') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Track This Ticket
                        </a>
                        <a href="{{ route('public.tickets.create') }}" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-2"></i>Report Another Incident
                        </a>
                        <a href="/" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto-redirect to track ticket -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 bg-light">
                    <div class="card-body text-center">
                        <h6 class="mb-3">Want to bookmark this ticket?</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" value="{{ url('/ticket/' . $ticket->ticket_number) }}" readonly id="ticketUrl">
                            <button class="btn btn-outline-secondary" type="button" onclick="copyTicketUrl()">
                                <i class="fas fa-copy"></i> Copy Link
                            </button>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            You can use this link to directly access your ticket status anytime.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function copyTicketUrl() {
            const urlInput = document.getElementById('ticketUrl');
            urlInput.select();
            urlInput.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(urlInput.value);
            
            const button = event.target.closest('button');
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Copied!';
            button.classList.remove('btn-outline-secondary');
            button.classList.add('btn-success');
            
            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.classList.remove('btn-success');
                button.classList.add('btn-outline-secondary');
            }, 2000);
        }
        
        // Auto-focus on ticket number for easy copying
        window.addEventListener('load', function() {
            const ticketNumber = '{{ $ticket->ticket_number }}';
            console.log('Ticket submitted:', ticketNumber);
            
            // Optional: Auto-redirect to tracking page after 30 seconds
            // setTimeout(() => {
            //     window.location.href = '{{ route("public.tickets.track") }}';
            // }, 30000);
        });
    </script>
</body>
</html>
