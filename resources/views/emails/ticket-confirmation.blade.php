<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Report Confirmation</title>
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
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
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
        .success-badge {
            background: #27ae60;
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
            border-left: 4px solid #27ae60;
            margin: 20px 0;
            text-align: center;
        }
        .ticket-number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .status-info {
            background: #e8f5e8;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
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
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 0 10px;
        }
        .btn-secondary {
            background: #3498db;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .next-steps {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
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
        .timeline {
            border-left: 3px solid #27ae60;
            padding-left: 20px;
            margin: 20px 0;
        }
        .timeline-item {
            margin-bottom: 15px;
            position: relative;
        }
        .timeline-item::before {
            content: '✓';
            position: absolute;
            left: -30px;
            top: 0;
            background: #27ae60;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            text-align: center;
            line-height: 20px;
            font-size: 12px;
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
            <div class="success-badge">✅ RECEIVED</div>
            <h1>Thank You!</h1>
            <p style="margin: 0; opacity: 0.9;">Your security incident report has been received</p>
        </div>

        <div class="ticket-info">
            <div style="color: #27ae60; font-size: 16px; margin-bottom: 10px;">Your Ticket Number</div>
            <div class="ticket-number">{{ $ticket->ticket_number }}</div>
            <p style="margin: 10px 0 0 0; color: #6c757d;">Please save this number for tracking your report</p>
        </div>

        <div class="status-info">
            <h3 style="margin: 0 0 15px 0; color: #2c3e50;">📋 Report Summary</h3>
            <div style="margin-bottom: 10px;">
                <strong>Title:</strong> {{ $ticket->title }}
            </div>
            <div style="margin-bottom: 10px;">
                <strong>Category:</strong> {{ $ticket->category->name }}
            </div>
            <div style="margin-bottom: 10px;">
                <strong>Priority:</strong> {{ ucfirst($ticket->priority) }}
            </div>
            <div>
                <strong>Submitted:</strong> {{ $ticket->created_at->format('F j, Y g:i A') }}
            </div>
        </div>

        <div class="next-steps">
            <h3 style="margin: 0 0 15px 0; color: #2c3e50;">🔄 What Happens Next?</h3>
            <div class="timeline">
                <div class="timeline-item">
                    <strong>Acknowledgment (within 1 hour)</strong><br>
                    <span style="color: #6c757d;">Our CSIRT team will acknowledge your report and assign it to a specialist.</span>
                </div>
                <div class="timeline-item">
                    <strong>Investigation (24-72 hours)</strong><br>
                    <span style="color: #6c757d;">We'll investigate the incident and may contact you for additional information.</span>
                </div>
                <div class="timeline-item">
                    <strong>Updates & Resolution</strong><br>
                    <span style="color: #6c757d;">You'll receive regular updates on the investigation progress and final resolution.</span>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ $trackingUrl }}" class="btn">Track Your Report</a>
            <a href="{{ route('public.tickets.track') }}" class="btn btn-secondary">Track Another Report</a>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 6px; margin: 20px 0;">
            <h3 style="margin: 0 0 15px 0; color: #2c3e50;">📞 Need Immediate Assistance?</h3>
            <div class="info-grid">
                <div style="text-align: center;">
                    <div style="font-size: 18px; color: #e74c3c; font-weight: bold;">🚨 Emergency</div>
                    <div>+62-XXX-XXXX-XXXX</div>
                    <div style="font-size: 12px; color: #6c757d;">24/7 Critical Incidents</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 18px; color: #3498db; font-weight: bold;">📧 Email</div>
                    <div>csirt@purwakartakab.go.id</div>
                    <div style="font-size: 12px; color: #6c757d;">General Inquiries</div>
                </div>
            </div>
        </div>

        <div style="background: #e8f4fd; border: 1px solid #bee5eb; border-radius: 6px; padding: 15px; margin: 20px 0;">
            <strong>💡 Pro Tip:</strong> Bookmark the tracking URL above to easily check your report status anytime. You can also use your ticket number <strong>{{ $ticket->ticket_number }}</strong> and email address to track progress.
        </div>

        <div style="text-align: center; margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 6px;">
            <h4 style="margin: 0 0 10px 0; color: #2c3e50;">🛡️ Security Reminder</h4>
            <p style="margin: 0; color: #495057; font-size: 14px;">
                While we investigate this incident, please take appropriate security measures to protect your systems. 
                If you discover any additional evidence or the situation escalates, please contact us immediately.
            </p>
        </div>

        <div class="footer">
            <strong>Purwakarta CSIRT Team</strong><br>
            Computer Security Incident Response Team<br>
            Kabupaten Purwakarta<br><br>
            
            📧 csirt@purwakartakab.go.id<br>
            📞 Emergency: +62-XXX-XXXX-XXXX<br>
            🌐 <a href="{{ url('/') }}">purwakartakab.go.id</a>
            
            <p style="margin-top: 15px; font-size: 12px; opacity: 0.8;">
                This is an automated confirmation email. Your report is important to us and helps keep our digital infrastructure secure.<br>
                Please do not reply to this email. Use your ticket number for all communications.
            </p>
        </div>
    </div>
</body>
</html>
