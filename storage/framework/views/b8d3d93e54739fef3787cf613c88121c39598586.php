

<?php $__env->startSection('container'); ?>
<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div class="d-flex align-items-center">
        <div class="bg-info bg-gradient rounded-circle p-2 me-3">
            <i class="bi bi-eye text-white"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 text-info fw-bold">Detail Laporan Dinas</h1>
            <p class="text-muted mb-0"><?php echo e($dinasReport->report_number); ?></p>
        </div>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('dinas-reports.index')); ?>" class="text-decoration-none">Laporan Dinas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
    </nav>
</div>

<!-- Success Alert -->
<?php if(session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Report Details -->
    <div class="col-lg-8">
        <!-- Report Information Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-file-earmark-text text-primary me-2"></i>Informasi Laporan
                    </h6>
                    <div class="d-flex gap-2">
                        <?php switch($dinasReport->status):
                            case ('open'): ?>
                                <span class="badge bg-warning">Baru</span>
                                <?php break; ?>
                            <?php case ('in_progress'): ?>
                                <span class="badge bg-info">Sedang Diproses</span>
                                <?php break; ?>
                            <?php case ('investigating'): ?>
                                <span class="badge bg-primary">Sedang Dianalisis</span>
                                <?php break; ?>
                            <?php case ('coordinating'): ?>
                                <span class="badge bg-info">Sedang Koordinasi</span>
                                <?php break; ?>
                            <?php case ('implementing'): ?>
                                <span class="badge bg-warning">Sedang Implementasi</span>
                                <?php break; ?>
                            <?php case ('testing'): ?>
                                <span class="badge bg-secondary">Sedang Pengujian</span>
                                <?php break; ?>
                            <?php case ('resolved'): ?>
                                <span class="badge bg-success">Selesai</span>
                                <?php break; ?>
                            <?php case ('closed'): ?>
                                <span class="badge bg-secondary">Ditutup</span>
                                <?php break; ?>
                            <?php default: ?>
                                <span class="badge bg-light text-dark"><?php echo e(ucfirst($dinasReport->status)); ?></span>
                        <?php endswitch; ?>
                        <span class="badge bg-<?php echo e($dinasReport->priority_color); ?>">
                            <?php echo e(ucfirst($dinasReport->priority)); ?>

                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <h5 class="fw-bold text-dark"><?php echo e($dinasReport->title); ?></h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold">Bidang</label>
                        <p class="mb-0"><?php echo e($dinasReport->field_type_display); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold">Tanggal Laporan</label>
                        <p class="mb-0"><?php echo e($dinasReport->created_at->format('d F Y, H:i')); ?></p>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label text-muted fw-semibold">Deskripsi</label>
                        <div class="p-3 bg-light rounded">
                            <?php echo nl2br(e($dinasReport->description)); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-building text-primary me-2"></i>Informasi Dinas
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label text-muted fw-semibold">Nama Dinas/Instansi</label>
                        <p class="mb-0 fw-semibold"><?php echo e($dinasReport->dinas_name); ?></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-muted fw-semibold">PIC</label>
                        <p class="mb-0"><?php echo e($dinasReport->contact_person); ?></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-muted fw-semibold">Telepon</label>
                        <p class="mb-0">
                            <a href="tel:<?php echo e($dinasReport->contact_phone); ?>" class="text-decoration-none">
                                <?php echo e($dinasReport->contact_phone); ?>

                            </a>
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-muted fw-semibold">Email</label>
                        <p class="mb-0">
                            <a href="mailto:<?php echo e($dinasReport->contact_email); ?>" class="text-decoration-none">
                                <?php echo e($dinasReport->contact_email); ?>

                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attachments Card -->
        <?php if($dinasReport->attachments && count($dinasReport->attachments) > 0): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-paperclip text-primary me-2"></i>Lampiran
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php $__currentLoopData = $dinasReport->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center p-3 border rounded">
                            <div class="me-3">
                                <?php if(str_contains($attachment['mime_type'], 'image')): ?>
                                    <i class="bi bi-image text-primary fs-4"></i>
                                <?php elseif(str_contains($attachment['mime_type'], 'pdf')): ?>
                                    <i class="bi bi-filetype-pdf text-danger fs-4"></i>
                                <?php else: ?>
                                    <i class="bi bi-file-earmark text-info fs-4"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-1 fw-semibold"><?php echo e($attachment['original_name']); ?></p>
                                <small class="text-muted"><?php echo e(number_format($attachment['size'] / 1024, 2)); ?> KB</small>
                            </div>
                            <div>
                                <a href="<?php echo e(Storage::url($attachment['path'])); ?>" 
                                   class="btn btn-sm btn-outline-primary"
                                   target="_blank">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Admin Notes Card -->
        <?php if($dinasReport->admin_notes): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-chat-left-text text-primary me-2"></i>Catatan Admin
                </h6>
            </div>
            <div class="card-body">
                <div class="p-3 bg-light rounded">
                    <?php echo nl2br(e($dinasReport->admin_notes)); ?>

                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Actions Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-gear text-primary me-2"></i>Aksi
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $dinasReport)): ?>
                    <a href="<?php echo e(route('dinas-reports.edit', $dinasReport)); ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit Status
                    </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('dinas-reports.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <!-- Report Timeline -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-clock-history text-primary me-2"></i>Timeline
                </h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Laporan Dibuat</h6>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->created_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    
                    <?php if($dinasReport->assignedAdmin): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Ditugaskan ke</h6>
                            <p class="mb-0"><?php echo e($dinasReport->assignedAdmin->name); ?></p>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->updated_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($dinasReport->opened_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Dibuka untuk Penanganan</h6>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->opened_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($dinasReport->in_progress_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Sedang Diproses</h6>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->in_progress_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($dinasReport->investigating_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Sedang Dianalisis</h6>
                            <p class="mb-0 small text-muted">Mengidentifikasi masalah dan penyebab</p>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->investigating_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($dinasReport->coordinating_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Sedang Koordinasi</h6>
                            <p class="mb-0 small text-muted">Menghubungi pihak terkait</p>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->coordinating_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($dinasReport->implementing_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Sedang Implementasi</h6>
                            <p class="mb-0 small text-muted">Menjalankan solusi</p>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->implementing_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($dinasReport->testing_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-secondary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Sedang Pengujian</h6>
                            <p class="mb-0 small text-muted">Memverifikasi solusi</p>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->testing_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($dinasReport->resolved_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Selesai</h6>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->resolved_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($dinasReport->closed_at): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-dark"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Ditutup</h6>
                            <p class="text-muted mb-0 small"><?php echo e($dinasReport->closed_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -25px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
}

.timeline-content {
    margin-left: 10px;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/dinas-reports/show.blade.php ENDPATH**/ ?>