<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Dinas Baru</title>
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
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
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
            background: #dc3545;
            color: white;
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
            border-left: 4px solid #ffc107;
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
            min-width: 120px;
        }
        .info-value {
            flex: 1;
            text-align: right;
        }
        .priority-high {
            background: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .priority-medium {
            background: #ffc107;
            color: #333;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .priority-low {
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
            background: #ffc107;
            color: #333;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }
        .action-button:hover {
            background: #e0a800;
            color: #333;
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
            color: #ffc107;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">📋</div>
            <div class="alert-badge">LAPORAN BARU</div>
            <h1>Laporan Dinas Baru</h1>
            <p style="margin: 0; opacity: 0.9;">Ada laporan dinas baru yang perlu ditangani</p>
        </div>

        <div class="report-info">
            <h3 style="margin-top: 0; color: #ffc107;">📄 Detail Laporan</h3>
            
            <div class="info-row">
                <span class="info-label">Nomor Laporan:</span>
                <span class="info-value"><strong><?php echo e($report->report_number); ?></strong></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Judul:</span>
                <span class="info-value"><strong><?php echo e($report->title); ?></strong></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Dinas:</span>
                <span class="info-value"><?php echo e($report->dinas_name); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Bidang:</span>
                <span class="info-value"><?php echo e($report->field_type_display); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Prioritas:</span>
                <span class="info-value">
                    <span class="priority-<?php echo e($report->priority); ?>">
                        <?php echo e(ucfirst($report->priority)); ?>

                    </span>
                </span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Status:</span>
                <span class="info-value"><?php echo e(ucfirst(str_replace('_', ' ', $report->status))); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Tanggal Laporan:</span>
                <span class="info-value"><?php echo e($report->created_at->format('d F Y, H:i')); ?> WIB</span>
            </div>
            
            <?php if($report->contact_person): ?>
            <div class="info-row">
                <span class="info-label">Kontak Person:</span>
                <span class="info-value"><?php echo e($report->contact_person); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if($report->contact_phone): ?>
            <div class="info-row">
                <span class="info-label">No. Telepon:</span>
                <span class="info-value"><?php echo e($report->contact_phone); ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="description">
            <h4 style="margin-top: 0; color: #333;">📝 Deskripsi Masalah:</h4>
            <p style="margin-bottom: 0; white-space: pre-line;"><?php echo e($report->description); ?></p>
        </div>

        <?php if($report->attachments && count($report->attachments) > 0): ?>
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #333;">📎 Lampiran:</h4>
            <p>Laporan ini memiliki <?php echo e(count($report->attachments)); ?> file lampiran. Silakan cek detail di dashboard untuk melihat file-file tersebut.</p>
        </div>
        <?php endif; ?>

        <div style="text-align: center; margin: 30px 0;">
            <a href="<?php echo e($reportUrl); ?>" class="action-button">
                👁️ Lihat Detail Laporan
            </a>
        </div>

        <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; border-left: 4px solid #2196f3;">
            <h4 style="margin-top: 0; color: #1976d2;">ℹ️ Informasi Penting:</h4>
            <ul style="margin-bottom: 0; padding-left: 20px;">
                <li>Laporan ini telah secara otomatis diteruskan kepada Anda berdasarkan bidang kerja</li>
                <li>Mohon segera menindaklanjuti dan memperbarui status laporan</li>
                <li>Jika diperlukan koordinasi lebih lanjut, hubungi tim CSIRT</li>
                <li>Update progress secara berkala agar pelapor mendapat informasi terkini</li>
            </ul>
        </div>

        <div class="footer">
            <strong>CSIRT Purwakarta</strong><br>
            Computer Security Incident Response Team<br>
            <small>Email ini dikirim secara otomatis oleh sistem</small>
        </div>
    </div>
</body>
</html><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/emails/dinas-report-notification.blade.php ENDPATH**/ ?>