

<?php $__env->startSection('container'); ?>
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-plus-square me-2 text-primary"></i>
                Buat Footer Baru
            </h1>
            <p class="text-muted mb-0">Tambahkan informasi footer untuk website CSIRT</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/footers" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-square me-2"></i>
                        Informasi Footer
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="/dashboard/footers" id="footerForm">
                        <?php echo csrf_field(); ?>
                        
                        <!-- CSIRT Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="bi bi-building me-1"></i>
                                Nama CSIRT <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="name" 
                                   name="name" 
                                   required 
                                   autofocus 
                                   value="<?php echo e(old('name')); ?>"
                                   placeholder="Contoh: Purwakarta-CSIRT">
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Nama resmi organisasi CSIRT yang akan ditampilkan di footer
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">
                                <i class="bi bi-geo-alt me-1"></i>
                                Alamat Lengkap <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                      id="address" 
                                      name="address" 
                                      required 
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap kantor CSIRT"><?php echo e(old('address')); ?></textarea>
                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Alamat fisik kantor CSIRT yang lengkap dengan kode pos
                            </div>
                        </div>

                        <!-- Maps Embed -->
                        <div class="mb-4">
                            <label for="maps" class="form-label fw-semibold">
                                <i class="bi bi-map me-1"></i>
                                Embed Peta <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control <?php $__errorArgs = ['maps'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                      id="maps" 
                                      name="maps" 
                                      required 
                                      rows="5"
                                      placeholder="Paste kode embed Google Maps atau iframe peta lainnya"><?php echo e(old('maps')); ?></textarea>
                            <?php $__errorArgs = ['maps'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Kode HTML embed dari Google Maps untuk menampilkan lokasi kantor
                            </div>
                        </div>

                        <!-- Telephone -->
                        <div class="mb-4">
                            <label for="telephone" class="form-label fw-semibold">
                                <i class="bi bi-telephone me-1"></i>
                                Nomor Telepon <span class="text-danger">*</span>
                            </label>
                            <input type="tel" 
                                   class="form-control <?php $__errorArgs = ['telephone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="telephone" 
                                   name="telephone" 
                                   required 
                                   value="<?php echo e(old('telephone')); ?>"
                                   placeholder="Contoh: (0264) 210082">
                            <?php $__errorArgs = ['telephone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Nomor telepon utama yang dapat dihubungi untuk layanan CSIRT
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="bi bi-envelope me-1"></i>
                                Email Resmi <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="email" 
                                   name="email" 
                                   required 
                                   value="<?php echo e(old('email')); ?>"
                                   placeholder="Contoh: csirt@purwakartakab.go.id">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Email resmi CSIRT untuk kontak dan komunikasi
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="bi bi-asterisk text-danger me-1"></i>
                                Field bertanda bintang wajib diisi
                            </div>
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <span class="btn-text">
                                    <i class="bi bi-plus-lg me-2"></i>
                                    Buat Footer
                                </span>
                                <span class="btn-loading d-none">
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                    Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightbulb me-2"></i>
                        Tips Pengisian
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="tip-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Nama CSIRT
                        </h6>
                        <p class="small text-muted mb-0">
                            Gunakan nama resmi organisasi sesuai dengan dokumen pendirian atau SK.
                        </p>
                    </div>

                    <div class="tip-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Alamat
                        </h6>
                        <p class="small text-muted mb-0">
                            Sertakan nama jalan, nomor, kelurahan, kecamatan, kabupaten, dan kode pos.
                        </p>
                    </div>

                    <div class="tip-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Google Maps
                        </h6>
                        <p class="small text-muted mb-0">
                            Buka Google Maps → Bagikan → Sematkan peta → Salin HTML untuk embed.
                        </p>
                    </div>

                    <div class="tip-item mb-3">
                        <h6 class="small text-primary mb-1">
                            <i class="bi bi-check-circle me-1"></i>
                            Kontak
                        </h6>
                        <p class="small text-muted mb-0">
                            Pastikan nomor telepon dan email yang dimasukkan aktif dan dapat dihubungi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Preview Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-eye me-2"></i>
                        Preview Footer
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="footer-preview bg-dark text-white p-3 rounded">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-light" id="preview-name">Nama CSIRT</h6>
                                <p class="small mb-2" id="preview-address">Alamat akan muncul di sini</p>
                                <p class="small mb-1">
                                    <i class="bi bi-telephone me-1"></i>
                                    <span id="preview-phone">Telepon</span>
                                </p>
                                <p class="small mb-0">
                                    <i class="bi bi-envelope me-1"></i>
                                    <span id="preview-email">Email</span>
                                </p>
                            </div>
                            <div class="col-md-6 text-center">
                                <div class="bg-secondary p-3 rounded">
                                    <small class="text-light">Peta akan muncul di sini</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .tip-item {
            padding: 0.75rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 8px;
            border-left: 3px solid #667eea;
        }

        .footer-preview {
            font-size: 0.875rem;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        #submitBtn:disabled {
            transform: none;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('footerForm');
            const submitBtn = document.getElementById('submitBtn');
            
            // Real-time preview
            document.getElementById('name').addEventListener('input', function() {
                document.getElementById('preview-name').textContent = this.value || 'Nama CSIRT';
            });

            document.getElementById('address').addEventListener('input', function() {
                document.getElementById('preview-address').textContent = this.value || 'Alamat akan muncul di sini';
            });

            document.getElementById('telephone').addEventListener('input', function() {
                document.getElementById('preview-phone').textContent = this.value || 'Telepon';
            });

            document.getElementById('email').addEventListener('input', function() {
                document.getElementById('preview-email').textContent = this.value || 'Email';
            });

            // Form submission
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                document.querySelector('.btn-text').classList.add('d-none');
                document.querySelector('.btn-loading').classList.remove('d-none');
            });

            // Form validation
            const inputs = form.querySelectorAll('input[required], textarea[required]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (!this.value.trim()) {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid') && this.value.trim()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/footers/create.blade.php ENDPATH**/ ?>