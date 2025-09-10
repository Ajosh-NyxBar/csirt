<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Security Incident Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .alert-badge {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 10px;
        }
        .ticket-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            margin: 20px 0;
        }
        .ticket-number {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .info-item {
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 15px;
        }
        .info-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .info-value {
            font-size: 14px;
            color: #2c3e50;
            font-weight: 500;
        }
        .description-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .priority-high {
            background: #f8d7da;
            color: #721c24;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .priority-medium {
            background: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .priority-low {
            background: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .priority-critical {
            background: #721c24;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 0 10px;
        }
        .btn-primary {
            background: #e74c3c;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .footer {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 6px;
            margin-top: 30px;
            font-size: 14px;
        }
        .footer a {
            color: #3498db;
            text-decoration: none;
        }
        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            .action-buttons .btn {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="alert-badge">🚨 SECURITY ALERT</div>
            <h1>Purwakarta CSIRT</h1>
            <p style="margin: 0; opacity: 0.9;">New Security Incident Report</p>
        </div>

        <div class="ticket-info">
            <div class="ticket-number">{{ $ticket->ticket_number }}</div>
            <h2 style="margin: 0; color: #2c3e50;">{{ $ticket->title }}</h2>
            <div style="margin-top: 10px;">
                <span class="priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }} Priority</span>
                <span style="margin-left: 15px; color: #6c757d;">
                    📁 {{ $ticket->category->name }}
                </span>
            </div>
        </div>

        <div class="description-box">
            <div class="info-label">Incident Description</div>
            <div style="font-size: 14px; color: #2c3e50;">
                {{ $ticket->description }}
            </div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Reporter Name</div>
                <div class="info-value">{{ $ticket->reporter_name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Reporter Email</div>
                <div class="info-value">{{ $ticket->reporter_email }}</div>
            </div>
            @if($ticket->reporter_organization)
            <div class="info-item">
                <div class="info-label">Organization</div>
                <div class="info-value">{{ $ticket->reporter_organization }}</div>
            </div>
            @endif
            @if($ticket->reporter_phone)
            <div class="info-item">
                <div class="info-label">Phone Number</div>
                <div class="info-value">{{ $ticket->reporter_phone }}</div>
            </div>
            @endif
            <div class="info-item">
                <div class="info-label">Submitted At</div>
                <div class="info-value">{{ $ticket->created_at->format('F j, Y g:i A') }}</div>
            </div>
            @if($ticket->incident_date)
            <div class="info-item">
                <div class="info-label">Incident Date</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($ticket->incident_date)->format('F j, Y g:i A') }}</div>
            </div>
            @endif
        </div>

        @if($ticket->affected_systems)
        <div class="description-box">
            <div class="info-label">Affected Systems</div>
            <div style="font-size: 14px; color: #2c3e50;">
                {{ $ticket->affected_systems }}
            </div>
        </div>
        @endif

        <div class="action-buttons">
            <a href="{{ $ticketUrl }}" class="btn btn-primary">View Full Ticket</a>
            <a href="mailto:{{ $ticket->reporter_email }}?subject=RE: {{ $ticket->ticket_number }}" class="btn">Reply to Reporter</a>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 6px; margin: 20px 0;">
            <h3 style="margin: 0 0 10px 0; color: #2c3e50;">⚡ Immediate Actions Required:</h3>
            <ul style="margin: 0; padding-left: 20px; color: #495057;">
                <li>Acknowledge this incident within <strong>1 hour</strong></li>
                <li>Assign a CSIRT team member to investigate</li>
                <li>Contact reporter if additional information is needed</li>
                <li>Update ticket status as investigation progresses</li>
                @if($ticket->priority === 'critical' || $ticket->priority === 'high')
                <li><strong>⚠️ {{ ucfirst($ticket->priority) }} priority - Escalate immediately!</strong></li>
                @endif
            </ul>
        </div>

        <div class="footer">
            <strong>Purwakarta CSIRT Team</strong><br>
            📧 csirt@purwakartakab.go.id<br>
            📞 Emergency Hotline: +62-XXX-XXXX-XXXX<br>
            🌐 <a href="{{ url('/') }}">purwakartakab.go.id/csirt</a>
            
            <p style="margin-top: 15px; font-size: 12px; opacity: 0.8;">
                This is an automated notification from the CSIRT incident management system.<br>
                Please do not reply to this email. Use the ticket system for all communications.
            </p>
        </div>
    </div>
</body>
</html>
