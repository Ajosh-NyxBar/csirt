

<?php $__env->startSection('container'); ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Laporan Dinas</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <?php if(auth()->user()->is_superadmin): ?>
        <div class="btn-group me-2">
            <button type="button" class="btn btn-outline-success" data-bs-toggle="collapse" data-bs-target="#exportFilters">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </button>
        </div>
        <?php endif; ?>
        <a href="<?php echo e(route('dinas-reports.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Buat Laporan Baru
        </a>
    </div>
</div>

<?php if(session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session()->has('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Export Filters Panel -->
<?php if(auth()->user()->is_superadmin): ?>
<div class="collapse mb-4" id="exportFilters">
    <div class="card border-success">
        <div class="card-header bg-success text-white">
            <h6 class="mb-0"><i class="bi bi-file-earmark-pdf me-2"></i>Export Rekap PDF Laporan Dinas</h6>
        </div>
        <div class="card-body">
            <form id="exportForm" action="<?php echo e(route('dinas-reports.export-pdf')); ?>" method="GET" target="_blank">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date">
                    </div>
                    <div class="col-md-2">
                        <label for="field_type" class="form-label">Bidang</label>
                        <select class="form-select" id="field_type" name="field_type">
                            <option value="">Semua</option>
                            <option value="jaringan">Jaringan</option>
                            <option value="cyber">Keamanan Siber</option>
                            <option value="aplikasi">Aplikasi</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="priority" class="form-label">Prioritas</label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="">Semua</option>
                            <option value="low">Rendah</option>
                            <option value="medium">Sedang</option>
                            <option value="high">Tinggi</option>
                            <option value="critical">Kritis</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua</option>
                            <option value="open">Baru</option>
                            <option value="in_progress">Proses</option>
                            <option value="resolved">Selesai</option>
                            <option value="closed">Ditutup</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="clearFilters()">
                                <i class="bi bi-arrow-clockwise me-2"></i>Reset Filter
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-file-earmark-pdf me-2"></i>Download Rekap PDF
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Filter Cards -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center p-3 border-end">
                            <div class="text-primary mb-2">
                                <i class="bi bi-file-earmark-text fs-2"></i>
                            </div>
                            <h5 class="mb-1"><?php echo e($reports->total()); ?></h5>
                            <small class="text-muted">Total Laporan</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border-end">
                            <div class="text-warning mb-2">
                                <i class="bi bi-clock-history fs-2"></i>
                            </div>
                            <h5 class="mb-1"><?php echo e($reports->where('status', 'open')->count()); ?></h5>
                            <small class="text-muted">Belum Ditangani</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border-end">
                            <div class="text-info mb-2">
                                <i class="bi bi-arrow-clockwise fs-2"></i>
                            </div>
                            <h5 class="mb-1"><?php echo e($reports->where('status', 'in_progress')->count()); ?></h5>
                            <small class="text-muted">Sedang Diproses</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3">
                            <div class="text-success mb-2">
                                <i class="bi bi-check-circle fs-2"></i>
                            </div>
                            <h5 class="mb-1"><?php echo e($reports->where('status', 'resolved')->count()); ?></h5>
                            <small class="text-muted">Selesai</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="mb-0">Daftar Laporan Dinas</h6>
    </div>
    <div class="card-body p-0">
        <?php if($reports->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">No. Laporan</th>
                            <th class="border-0">Judul</th>
                            <th class="border-0">Bidang</th>
                            <th class="border-0">Prioritas</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Tanggal</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <strong class="text-primary"><?php echo e($report->report_number); ?></strong>
                            </td>
                            <td>
                                <div class="fw-semibold"><?php echo e(Str::limit($report->title, 50)); ?></div>
                                <small class="text-muted"><?php echo e($report->dinas_name); ?></small>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?php echo e($report->field_type_display); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo e($report->priority_color); ?>">
                                    <?php echo e(ucfirst($report->priority)); ?>

                                </span>
                            </td>
                            <td>
                                <?php switch($report->status):
                                    case ('open'): ?>
                                        <span class="badge bg-warning">Baru</span>
                                        <?php break; ?>
                                    <?php case ('in_progress'): ?>
                                        <span class="badge bg-info">Proses</span>
                                        <?php break; ?>
                                    <?php case ('investigating'): ?>
                                        <span class="badge bg-primary">Analisis</span>
                                        <?php break; ?>
                                    <?php case ('coordinating'): ?>
                                        <span class="badge bg-info">Koordinasi</span>
                                        <?php break; ?>
                                    <?php case ('implementing'): ?>
                                        <span class="badge bg-warning">Implementasi</span>
                                        <?php break; ?>
                                    <?php case ('testing'): ?>
                                        <span class="badge bg-secondary">Pengujian</span>
                                        <?php break; ?>
                                    <?php case ('resolved'): ?>
                                        <span class="badge bg-success">Selesai</span>
                                        <?php break; ?>
                                    <?php case ('closed'): ?>
                                        <span class="badge bg-secondary">Ditutup</span>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <span class="badge bg-light text-dark"><?php echo e(ucfirst($report->status)); ?></span>
                                <?php endswitch; ?>
                            </td>
                            <td>
                                <small><?php echo e($report->created_at->format('d/m/Y H:i')); ?></small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?php echo e(route('dinas-reports.show', $report)); ?>" 
                                       class="btn btn-outline-primary btn-sm" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $report)): ?>
                                    <a href="<?php echo e(route('dinas-reports.edit', $report)); ?>" 
                                       class="btn btn-outline-warning btn-sm" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php if(auth()->user()->is_superadmin): ?>
                                    <form action="<?php echo e(route('dinas-reports.destroy', $report)); ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan <?php echo e($report->report_number); ?>? Tindakan ini tidak dapat dibatalkan!')">
                                        <?php echo method_field('delete'); ?>
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                </div>
                <h5 class="text-muted">Belum ada laporan</h5>
                <p class="text-muted mb-3">Mulai dengan membuat laporan baru</p>
                <a href="<?php echo e(route('dinas-reports.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Buat Laporan Pertama
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if($reports->hasPages()): ?>
    <div class="card-footer bg-white border-0 py-3">
        <div class="d-flex justify-content-center">
            <?php echo e($reports->links()); ?>

        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default date range for export (last 30 days)
    const today = new Date();
    const lastMonth = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));
    
    document.getElementById('end_date').value = today.toISOString().split('T')[0];
    document.getElementById('start_date').value = lastMonth.toISOString().split('T')[0];
});

// Clear all filters function
function clearFilters() {
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    document.getElementById('field_type').value = '';
    document.getElementById('priority').value = '';
    document.getElementById('status').value = '';
}

// Validate export form
document.getElementById('exportForm').addEventListener('submit', function(e) {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
        e.preventDefault();
        alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir!');
        return false;
    }
    
    // Show loading message
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Generating PDF...';
    submitBtn.disabled = true;
    
    // Re-enable button after 3 seconds
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});
</script>

<style nonce="<?php echo e(csp_nonce()); ?>">
    /* Hover effect for delete button */
    .btn-outline-danger:hover {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        color: white !important;
    }
    
    .btn-outline-danger:hover i {
        color: white !important;
    }
    
    .btn-outline-danger {
        transition: all 0.2s ease-in-out;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/dinas-reports/index.blade.php ENDPATH**/ ?>