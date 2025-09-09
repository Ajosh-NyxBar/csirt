<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - Purwakarta-CSIRT</title>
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
        .highlight-box {
            background: #e8f4fd;
            border-left: 4px solid #4a90e2;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
        }
        .response-time {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        .contact-info {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 20px;
            margin: 20px 0;
        }
        .contact-item {
            margin-bottom: 10px;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .urgent-note {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🛡️ Terima Kasih!</h1>
            <p>Purwakarta-CSIRT</p>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $name }}</strong>,</p>
            
            <p>Terima kasih telah menghubungi <strong>Purwakarta-CSIRT</strong> (Computer Security Incident Response Team Pemerintah Kabupaten Purwakarta).</p>
            
            <div class="highlight-box">
                <h4 style="margin-top: 0; color: #4a90e2;">📋 Ringkasan Pesan Anda:</h4>
                <p><strong>Kategori:</strong> {{ $subject }}</p>
                @if($organization)
                <p><strong>Organisasi:</strong> {{ $organization }}</p>
                @endif
                @if(isset($attachments) && count($attachments) > 0)
                <p><strong>Lampiran:</strong> {{ count($attachments) }} file telah dikirim</p>
                @endif
                <p><strong>Dikirim pada:</strong> {{ $sent_at }}</p>
            </div>
            
            @if($subject == 'Pelaporan Insiden')
            <div class="urgent-note">
                <h4 style="margin-top: 0;">🚨 Pelaporan Insiden Diterima</h4>
                <p>Pesan Anda dikategorikan sebagai <strong>pelaporan insiden</strong>. Tim respons kami akan segera menangani laporan ini dengan prioritas tinggi.</p>
            </div>
            @endif
            
            <div class="response-time">
                <h4 style="margin-top: 0; color: #155724;">⏱️ Waktu Respons</h4>
                <p style="margin-bottom: 0;">
                    @if($subject == 'Pelaporan Insiden')
                        Tim kami akan merespons dalam <strong>2-4 jam kerja</strong> untuk pelaporan insiden.
                    @else
                        Tim kami akan merespons dalam <strong>1-2 hari kerja</strong>.
                    @endif
                </p>
            </div>
            
            <div class="contact-info">
                <h4 style="margin-top: 0; color: #4a90e2;">📞 Kontak Darurat</h4>
                <p>Jika Anda memerlukan bantuan segera untuk insiden keamanan siber:</p>
                
                <div class="contact-item">
                    <strong>📧 Email:</strong> <a href="mailto:csirt@purwakartakab.go.id">csirt@purwakartakab.go.id</a>
                </div>
                
                <div class="contact-item">
                    <strong>🕒 Jam Operasional:</strong> 24/7 untuk insiden kritis
                </div>
                
                <div class="contact-item">
                    <strong>📍 Alamat:</strong><br>
                    Jl. Laks. Laut RE. Martadinata No.47<br>
                    Nagri Tengah, Kec. Purwakarta<br>
                    Kabupaten Purwakarta, Jawa Barat - 41114
                </div>
            </div>
            
            <p>Sementara itu, Anda dapat mengunjungi website kami untuk informasi lebih lanjut tentang layanan dan panduan keamanan siber.</p>
            
            <p>Salam,<br>
            <strong>Tim Purwakarta-CSIRT</strong></p>
        </div>
        
        <div class="footer">
            <p><strong>Purwakarta-CSIRT</strong> | Computer Security Incident Response Team</p>
            <p>Pemerintah Kabupaten Purwakarta</p>
            <p>Website: <a href="http://csirt.purwakartakab.go.id">csirt.purwakartakab.go.id</a></p>
            <p>Email ini dikirim otomatis. Jangan balas email ini.</p>
        </div>
    </div>
</body>
</html>
