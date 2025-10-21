<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Dinas</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #007bff;
            font-size: 18px;
            margin: 0;
            font-weight: bold;
        }
        
        .header h2 {
            color: #6c757d;
            font-size: 14px;
            margin: 5px 0;
            font-weight: normal;
        }
        
        .header .period {
            font-size: 11px;
            color: #495057;
            margin-top: 10px;
        }
        
        .summary-section {
            margin-bottom: 25px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .summary-title {
            font-size: 12px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        
        .summary-stats {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        
        .stat-item {
            flex: 1;
            text-align: center;
            margin: 5px;
            padding: 8px;
            background-color: white;
            border-radius: 3px;
            border: 1px solid #dee2e6;
        }
        
        .stat-label {
            font-size: 9px;
            color: #6c757d;
            margin-bottom: 3px;
        }
        
        .stat-value {
            font-size: 14px;
            font-weight: bold;
            color: #007bff;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 7px;
            table-layout: fixed;
        }
        
        th, td {
            border: 1px solid #dee2e6;
            padding: 3px 2px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 7px;
        }
        
        .identification-header {
            background-color: #28a745 !important;
        }
        
        .containment-header {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
        
        .eradication-header {
            background-color: #fd7e14 !important;
        }
        
        .recovery-header {
            background-color: #6f42c1 !important;
        }
        
        .table-header {
            font-size: 12px;
            font-weight: bold;
            color: #007bff;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        
        .priority-low {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .priority-medium {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .priority-high {
            background-color: #f8d7da;
            color: #721c24;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .priority-critical {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .status-open {
            background-color: #cce5ff;
            color: #004085;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .status-in_progress {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .status-resolved {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .status-closed {
            background-color: #e2e3e5;
            color: #383d41;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .field-jaringan {
            background-color: #e3f2fd;
            color: #0d47a1;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .field-cyber {
            background-color: #fce4ec;
            color: #880e4f;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .field-aplikasi {
            background-color: #f3e5f5;
            color: #4a148c;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 7px;
            font-weight: bold;
        }
        
        .description-cell {
            max-width: 150px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAP LAPORAN DINAS</h1>
        <h2>Computer Security Incident Response Team (CSIRT)</h2>
        <h2>Diskominfo Kabupaten Purwakarta</h2>
        <?php if(isset($summary['period']['start']) && isset($summary['period']['end']) && $summary['period']['start'] && $summary['period']['end']): ?>
            <div class="period">
                Periode: <?php echo e(\Carbon\Carbon::parse($summary['period']['start'])->format('d/m/Y')); ?> - 
                <?php echo e(\Carbon\Carbon::parse($summary['period']['end'])->format('d/m/Y')); ?>

            </div>
        <?php endif; ?>
        <div class="period">
            Dicetak pada: <?php echo e(now()->format('d/m/Y H:i:s')); ?>

        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="summary-section">
        <div class="summary-title">RINGKASAN STATISTIK</div>
        <div class="summary-stats">
            <div class="stat-item">
                <div class="stat-label">Total Laporan</div>
                <div class="stat-value"><?php echo e($summary['total_reports']); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Jaringan</div>
                <div class="stat-value"><?php echo e($summary['by_field_type']['jaringan'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Keamanan Siber</div>
                <div class="stat-value"><?php echo e($summary['by_field_type']['cyber'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Aplikasi</div>
                <div class="stat-value"><?php echo e($summary['by_field_type']['aplikasi'] ?? 0); ?></div>
            </div>
        </div>
        
        <div class="summary-stats" style="margin-top: 10px;">
            <div class="stat-item">
                <div class="stat-label">Rendah</div>
                <div class="stat-value"><?php echo e($summary['by_priority']['low'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Sedang</div>
                <div class="stat-value"><?php echo e($summary['by_priority']['medium'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Tinggi</div>
                <div class="stat-value"><?php echo e($summary['by_priority']['high'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Kritis</div>
                <div class="stat-value"><?php echo e($summary['by_priority']['critical'] ?? 0); ?></div>
            </div>
        </div>
        
        <div class="summary-stats" style="margin-top: 10px;">
            <div class="stat-item">
                <div class="stat-label">Terbuka</div>
                <div class="stat-value"><?php echo e($summary['by_status']['open'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Proses</div>
                <div class="stat-value"><?php echo e($summary['by_status']['in_progress'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Selesai</div>
                <div class="stat-value"><?php echo e($summary['by_status']['resolved'] ?? 0); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Ditutup</div>
                <div class="stat-value"><?php echo e($summary['by_status']['closed'] ?? 0); ?></div>
            </div>
        </div>
    </div>

    <!-- Main Data Table -->
    <div class="table-header">DAFTAR LAPORAN DINAS</div>
    
    <?php if($reports->count() > 0): ?>
        <table>
            <thead>
                <tr>
                    <!-- Identification Section -->
                    <th colspan="5" class="identification-header">Identification</th>
                    <!-- Containment Section -->
                    <th colspan="3" class="containment-header">Containment</th>
                    <!-- Eradication Section -->
                    <th colspan="3" class="eradication-header">Eradication</th>
                    <!-- Recovery Section -->
                    <th colspan="6" class="recovery-header">Recovery</th>
                </tr>
                <tr>
                    <!-- Identification Columns -->
                    <th style="width: 3%;">No</th>
                    <th style="width: 6%;">Tanggal Pelaporan</th>
                    <th style="width: 7%;">Penerima Laporan</th>
                    <th style="width: 7%;">Nama Pelapor</th>
                    <th style="width: 6%;">Tanggal Insiden</th>
                    
                    <!-- Containment Columns -->
                    <th style="width: 12%;">Deskripsi</th>
                    <th style="width: 8%;">Analisis Penyebab</th>
                    <th style="width: 7%;">Dampak Insiden</th>
                    
                    <!-- Eradication Columns -->
                    <th style="width: 7%;">Kategori Insiden</th>
                    <th style="width: 8%;">Tindakan Koreksi</th>
                    <th style="width: 6%;">Tanggal Pengendalian</th>
                    
                    <!-- Recovery Columns -->
                    <th style="width: 7%;">Root Cause</th>
                    <th style="width: 8%;">Tindakan Korektif</th>
                    <th style="width: 6%;">Tanggal Selesai Korektif</th>
                    <th style="width: 7%;">Nama PIC Perbaikan</th>
                    <th style="width: 5%;">Status</th>
                    <th style="width: 8%;">Lesson Learned</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <!-- Identification Section -->
                        <td class="text-center"><?php echo e($index + 1); ?></td>
                        <td class="text-center"><?php echo e($report->created_at->format('d/m/Y')); ?></td>
                        <td><?php echo e($report->receiver_name ?? 'Admin CSIRT'); ?></td>
                        <td><?php echo e($report->contact_person); ?></td>
                        <td class="text-center"><?php echo e($report->incident_date ? $report->incident_date->format('d/m/Y') : $report->created_at->format('d/m/Y')); ?></td>
                        
                        <!-- Containment Section -->
                        <td class="description-cell"><?php echo e(Str::limit($report->description, 100)); ?></td>
                        <td><?php echo e($report->cause_analysis ?: '-'); ?></td>
                        <td><?php echo e($report->impact_analysis ?: ($report->priority ? 'Dampak ' . ucfirst($report->priority) : '-')); ?></td>
                        
                        <!-- Eradication Section -->
                        <td><?php echo e($report->incident_category ?: ($report->field_type ? ucfirst($report->field_type) : '-')); ?></td>
                        <td><?php echo e($report->corrective_action ?: '-'); ?></td>
                        <td class="text-center"><?php echo e($report->control_date ? $report->control_date->format('d/m/Y') : '-'); ?></td>
                        
                        <!-- Recovery Section -->
                        <td><?php echo e($report->root_cause ?: '-'); ?></td>
                        <td><?php echo e($report->corrective_measures ?: '-'); ?></td>
                        <td class="text-center"><?php echo e($report->corrective_completion_date ? $report->corrective_completion_date->format('d/m/Y') : '-'); ?></td>
                        <td><?php echo e($report->pic_name ?: $report->dinas_name); ?></td>
                        <td class="text-center">
                            <?php switch($report->status):
                                case ('open'): ?>
                                    Baru
                                    <?php break; ?>
                                <?php case ('in_progress'): ?>
                                    Proses
                                    <?php break; ?>
                                <?php case ('investigating'): ?>
                                    Analisis
                                    <?php break; ?>
                                <?php case ('coordinating'): ?>
                                    Koordinasi
                                    <?php break; ?>
                                <?php case ('implementing'): ?>
                                    Implementasi
                                    <?php break; ?>
                                <?php case ('testing'): ?>
                                    Pengujian
                                    <?php break; ?>
                                <?php case ('resolved'): ?>
                                    Selesai
                                    <?php break; ?>
                                <?php case ('closed'): ?>
                                    Ditutup
                                    <?php break; ?>
                                <?php default: ?>
                                    <?php echo e(ucfirst($report->status)); ?>

                            <?php endswitch; ?>
                        </td>
                        <td><?php echo e($report->lesson_learned ?: '-'); ?></td>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #6c757d;">
            <strong>Tidak ada data laporan yang ditemukan untuk periode yang dipilih.</strong>
        </div>
    <?php endif; ?>

    <div class="footer">
        <strong>Dokumen ini digenerate otomatis oleh Sistem CSIRT Purwakarta</strong><br>
        Untuk informasi lebih lanjut, hubungi: csirt@purwakartakab.go.id | Telp: (0264) 123456<br>
        <?php echo e(config('app.name')); ?> - <?php echo e(now()->year); ?>

    </div>
</body>
</html><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/dinas-reports/pdf-recap.blade.php ENDPATH**/ ?>