

<?php $__env->startSection('container'); ?>
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-layout-text-sidebar-reverse me-2 text-primary"></i>
                Manajemen Footer
            </h1>
            <p class="text-muted mb-0">Kelola informasi footer website CSIRT</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/footers/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Buat Footer Baru
            </a>
        </div>
    </div>

    <!-- Success Alert -->
    <?php if(session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-5 me-3"></i>
                <div>
                    <strong>Berhasil!</strong> <?php echo e(session('success')); ?>

                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-layout-text-sidebar-reverse fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-primary"><?php echo e($footers->count()); ?></h3>
                    <p class="text-muted mb-0">Total Footer</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-globe fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-success"><?php echo e($footers->count() > 0 ? 'Aktif' : 'Tidak Ada'); ?></h3>
                    <p class="text-muted mb-0">Status Website</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-info bg-opacity-10 text-info">
                        <i class="bi bi-eye fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-info">Publik</h3>
                    <p class="text-muted mb-0">Visibilitas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footers Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar Footer Website
                </h5>
                <?php if($footers->count() > 0): ?>
                    <span class="badge bg-light text-dark"><?php echo e($footers->count()); ?> footer tersedia</span>
                <?php endif; ?>
            </div>
        </div>

        <?php if($footers->count() > 0): ?>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-4 py-3" style="width: 80px;">
                                    <i class="bi bi-hash me-1"></i>No
                                </th>
                                <th scope="col" class="py-3">
                                    <i class="bi bi-building me-1"></i>Nama CSIRT
                                </th>
                                <th scope="col" class="py-3">
                                    <i class="bi bi-geo-alt me-1"></i>Alamat
                                </th>
                                <th scope="col" class="py-3" style="width: 150px;">
                                    <i class="bi bi-telephone me-1"></i>Telepon
                                </th>
                                <th scope="col" class="py-3" style="width: 200px;">
                                    <i class="bi bi-envelope me-1"></i>Email
                                </th>
                                <th scope="col" class="py-3 text-center" style="width: 200px;">
                                    <i class="bi bi-gear me-1"></i>Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $footers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="align-middle">
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary rounded-pill"><?php echo e($loop->iteration); ?></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="footer-icon me-3">
                                                <i class="bi bi-building text-primary fs-4"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1 text-dark"><?php echo e($footer->name); ?></h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-clock me-1"></i>
                                                    Update: <?php echo e($footer->updated_at->diffForHumans()); ?>

                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="address-cell">
                                            <span class="text-dark" title="<?php echo e($footer->address); ?>">
                                                <?php echo e(Str::limit($footer->address, 50)); ?>

                                            </span>
                                            <?php if(strlen($footer->address) > 50): ?>
                                                <button class="btn btn-link btn-sm p-0 ms-1" 
                                                        type="button" 
                                                        data-bs-toggle="tooltip" 
                                                        title="<?php echo e($footer->address); ?>">
                                                    <i class="bi bi-info-circle text-muted"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <a href="tel:<?php echo e($footer->telephone); ?>" 
                                           class="text-decoration-none">
                                            <i class="bi bi-telephone me-1 text-success"></i>
                                            <?php echo e($footer->telephone); ?>

                                        </a>
                                    </td>
                                    <td class="py-3">
                                        <a href="mailto:<?php echo e($footer->email); ?>" 
                                           class="text-decoration-none">
                                            <i class="bi bi-envelope me-1 text-info"></i>
                                            <?php echo e($footer->email); ?>

                                        </a>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <button type="button" 
                                                    class="btn btn-outline-info btn-sm"
                                                    onclick="showMapModal('<?php echo e($footer->name); ?>', `<?php echo e($footer->maps); ?>`)"
                                                    title="Lihat Peta">
                                                <i class="bi bi-map"></i>
                                            </button>
                                            <a href="/dashboard/footers/<?php echo e($footer->slug); ?>/edit" 
                                               class="btn btn-outline-warning btn-sm"
                                               title="Edit Footer">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="confirmDelete('<?php echo e($footer->slug); ?>', '<?php echo e($footer->name); ?>')"
                                                    title="Hapus Footer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Hidden delete form -->
                                        <form id="delete-form-<?php echo e($footer->slug); ?>" 
                                              action="/dashboard/footers/<?php echo e($footer->slug); ?>" 
                                              method="post" 
                                              class="d-none">
                                            <?php echo method_field('delete'); ?>
                                            <?php echo csrf_field(); ?>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Footer Actions -->
            <div class="card-footer bg-light border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Footer ditampilkan di bagian bawah semua halaman website
                    </small>
                    <a href="/" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-globe me-1"></i>
                        Lihat Website
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="card-body text-center py-5">
                <div class="empty-state">
                    <div class="empty-icon mb-4">
                        <i class="bi bi-layout-text-sidebar-reverse display-1 text-muted"></i>
                    </div>
                    <h4 class="text-muted mb-3">Belum Ada Footer</h4>
                    <p class="text-muted mb-4">
                        Belum ada footer yang dibuat. Buat footer pertama untuk menampilkan informasi kontak di website.
                    </p>
                    <a href="/dashboard/footers/create" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>
                        Buat Footer Pertama
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Information Card -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="bi bi-info-circle display-4 text-info"></i>
                        </div>
                        <div class="col-md-10">
                            <h5 class="mb-2">Tentang Footer Website</h5>
                            <p class="text-muted mb-3">
                                Footer adalah bagian bawah website yang berisi informasi penting tentang organisasi CSIRT, termasuk:
                            </p>
                            <ul class="text-muted mb-3">
                                <li>Nama resmi organisasi CSIRT</li>
                                <li>Alamat lengkap kantor</li>
                                <li>Nomor telepon dan email kontak</li>
                                <li>Peta lokasi interaktif</li>
                            </ul>
                            <div class="alert alert-warning border-0 mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Catatan:</strong> Pastikan informasi footer selalu update dan akurat karena 
                                akan ditampilkan di semua halaman website CSIRT.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .stat-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer-icon {
            width: 40px;
            height: 40px;
            background: rgba(102, 126, 234, 0.1);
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
            transition: all 0.3s ease;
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
        }

        .empty-icon {
            opacity: 0.5;
        }

        .btn-group .btn {
            border-radius: 0;
        }

        .btn-group .btn:first-child {
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
        }

        .btn-group .btn:last-child {
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }

        .address-cell {
            max-width: 200px;
        }
    </style>

    <!-- Map Modal -->
    <div class="modal fade" id="mapModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-map me-2"></i>
                        Peta Lokasi: <span id="mapTitle"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="mapContainer" class="w-100" style="height: 400px;">
                        <!-- Map embed will be inserted here -->
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Apakah Anda yakin ingin menghapus footer ini?</p>
                    <div class="alert alert-warning border-0">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan. 
                        Footer akan dihapus secara permanen dan tidak akan tampil di website.
                    </div>
                    <p class="text-muted small mb-0">
                        Footer: <strong id="footerName"></strong>
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i>
                        Hapus Footer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteFormId = null;

        function showMapModal(name, mapEmbed) {
            document.getElementById('mapTitle').textContent = name;
            document.getElementById('mapContainer').innerHTML = mapEmbed;
            
            const modal = new bootstrap.Modal(document.getElementById('mapModal'));
            modal.show();
        }

        function confirmDelete(slug, name) {
            deleteFormId = `delete-form-${slug}`;
            document.getElementById('footerName').textContent = name;
            
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (deleteFormId) {
                document.getElementById(deleteFormId).submit();
            }
        });

        // Auto dismiss alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/footers/index.blade.php ENDPATH**/ ?>