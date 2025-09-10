<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSIRT Purwakarta - Ticket Response</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .email-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            color: #007bff;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .ticket-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .ticket-number {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .response-content {
            background-color: #fff;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 20px;
            margin: 20px 0;
        }
        .response-meta {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-open { background-color: #d4edda; color: #155724; }
        .status-in_progress { background-color: #fff3cd; color: #856404; }
        .status-waiting_for_info { background-color: #f8d7da; color: #721c24; }
        .status-resolved { background-color: #d1ecf1; color: #0c5460; }
        .status-closed { background-color: #e2e3e5; color: #383d41; }
        .high-priority { color: #dc3545; font-weight: bold; }
        .medium-priority { color: #fd7e14; font-weight: bold; }
        .low-priority { color: #28a745; font-weight: bold; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">🛡️ CSIRT Purwakarta</div>
            <h2>Update on Your Incident Report</h2>
        </div>

        <p>Dear {{ $ticket->reporter_name }},</p>

        <p>We have an update regarding your incident report. Our team has reviewed your case and provided a response.</p>

        <div class="ticket-info">
            <div class="ticket-number">Ticket #{{ $ticket->ticket_number }}</div>
            <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
            <p><strong>Status:</strong> 
                <span class="status-badge status-{{ $ticket->status }}">
                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </p>
            <p><strong>Priority:</strong> 
                <span class="{{ $ticket->priority }}-priority">
                    {{ ucfirst($ticket->priority) }}
                </span>
            </p>
            <p><strong>Reported on:</strong> {{ $ticket->created_at->format('M d, Y \a\t g:i A') }}</p>
        </div>

        <h3>Response from CSIRT Team:</h3>
        <div class="response-content">
            <div class="response-meta">
                <strong>Response Type:</strong> {{ ucfirst(str_replace('_', ' ', $response->type)) }} |
                <strong>Date:</strong> {{ $response->created_at->format('M d, Y \a\t g:i A') }} |
                <strong>Responded by:</strong> {{ $response->user->name }}
            </div>
            <div style="line-height: 1.6;">
                {!! nl2br(e($response->message)) !!}
            </div>
        </div>

        @if($response->is_visible_to_reporter)
            <p>You can view the full ticket details and our response by clicking the button below:</p>
            <div style="text-align: center;">
                <a href="{{ $ticketUrl }}" class="btn">View Ticket Details</a>
            </div>
        @endif

        <div style="background-color: #e7f3ff; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #0066cc;">Need Additional Help?</h4>
            <p style="margin-bottom: 0;">If you have any questions or need to provide additional information, please reply to this email or visit our tracking page using your ticket number.</p>
        </div>

        <div class="footer">
            <p><strong>CSIRT Purwakarta</strong><br>
            Computer Security Incident Response Team<br>
            Pemerintah Kabupaten Purwakarta<br>
            Email: csirt@purwakartakab.go.id</p>
            
            <p style="margin-top: 15px;">
                <em>This is an automated message. Please do not reply directly to this email address.</em>
            </p>
        </div>
    </div>
</body>
</html>
