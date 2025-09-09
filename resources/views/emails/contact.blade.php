<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak - Purwakarta-CSIRT</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .email-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #4a90e2, #357abd);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        .content {
            padding: 30px 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            min-width: 120px;
            color: #4a90e2;
        }
        .info-value {
            flex: 1;
        }
        .message-box {
            background: #f8f9fa;
            border-left: 4px solid #4a90e2;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .priority-high {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            display: inline-block;
        }
        .priority-normal {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🛡️ Pesan Kontak Baru</h1>
            <p>Purwakarta-CSIRT Contact Form</p>
        </div>
        
        <div class="content">
            <div class="info-row">
                <div class="info-label">Waktu Diterima:</div>
                <div class="info-value">{{ $sent_at }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Nama Pengirim:</div>
                <div class="info-value"><strong>{{ $name }}</strong></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value"><a href="mailto:{{ $email }}">{{ $email }}</a></div>
            </div>
            
            @if($organization)
            <div class="info-row">
                <div class="info-label">Organisasi:</div>
                <div class="info-value">{{ $organization }}</div>
            </div>
            @endif
            
            <div class="info-row">
                <div class="info-label">Kategori:</div>
                <div class="info-value">
                    @if($subject == 'Pelaporan Insiden')
                        <span class="priority-high">🚨 {{ $subject }}</span>
                    @else
                        <span class="priority-normal">{{ $subject }}</span>
                    @endif
                </div>
            </div>
            
            <div class="message-box">
                <h4 style="margin-top: 0; color: #4a90e2;">💬 Pesan:</h4>
                <p style="white-space: pre-line; margin-bottom: 0;">{{ $message }}</p>
            </div>
            
            @if(isset($attachments) && count($attachments) > 0)
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; padding: 20px; margin: 20px 0;">
                <h4 style="margin-top: 0; color: #856404;">📎 Lampiran File ({{ count($attachments) }} file):</h4>
                @foreach($attachments as $attachment)
                <div style="background: white; border-radius: 5px; padding: 15px; margin-bottom: 10px; border-left: 4px solid #4a90e2;">
                    <div style="display: flex; align-items: center; margin-bottom: 8px;">
                        @if(in_array($attachment['mime_type'], ['image/jpeg', 'image/jpg', 'image/png', 'image/gif']))
                            <span style="background: #28a745; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; margin-right: 10px;">🖼️ Gambar</span>
                        @elseif($attachment['mime_type'] == 'application/pdf')
                            <span style="background: #dc3545; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; margin-right: 10px;">📄 PDF</span>
                        @elseif(in_array($attachment['mime_type'], ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']))
                            <span style="background: #007bff; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; margin-right: 10px;">📝 DOC</span>
                        @elseif(str_contains($attachment['mime_type'], 'zip'))
                            <span style="background: #6f42c1; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; margin-right: 10px;">🗜️ ZIP</span>
                        @else
                            <span style="background: #6c757d; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; margin-right: 10px;">📁 File</span>
                        @endif
                        <strong>{{ $attachment['original_name'] }}</strong>
                    </div>
                    <div style="font-size: 12px; color: #666;">
                        <span>Ukuran: {{ number_format($attachment['size'] / 1024, 2) }} KB</span>
                        <span style="margin-left: 15px;">Tipe: {{ $attachment['mime_type'] }}</span>
                    </div>
                </div>
                @endforeach
                <p style="margin-bottom: 0; font-size: 12px; color: #856404;">
                    <strong>Catatan:</strong> Semua file lampiran telah disertakan dalam email ini. 
                    Harap periksa dan analisis dengan hati-hati untuk keamanan sistem.
                </p>
            </div>
            @endif
            
            <!-- Technical Info -->
            <details style="margin-top: 20px; color: #666; font-size: 12px;">
                <summary style="cursor: pointer; font-weight: bold;">Informasi Teknis</summary>
                <div style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                    <p><strong>IP Address:</strong> {{ $ip_address }}</p>
                    <p><strong>User Agent:</strong> {{ $user_agent }}</p>
                </div>
            </details>
        </div>
        
        <div class="footer">
            <p><strong>Purwakarta-CSIRT</strong> | Computer Security Incident Response Team</p>
            <p>Pemerintah Kabupaten Purwakarta</p>
            <p>Email ini dikirim otomatis dari sistem contact form website.</p>
        </div>
    </div>
</body>
</html>
