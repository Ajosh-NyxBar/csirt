<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Insiden Keamanan Siber Baru</title>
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
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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
            background: #ffc107;
            color: #333;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 10px;
        }
        .report-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #dc3545;
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            font-weight: bold;
            color: #666;
            min-width: 150px;
        }
        .info-value {
            flex: 1;
            text-align: right;
        }
        .severity-high, .severity-critical {
            background: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .severity-medium {
            background: #ffc107;
            color: #333;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .severity-low {
            background: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .urgency-immediate {
            background: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .urgency-urgent {
            background: #fd7e14;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .urgency-normal {
            background: #17a2b8;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .urgency-low {
            background: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .description {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin: 20px 0;
        }
        .action-button {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }
        .action-button:hover {
            background: #c82333;
            color: white;
        }
        .footer {
            background: #6c757d;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            margin-top: 30px;
            font-size: 14px;
        }
        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #dc3545;
        }
        .assistance-list {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .assistance-list ul {
            margin: 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">🚨</div>
            <div class="alert-badge">INSIDEN BARU</div>
            <h1>Laporan Insiden Keamanan Siber</h1>
            <p style="margin: 0; opacity: 0.9;">Ada laporan insiden keamanan siber baru yang memerlukan perhatian</p>
        </div>

        <div class="report-info">
            <h3 style="margin-top: 0; color: #dc3545;">🔥 Detail Insiden</h3>
            
            <div class="info-row">
                <span class="info-label">Nomor Laporan:</span>
                <span class="info-value"><strong>{{ $report->report_number }}</strong></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Judul Insiden:</span>
                <span class="info-value"><strong>{{ $report->incident_title }}</strong></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Jenis Insiden:</span>
                <span class="info-value">{{ $report->incident_type_display }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Tingkat Keparahan:</span>
                <span class="info-value">
                    <span class="severity-{{ $report->severity_level }}">
                        {{ $report->severity_level_display }}
                    </span>
                </span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Tingkat Urgensi:</span>
                <span class="info-value">
                    <span class="urgency-{{ $report->urgency_level }}">
                        {{ $report->urgency_level_display }}
                    </span>
                </span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Sistem Terdampak:</span>
                <span class="info-value">{{ $report->affected_system }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Tanggal Kejadian:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($report->incident_date)->format('d F Y, H:i') }} WIB</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Tanggal Ditemukan:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($report->discovery_date)->format('d F Y, H:i') }} WIB</span>
            </div>
        </div>

        <div class="report-info" style="border-left-color: #17a2b8;">
            <h4 style="margin-top: 0; color: #17a2b8;">👤 Informasi Pelapor</h4>
            
            <div class="info-row">
                <span class="info-label">Nama:</span>
                <span class="info-value">{{ $report->reporter_name }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Jabatan:</span>
                <span class="info-value">{{ $report->reporter_position }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Organisasi:</span>
                <span class="info-value">{{ $report->organization }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Telepon:</span>
                <span class="info-value">{{ $report->phone_number }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $report->email }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Kontak Disukai:</span>
                <span class="info-value">{{ ucfirst($report->preferred_contact) }}</span>
            </div>
        </div>

        <div class="description">
            <h4 style="margin-top: 0; color: #333;">📝 Deskripsi Insiden:</h4>
            <p style="margin-bottom: 0; white-space: pre-line;">{{ $report->incident_description }}</p>
        </div>

        @if($report->initial_actions)
        <div class="description" style="background: #e7f3ff;">
            <h4 style="margin-top: 0; color: #0066cc;">⚡ Tindakan Awal:</h4>
            <p style="margin-bottom: 0; white-space: pre-line;">{{ $report->initial_actions }}</p>
        </div>
        @endif

        <div class="assistance-list">
            <h4 style="margin-top: 0; color: #333;">🛠️ Bantuan yang Dibutuhkan:</h4>
            <ul>
                @foreach($report->assistance_needed as $assistance)
                    <li>{{ ucfirst(str_replace('_', ' ', $assistance)) }}</li>
                @endforeach
            </ul>
        </div>

        <div style="background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #856404;">📊 Dampak dan Status:</h4>
            <p><strong>Dampak:</strong> {{ ucfirst(str_replace('_', ' ', $report->impact_assessment)) }}</p>
            <p><strong>Status Sistem:</strong> {{ ucfirst(str_replace('_', ' ', $report->current_status)) }}</p>
            @if($report->ip_address)
            <p><strong>IP Address:</strong> {{ $report->ip_address }}</p>
            @endif
            @if($report->operating_system)
            <p style="margin-bottom: 0;"><strong>Sistem Operasi:</strong> {{ $report->operating_system }}</p>
            @endif
        </div>

        @if($report->evidence_files && count($report->evidence_files) > 0)
        <div style="background: #d4edda; padding: 15px; border-radius: 8px; border-left: 4px solid #28a745; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #155724;">📎 Bukti Pendukung:</h4>
            <p>Laporan ini memiliki {{ count($report->evidence_files) }} file bukti. Silakan cek detail di dashboard untuk melihat file-file tersebut.</p>
            @if($report->evidence_description)
            <p style="margin-bottom: 0;"><strong>Keterangan:</strong> {{ $report->evidence_description }}</p>
            @endif
        </div>
        @endif

        @if($report->additional_notes)
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #333;">💬 Catatan Tambahan:</h4>
            <p style="margin-bottom: 0; white-space: pre-line;">{{ $report->additional_notes }}</p>
        </div>
        @endif

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $reportUrl }}" class="action-button">
                🔍 Lihat Detail Lengkap
            </a>
        </div>

        <div style="background: #dc3545; color: white; padding: 15px; border-radius: 8px; border-left: 4px solid #721c24;">
            <h4 style="margin-top: 0; color: white;">⚠️ Tindakan Segera Diperlukan:</h4>
            <ul style="margin-bottom: 0; padding-left: 20px;">
                <li>Segera melakukan analisis awal terhadap insiden ini</li>
                <li>Menghubungi pelapor untuk koordinasi lebih lanjut</li>
                <li>Mengecek sistem yang terdampak untuk mencegah penyebaran</li>
                <li>Melakukan langkah-langkah mitigasi sesuai prosedur CSIRT</li>
                <li>Memperbarui status laporan secara berkala</li>
            </ul>
        </div>

        <div class="footer">
            <strong>CSIRT Purwakarta</strong><br>
            Computer Security Incident Response Team<br>
            <small>Email ini dikirim secara otomatis oleh sistem</small>
        </div>
    </div>
</body>
</html>