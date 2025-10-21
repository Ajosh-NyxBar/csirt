

<?php $__env->startSection('container'); ?>
    <!-- Guidance Section -->
    <section class="py-5" style="margin-top: 6rem;">
        <div class="container">
            <!-- Header Section -->
            <div class="section-title text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-4">
                    <i class="bx bx-book-open me-3"></i>
                    Panduan Penangan Insiden Siber
                </h1>
                <p class="lead text-muted">
                    Akses koleksi panduan lengkap untuk menangani berbagai jenis insiden keamanan siberx
                </p>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-8">
                        <div class="alert alert-info border-0 shadow-sm">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-info-circle fs-3 text-primary me-3"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Informasi Penting</h6>
                                    <p class="mb-0">Dokumen panduan ini akan membantu Anda dalam mengidentifikasi, merespons, dan menangani insiden keamanan siber dengan prosedur yang standar.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body py-4">
                            <div class="stat-icon mx-auto mb-3">
                                <i class="bx bx-file-blank text-primary fs-1"></i>
                            </div>
                            <h3 class="fw-bold text-primary"><?php echo e($guidances->total()); ?></h3>
                            <p class="text-muted mb-0">Total Panduan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body py-4">
                            <div class="stat-icon mx-auto mb-3">
                                <i class="bx bx-download text-success fs-1"></i>
                            </div>
                            <h3 class="fw-bold text-success">PDF</h3>
                            <p class="text-muted mb-0">Format Dokumen</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body py-4">
                            <div class="stat-icon mx-auto mb-3">
                                <i class="bx bx-shield-check text-warning fs-1"></i>
                            </div>
                            <h3 class="fw-bold text-warning">24/7</h3>
                            <p class="text-muted mb-0">Akses Tersedia</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guidance Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0">
                                <i class="bx bx-list-ul me-2"></i>
                                Daftar Panduan Tersedia
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col" class="py-3 px-4" style="width: 80px;">
                                                <i class="bx bx-hash me-1"></i>No
                                            </th>
                                            <th scope="col" class="py-3">
                                                <i class="bx bx-file me-1"></i>Nama Panduan
                                            </th>
                                            <th scope="col" class="py-3" style="width: 150px;">
                                                <i class="bx bx-data me-1"></i>Ukuran File
                                            </th>
                                            <th scope="col" class="py-3 text-center" style="width: 120px;">
                                                <i class="bx bx-download me-1"></i>Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $guidances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $guidance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr class="align-middle">
                                                <td class="px-4 py-3">
                                                    <span class="badge bg-primary rounded-pill">
                                                        <?php echo e($guidances->firstItem() + $key); ?>

                                                    </span>
                                                </td>
                                                <td class="py-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="file-icon me-3">
                                                            <i class="bx bx-file-blank text-danger fs-4"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-1 text-dark"><?php echo e($guidance->name); ?></h6>
                                                            <small class="text-muted">
                                                                <i class="bx bx-time me-1"></i>
                                                                Diupload: <?php echo e($guidance->created_at->format('d M Y')); ?>

                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3">
                                                    <span class="badge bg-light text-dark px-3 py-2">
                                                        <i class="bx bx-data me-1"></i>
                                                        <?php echo e(number_format(round($guidance->size / 1024, 2), 2, ",", ".")); ?> KB
                                                    </span>
                                                </td>
                                                <td class="py-3 text-center">
                                                    <a href="<?php echo e(asset('storage/' . $guidance->path)); ?>" 
                                                       target="_blank" 
                                                       class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                                       title="Download <?php echo e($guidance->name); ?>">
                                                        <i class="bx bx-download me-1"></i>
                                                        Download
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-5">
                                                    <div class="empty-state">
                                                        <i class="bx bx-file-blank fs-1 text-muted mb-3"></i>
                                                        <h5 class="text-muted">Belum Ada Panduan</h5>
                                                        <p class="text-muted">Panduan penangan insiden siber akan ditampilkan di sini.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if($guidances->hasPages()): ?>
                        <div class="card-footer bg-light border-0">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="text-muted">
                                    <i class="bx bx-info-circle me-1"></i>
                                    Menampilkan <strong><?php echo e($guidances->firstItem()); ?></strong> 
                                    sampai <strong><?php echo e($guidances->lastItem()); ?></strong> 
                                    dari <strong><?php echo e($guidances->total()); ?></strong> panduan
                                </div>
                                <div>
                                    <?php echo e($guidances->links('pagination::bootstrap-4')); ?>

                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Help Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card border-0 bg-light">
                        <div class="card-body text-center py-4">
                            <h5 class="text-primary mb-3">
                                <i class="bx bx-help-circle me-2"></i>
                                Butuh Bantuan?
                            </h5>
                            <p class="text-muted mb-3">
                                Jika Anda memerlukan bantuan dalam memahami panduan atau menghadapi insiden yang tidak tercakup dalam dokumen ini.
                            </p>
                            <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary rounded-pill px-4">
                                <i class="bx bx-phone me-2"></i>
                                Hubungi Tim CSIRT
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Guidance Section -->

    <style>
        .stat-icon {
            width: 80px;
            height: 80px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            background: rgba(220, 53, 69, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            transition: background-color 0.3s ease;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .section-title h1 {
            position: relative;
        }

        .section-title h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .empty-state i {
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .card-footer {
                text-align: center;
            }
            
            .card-footer .d-flex {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/guidance.blade.php ENDPATH**/ ?>