

<?php $__env->startSection('container'); ?>
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Manajemen Post
            </h1>
            <p class="text-muted mb-0">Kelola artikel dan berita website CSIRT</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/posts/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Buat Post Baru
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
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-file-earmark-text fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-primary"><?php echo e($posts->count()); ?></h3>
                    <p class="text-muted mb-0">Total Post</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-globe fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-success"><?php echo e($posts->where('published', true)->count()); ?></h3>
                    <p class="text-muted mb-0">Terpublikasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-file-earmark-minus fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-warning"><?php echo e($posts->where('published', false)->count()); ?></h3>
                    <p class="text-muted mb-0">Draft</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="stat-icon mx-auto mb-3 bg-info bg-opacity-10 text-info">
                        <i class="bi bi-calendar3 fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-info"><?php echo e($posts->where('created_at', '>=', now()->startOfMonth())->count()); ?></h3>
                    <p class="text-muted mb-0">Bulan Ini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-list-ul me-2"></i>
                    Daftar Post
                </h5>
                <?php if($posts->count() > 0): ?>
                    <div class="d-flex gap-2">
                        <span class="badge bg-light text-dark"><?php echo e($posts->count()); ?> post tersedia</span>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-funnel me-1"></i>
                                Filter
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Semua Post</a></li>
                                <li><a class="dropdown-item" href="#">Terpublikasi</a></li>
                                <li><a class="dropdown-item" href="#">Draft</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if($posts->count() > 0): ?>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-4 py-3" style="width: 80px;">
                                    <i class="bi bi-hash me-1"></i>No
                                </th>
                                <th scope="col" class="py-3">
                                    <i class="bi bi-file-text me-1"></i>Judul Post
                                </th>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                                    <th scope="col" class="py-3" style="width: 150px;">
                                        <i class="bi bi-person me-1"></i>Penulis
                                    </th>
                                <?php endif; ?>
                                <th scope="col" class="py-3" style="width: 130px;">
                                    <i class="bi bi-bookmark me-1"></i>Kategori
                                </th>
                                <th scope="col" class="py-3" style="width: 120px;">
                                    <i class="bi bi-eye me-1"></i>Status
                                </th>
                                <th scope="col" class="py-3 text-center" style="width: 200px;">
                                    <i class="bi bi-gear me-1"></i>Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="align-middle">
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary rounded-pill"><?php echo e($loop->iteration); ?></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="post-icon me-3">
                                                <?php if($post->image): ?>
                                                    <img src="<?php echo e(asset('storage/' . $post->image)); ?>" 
                                                         class="rounded" 
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <h6 class="mb-1 text-dark"><?php echo e(Str::limit($post->title, 50)); ?></h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    <?php echo e($post->created_at->format('d M Y')); ?>

                                                    <?php if($post->created_at != $post->updated_at): ?>
                                                        <span class="text-info">
                                                            <i class="bi bi-pencil-square ms-2 me-1"></i>
                                                            <?php echo e($post->updated_at->diffForHumans()); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="author-icon me-2">
                                                    <i class="bi bi-person-circle text-primary fs-5"></i>
                                                </div>
                                                <small class="fw-bold"><?php echo e($post->author ? $post->author->name : 'Unknown Author'); ?></small>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-tag me-1"></i>
                                            <?php echo e($post->category ? $post->category->name : 'Uncategorized'); ?>

                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <?php if($post->published): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Publish
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-clock me-1"></i>
                                                Draft
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="/dashboard/posts/<?php echo e($post->slug); ?>" 
                                               class="btn btn-outline-info btn-sm"
                                               title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="/posts/<?php echo e($post->slug); ?>" 
                                               target="_blank"
                                               class="btn btn-outline-success btn-sm"
                                               title="Lihat di Website">
                                                <i class="bi bi-globe"></i>
                                            </a>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                                                <a href="/dashboard/posts/<?php echo e($post->slug); ?>/edit" 
                                                   class="btn btn-outline-warning btn-sm"
                                                   title="Edit Post">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-danger btn-sm"
                                                        onclick="confirmDelete('<?php echo e($post->slug); ?>', '<?php echo e($post->title); ?>')"
                                                        title="Hapus Post">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                                            <!-- Hidden delete form -->
                                            <form id="delete-form-<?php echo e($post->slug); ?>" 
                                                  action="/dashboard/posts/<?php echo e($post->slug); ?>" 
                                                  method="post" 
                                                  class="d-none">
                                                <?php echo method_field('delete'); ?>
                                                <?php echo csrf_field(); ?>
                                            </form>
                                        <?php endif; ?>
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
                        Menampilkan <?php echo e($posts->count()); ?> post dari total database
                    </small>
                    <div class="d-flex gap-2">
                        <a href="/posts" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-globe me-1"></i>
                            Lihat Blog
                        </a>
                        <a href="/dashboard/posts/create" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>
                            Post Baru
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="card-body text-center py-5">
                <div class="empty-state">
                    <div class="empty-icon mb-4">
                        <i class="bi bi-file-earmark-text display-1 text-muted"></i>
                    </div>
                    <h4 class="text-muted mb-3">Belum Ada Post</h4>
                    <p class="text-muted mb-4">
                        Belum ada post yang dibuat. Mulai dengan membuat post pertama untuk mengisi konten website CSIRT.
                    </p>
                    <a href="/dashboard/posts/create" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>
                        Buat Post Pertama
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Writing Tips -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="bi bi-lightbulb display-4 text-warning"></i>
                        </div>
                        <div class="col-md-10">
                            <h5 class="mb-2">Tips Mengelola Post</h5>
                            <p class="text-muted mb-3">
                                Kelola konten website CSIRT dengan efektif untuk memberikan informasi terbaik kepada pengunjung:
                            </p>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="text-muted mb-0">
                                        <li>Gunakan judul yang jelas dan menarik</li>
                                        <li>Pilih kategori yang sesuai dengan konten</li>
                                        <li>Sertakan gambar yang relevan dan berkualitas</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="text-muted mb-0">
                                        <li>Tulis konten yang informatif dan mudah dipahami</li>
                                        <li>Update post lama dengan informasi terbaru</li>
                                        <li>Simpan sebagai draft jika belum siap dipublikasi</li>
                                    </ul>
                                </div>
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

        .post-icon img {
            border: 2px solid #f8f9fa;
        }

        .author-icon {
            opacity: 0.8;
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
    </style>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Konfirmasi Hapus Post
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Apakah Anda yakin ingin menghapus post ini?</p>
                    <div class="alert alert-danger border-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan. 
                        Post akan dihapus secara permanen dan tidak akan tampil di website.
                    </div>
                    <p class="text-muted small mb-0">
                        Post: <strong id="postTitle"></strong>
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i>
                        Hapus Post
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteFormId = null;

        function confirmDelete(slug, title) {
            deleteFormId = `delete-form-${slug}`;
            document.getElementById('postTitle').textContent = title;
            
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
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/posts/index.blade.php ENDPATH**/ ?>