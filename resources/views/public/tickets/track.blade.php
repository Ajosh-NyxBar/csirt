<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Track Incident - CSIRT Portal</title>
    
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
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .track-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .track-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
        }
        
        .track-header {
            background: linear-gradient(135deg, var(--csirt-primary) 0%, var(--csirt-accent) 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .track-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }
        
        .track-body {
            padding: 2rem;
        }
        
        .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--csirt-accent);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-track {
            background: linear-gradient(135deg, var(--csirt-secondary) 0%, #c0392b 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 2rem;
            color: white;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-track:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
            color: white;
        }
        
        .btn-home {
            background: transparent;
            border: 2px solid var(--csirt-accent);
            color: var(--csirt-accent);
            border-radius: 12px;
            padding: 10px 2rem;
            font-weight: 600;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        
        .btn-home:hover {
            background: var(--csirt-accent);
            color: white;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
        }
        
        .info-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .info-section h6 {
            color: var(--csirt-primary);
            margin-bottom: 1rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .info-item i {
            color: var(--csirt-accent);
            margin-right: 0.5rem;
            width: 20px;
        }
    </style>
</head>
<body>
    <div class="track-container">
        <div class="track-card">
            <div class="track-header">
                <div class="track-icon">
                    <i class="bx bx-search"></i>
                </div>
                <h3 class="mb-0">Track Your Incident</h3>
                <p class="mb-0 opacity-75">Monitor the status of your reported security incident</p>
            </div>
            
            <div class="track-body">
                @if (session('error'))
                    <div class="alert alert-warning">
                        <i class="bx bx-error-circle me-2"></i>
                        {{ session('error') }}
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="bx bx-error-circle me-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif
                
                <form action="{{ route('public.tickets.track.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="ticket_number" class="form-label">
                            <i class="bx bx-hash me-1"></i>Ticket Number
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="ticket_number" 
                            name="ticket_number" 
                            placeholder="e.g., TKT20250910001"
                            value="{{ $ticketNumber ?? old('ticket_number') }}"
                            required
                        >
                        <div class="form-text">Enter the ticket number provided when you submitted your incident report</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="bx bx-envelope me-1"></i>Email Address
                        </label>
                        <input 
                            type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            placeholder="your.email@domain.com"
                            value="{{ old('email') }}"
                            required
                        >
                        <div class="form-text">Enter the email address used when reporting the incident</div>
                    </div>
                    
                    <button type="submit" class="btn btn-track">
                        <i class="bx bx-search me-2"></i>Track Incident
                    </button>
                </form>
                
                <a href="{{ url('/') }}" class="btn btn-home">
                    <i class="bx bx-home me-2"></i>Back to Home
                </a>
                
                <div class="info-section">
                    <h6><i class="bx bx-info-circle me-2"></i>Need Help?</h6>
                    <div class="info-item">
                        <i class="bx bx-phone"></i>
                        <span>Contact our helpdesk at +62-XXX-XXXX-XXXX</span>
                    </div>
                    <div class="info-item">
                        <i class="bx bx-envelope"></i>
                        <span>Email us at csirt@purwakartakab.go.id</span>
                    </div>
                    <div class="info-item">
                        <i class="bx bx-time"></i>
                        <span>Available 24/7 for critical incidents</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
