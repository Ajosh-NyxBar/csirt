

<?php $__env->startSection('container'); ?>
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-file-earmark-plus me-2 text-primary"></i>
                Buat Post Baru
            </h1>
            <p class="text-muted mb-0">Tambah artikel atau berita baru untuk website CSIRT</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/posts" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Informasi Post
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="/dashboard/posts" class="mb-5" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        
                        <!-- Title Field -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">
                                <i class="bi bi-type me-1"></i>
                                Judul Post <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="title" 
                                   name="title" 
                                   required 
                                   autofocus 
                                   value="<?php echo e(old('title')); ?>"
                                   placeholder="Masukkan judul post yang menarik...">
                            <?php $__errorArgs = ['title'];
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
                                Judul yang baik: jelas, menarik, dan SEO-friendly (50-60 karakter)
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="mb-4">
                            <label for="slug" class="form-label fw-bold">
                                <i class="bi bi-link-45deg me-1"></i>
                                URL Slug <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-globe text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="slug" 
                                       name="slug" 
                                       required 
                                       value="<?php echo e(old('slug')); ?>"
                                       placeholder="url-friendly-slug">
                                <?php $__errorArgs = ['slug'];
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
                            </div>
                            <div class="form-text">
                                <i class="bi bi-magic me-1"></i>
                                Slug akan otomatis dibuat berdasarkan judul, atau Anda bisa mengubahnya manual
                            </div>
                        </div>

                        <!-- Category Field -->
                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-bold">
                                <i class="bi bi-bookmark me-1"></i>
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="category_id"
                                    name="category_id" required>
                                <option value="">Pilih kategori post...</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" 
                                            <?php echo e(old('category_id') == $category->id ? 'selected' : ''); ?>>
                                        <?php echo e($category->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['category_id'];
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
                                <i class="bi bi-tag me-1"></i>
                                Pilih kategori yang sesuai untuk memudahkan pengunjung menemukan post
                            </div>
                        </div>
                        
                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label fw-bold">
                                <i class="bi bi-image me-1"></i>
                                Gambar Post <span class="text-danger">*</span>
                            </label>
                            
                            <!-- Image Preview -->
                            <div class="image-preview-container mb-3" style="display: none;">
                                <div class="position-relative">
                                    <img class="img-preview img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: cover;">
                                    <button type="button" 
                                            class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                            onclick="removePreview()"
                                            title="Hapus gambar">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- File Input -->
                            <div class="upload-area border-2 border-dashed rounded p-4 text-center">
                                <input class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> d-none" 
                                       type="file" 
                                       id="image" 
                                       name="image" 
                                       onchange="previewImage()" 
                                       accept="image/*"
                                       required>
                                <label for="image" class="cursor-pointer w-100">
                                    <div class="upload-icon mb-3">
                                        <i class="bi bi-cloud-upload display-3 text-primary"></i>
                                    </div>
                                    <h6 class="mb-2">Klik untuk upload gambar</h6>
                                    <p class="text-muted small mb-0">
                                        Atau drag & drop file gambar di sini<br>
                                        Format: JPG, PNG, GIF (Max: 2MB)
                                    </p>
                                </label>
                            </div>
                            
                            <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Content Editor -->
                        <div class="mb-4">
                            <label for="body" class="form-label fw-bold">
                                <i class="bi bi-file-text me-1"></i>
                                Konten Post <span class="text-danger">*</span>
                            </label>
                            <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="alert alert-danger border-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <input id="body" type="hidden" name="body" value="<?php echo e(old('body')); ?>">
                            <div class="editor-container">
                                <trix-editor class="trix-content border rounded" input="body"></trix-editor>
                            </div>
                            <div class="form-text">
                                <i class="bi bi-lightbulb me-1"></i>
                                Tulis konten yang informatif dan mudah dipahami. Gunakan heading dan format untuk struktur yang baik.
                            </div>
                        </div>

                        <!-- Publish Checkbox (Admin Only) -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                            <div class="mb-4">
                                <div class="card bg-light border-0">
                                    <div class="card-body py-3">
                                        <div class="form-check form-switch">
                                            <input type="checkbox" 
                                                   class="form-check-input <?php $__errorArgs = ['published'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   id="published" 
                                                   name="published" 
                                                   value="1"
                                                   <?php echo e(old('published') ? 'checked' : ''); ?>>
                                            <label for="published" class="form-check-label fw-bold">
                                                <i class="bi bi-globe me-1"></i>
                                                Publikasikan post sekarang
                                            </label>
                                            <div class="form-text">
                                                Post yang dipublikasi akan langsung tampil di website
                                            </div>
                                        </div>
                                        <?php $__errorArgs = ['published'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback d-block">
                                                <i class="bi bi-exclamation-circle me-1"></i>
                                                <?php echo e($message); ?>

                                            </div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-lg me-2"></i>
                                Simpan Post
                            </button>
                            <a href="/dashboard/posts" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-x-lg me-2"></i>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Publishing Tips -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightbulb me-2"></i>
                        Tips Menulis Post
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Gunakan judul yang menarik dan deskriptif</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Pilih gambar berkualitas tinggi yang relevan</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Tulis konten yang informatif dan mudah dipahami</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Gunakan kategori yang tepat</small>
                        </li>
                        <li class="mb-0">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Periksa ejaan dan tata bahasa sebelum publish</small>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- SEO Guidelines -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-search me-2"></i>
                        Panduan SEO
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Judul Optimal:</small>
                        <small class="fw-bold">50-60 karakter</small>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Meta Description:</small>
                        <small class="fw-bold">150-160 karakter pertama konten</small>
                    </div>
                    <div class="mb-0">
                        <small class="text-muted d-block">Kata Kunci:</small>
                        <small class="fw-bold">Gunakan kata kunci yang relevan secara natural</small>
                    </div>
                </div>
            </div>

            <!-- Category Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Kategori Tersedia
                    </h6>
                </div>
                <div class="card-body">
                    <?php if($categories->count() > 0): ?>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge bg-light text-dark border me-1 mb-1">
                                <?php echo e($category->name); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <small class="text-muted">Belum ada kategori. Buat kategori terlebih dahulu.</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .upload-area {
            border-color: #dee2e6 !important;
            transition: all 0.3s ease;
        }

        .upload-area:hover {
            border-color: #0d6efd !important;
            background-color: rgba(13, 110, 253, 0.05);
        }

        .image-preview-container {
            max-width: 100%;
        }

        .editor-container .trix-content {
            min-height: 300px;
            max-height: 500px;
            overflow-y: auto;
        }

        .form-control-lg {
            font-size: 1.1rem;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }
    </style>

    <script nonce="<?php echo e(csp_nonce()); ?>">
        const title = document.querySelector('#title');
        const slug = document.querySelector('#slug');

        title.addEventListener('change', function(){
            if (title.value) {
                fetch('/dashboard/posts/checkSlug?title=' + title.value)
                    .then(response => response.json())
                    .then(data => slug.value = data.slug)
                    .catch(error => console.error('Error:', error));
            }
        });

        // Prevent file uploads in Trix editor
        document.addEventListener('trix-file-accept', function(e){
            e.preventDefault();
        });

        function previewImage(){
            const image = document.querySelector('#image');
            const imgPreview = document.querySelector('.img-preview');
            const previewContainer = document.querySelector('.image-preview-container');
            const uploadArea = document.querySelector('.upload-area');

            if (image.files && image.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    previewContainer.style.display = 'block';
                    uploadArea.style.display = 'none';
                }
                
                reader.readAsDataURL(image.files[0]);
            }
        }

        function removePreview() {
            const image = document.querySelector('#image');
            const previewContainer = document.querySelector('.image-preview-container');
            const uploadArea = document.querySelector('.upload-area');
            
            image.value = '';
            previewContainer.style.display = 'none';
            uploadArea.style.display = 'block';
        }

        // Drag and drop functionality
        const uploadArea = document.querySelector('.upload-area');
        const fileInput = document.querySelector('#image');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        uploadArea.addEventListener('drop', handleDrop, false);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            uploadArea.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                fileInput.files = files;
                previewImage();
            }
        }
    </script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/posts/create.blade.php ENDPATH**/ ?>