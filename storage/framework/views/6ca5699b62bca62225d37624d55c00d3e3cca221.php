

<?php $__env->startSection('container'); ?>
    <!-- Contact Section -->
    <section class="py-5" style="margin-top: 6rem;">
        <div class="container">
            <!-- Header -->
            <div class="section-title mb-5">
                <h2>Hubungi Kami</h2>
                <p>Dapatkan bantuan dan dukungan dari tim Purwakarta-CSIRT untuk keamanan siber Anda</p>
            </div>

            <div class="row g-5">
                <!-- Contact Information -->
                <div class="col-lg-6">
                    <div class="card-effect h-100">
                        <div class="card-body p-4">
                            <h4 class="mb-4">
                                <i class="bx bx-shield-check text-primary me-2"></i>
                                Purwakarta-CSIRT
                            </h4>
                            
                            <!-- Location -->
                            <div class="contact-item mb-4">
                            
                            456<div class="d-flex align-items-start">
                                    <div class="contact-icon">
                                        <i class="bx bx-map text-primary"></i>
                                    </div>
                                    <div class="contact-details">
                                        <h6 class="mb-1">Lokasi</h6>
                                        <p class="text-muted mb-0">
                                            Jl. Laks. Laut RE. Martadinata No.47,<br>
                                            Nagri Tengah, Kec. Purwakarta,<br>
                                            Kabupaten Purwakarta, Jawa Barat - 41114
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="contact-item mb-4">
                                <div class="d-flex align-items-start">
                                    <div class="contact-icon">
                                        <i class="bx bx-envelope text-primary"></i>
                                    </div>
                                    <div class="contact-details">
                                        <h6 class="mb-1">Email</h6>
                                        <p class="mb-2">
                                            <a href="mailto:csirt@purwakartakab.go.id" class="text-primary text-decoration-none">
                                                csirt@purwakartakab.go.id
                                            </a>
                                        </p>
                                        <small class="text-muted">
                                            <i class="bx bx-info-circle me-1"></i>
                                            Silahkan gunakan PGP untuk komunikasi e-mail terenkripsi.
                                            <?php $__currentLoopData = $keys->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a href="<?php echo e(asset('storage/' . $key->path)); ?>" class="text-primary text-decoration-none">
                                                    PGP Key dapat diunduh disini <i class="bx bx-download"></i>
                                                </a>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="contact-item mb-4">
                                <div class="d-flex align-items-start">
                                    <div class="contact-icon">
                                        <i class="bx bx-phone text-primary"></i>
                                    </div>
                                    <div class="contact-details">
                                        <h6 class="mb-1">Telephone</h6>
                                        <p class="mb-0">
                                            <a href="tel:(0264)210082" class="text-primary text-decoration-none">
                                                (0264) 210082
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Operating Hours -->
                            <div class="contact-item">
                                <div class="d-flex align-items-start">
                                    <div class="contact-icon">
                                        <i class="bx bx-time text-primary"></i>
                                    </div>
                                    <div class="contact-details">
                                        <h6 class="mb-1">Jam Operasional</h6>
                                        <p class="text-muted mb-1">Senin - Jumat: 08:00 - 17:00 WIB</p>
                                        <p class="text-muted mb-0">Emergency Response: 24/7</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="col-lg-6">
                    <div class="card-effect h-100">
                        <div class="card-body p-4">
                            <h5 class="mb-3">
                                <i class="bx bx-map-pin text-primary me-2"></i>
                                Lokasi Kami
                            </h5>
                            <div class="map-container" style="height: 400px; border-radius: 12px; overflow: hidden;">
                                <!-- Google Maps Embed untuk Purwakarta -->
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.0425!2d107.4419!3d-6.5474!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e690eb1234!2sJl.%20Laks.%20Laut%20RE.%20Martadinata%20No.47%2C%20Nagri%20Tengah%2C%20Kec.%20Purwakarta%2C%20Kabupaten%20Purwakarta%2C%20Jawa%20Barat%2041114!5e0!3m2!1sen!2sid!4v1694253400000!5m2!1sen!2sid" 
                                    width="100%" 
                                    height="100%" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact Banner -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bx bx-error-circle display-6 me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-1">Incident Emergency?</h5>
                            <p class="mb-0">
                                Untuk pelaporan insiden keamanan siber yang bersifat darurat, 
                                silahkan hubungi hotline kami segera atau kirim email ke 
                                <a href="mailto:csirt@purwakartakab.go.id" class="alert-link">csirt@purwakartakab.go.id</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card-effect">
                        <div class="card-body p-4">
                            <h5 class="mb-4">
                                <i class="bx bx-message-dots text-primary me-2"></i>
                                Kirim Pesan
                            </h5>

                            <!-- Alert Messages -->
                            <?php if(session('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bx bx-check-circle me-2"></i>
                                    <?php echo e(session('success')); ?>

                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if(session('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bx bx-error-circle me-2"></i>
                                    <?php echo e(session('error')); ?>

                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form action="<?php echo e(route('contact.send')); ?>" method="POST" id="contactForm" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">
                                            <i class="bx bx-user me-1 text-primary"></i>Nama Lengkap *
                                        </label>
                                        <input type="text" 
                                               class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                               id="name" 
                                               name="name"
                                               value="<?php echo e(old('name')); ?>"
                                               placeholder="Masukkan nama lengkap Anda"
                                               required>
                                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">
                                            <i class="bx bx-envelope me-1 text-primary"></i>Email *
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
                                               value="<?php echo e(old('email')); ?>"
                                               placeholder="nama@domain.com"
                                               required>
                                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="organization" class="form-label">
                                            <i class="bx bx-buildings me-1 text-primary"></i>Organisasi
                                        </label>
                                        <input type="text" 
                                               class="form-control <?php $__errorArgs = ['organization'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                               id="organization" 
                                               name="organization"
                                               value="<?php echo e(old('organization')); ?>"
                                               placeholder="Nama organisasi/instansi">
                                        <?php $__errorArgs = ['organization'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="subject" class="form-label">
                                            <i class="bx bx-category me-1 text-primary"></i>Kategori *
                                        </label>
                                        <select class="form-select <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                id="subject" 
                                                name="subject" 
                                                required>
                                            <option value="">Pilih Kategori</option>
                                            <option value="Pelaporan Insiden" <?php echo e(old('subject') == 'Pelaporan Insiden' ? 'selected' : ''); ?>>
                                                🚨 Pelaporan Insiden (Prioritas Tinggi)
                                            </option>
                                            <option value="Pelaporan Bug/Vulnerability" <?php echo e(old('subject') == 'Pelaporan Bug/Vulnerability' ? 'selected' : ''); ?>>
                                                🐛 Pelaporan Bug/Vulnerability
                                            </option>
                                            <option value="Konsultasi Keamanan" <?php echo e(old('subject') == 'Konsultasi Keamanan' ? 'selected' : ''); ?>>
                                                🛡️ Konsultasi Keamanan
                                            </option>
                                            <option value="Permintaan Informasi" <?php echo e(old('subject') == 'Permintaan Informasi' ? 'selected' : ''); ?>>
                                                ℹ️ Permintaan Informasi
                                            </option>
                                            <option value="Kerjasama" <?php echo e(old('subject') == 'Kerjasama' ? 'selected' : ''); ?>>
                                                🤝 Kerjasama
                                            </option>
                                            <option value="Pelatihan" <?php echo e(old('subject') == 'Pelatihan' ? 'selected' : ''); ?>>
                                                📚 Pelatihan/Workshop
                                            </option>
                                            <option value="Lainnya" <?php echo e(old('subject') == 'Lainnya' ? 'selected' : ''); ?>>
                                                📝 Lainnya
                                            </option>
                                        </select>
                                        <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="message" class="form-label">
                                            <i class="bx bx-message-detail me-1 text-primary"></i>Pesan *
                                        </label>
                                        <textarea class="form-control <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                  id="message" 
                                                  name="message"
                                                  rows="5" 
                                                  placeholder="Tuliskan pesan Anda dengan detail..."
                                                  required><?php echo e(old('message')); ?></textarea>
                                        <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    
                                    <!-- File Upload Section -->
                                    <div class="col-12">
                                        <label for="attachments" class="form-label">
                                            <i class="bx bx-paperclip me-1 text-primary"></i>Lampiran File
                                            <small class="text-muted">(Opsional)</small>
                                        </label>
                                        <div class="file-upload-container">
                                            <input type="file" 
                                                   class="form-control <?php $__errorArgs = ['attachments.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   id="attachments" 
                                                   name="attachments[]" 
                                                   multiple 
                                                   accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt,.zip">
                                            <div class="file-upload-info mt-2">
                                                <small class="text-muted d-block">
                                                    <i class="bx bx-info-circle me-1"></i>
                                                    <strong>Format yang didukung:</strong> JPG, PNG, GIF, PDF, DOC, DOCX, TXT, ZIP
                                                </small>
                                                <small class="text-muted d-block">
                                                    <i class="bx bx-cloud-upload me-1"></i>
                                                    <strong>Ukuran maksimal:</strong> 10MB per file | <strong>Maksimal:</strong> 5 file
                                                </small>
                                            </div>
                                        </div>
                                        <?php $__errorArgs = ['attachments.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        
                                        <!-- File Preview Area -->
                                        <div id="filePreview" class="file-preview mt-3" style="display: none;">
                                            <h6 class="mb-2">
                                                <i class="bx bx-file me-1"></i>File yang akan dikirim:
                                            </h6>
                                            <div id="fileList" class="file-list"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="privacy" required>
                                            <label class="form-check-label" for="privacy">
                                                Saya setuju bahwa informasi yang saya berikan akan digunakan untuk merespons permintaan saya dan sesuai dengan kebijakan privasi.
                                            </label>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                            <span class="btn-text">
                                                <i class="bx bx-send me-2"></i>Kirim Pesan
                                            </span>
                                            <span class="btn-loading d-none">
                                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                Mengirim...
                                            </span>
                                        </button>
                                        
                                        <p class="text-muted small mt-3 mb-0">
                                            <i class="bx bx-info-circle me-1"></i>
                                            <strong>Catatan:</strong> Untuk insiden keamanan yang memerlukan respons segera, 
                                            silakan pilih kategori "Pelaporan Insiden" atau hubungi kami langsung di 
                                            <a href="mailto:csirt@purwakartakab.go.id" class="text-primary">csirt@purwakartakab.go.id</a>
                                        </p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Response Time Information -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card-effect">
                        <div class="card-body p-4" style="background: rgba(13, 110, 253, 0.1); border-left: 4px solid #0d6efd;">
                            <h6 class="mb-3 text-primary">
                                <i class="bx bx-time me-2"></i>Waktu Respons
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>🚨 Pelaporan Insiden:</strong> 2-4 jam kerja</p>
                                    <p class="mb-0"><strong>📝 Permintaan Umum:</strong> 1-2 hari kerja</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>🕒 Jam Operasional:</strong> Senin-Jumat, 08:00-17:00 WIB</p>
                                    <p class="mb-0"><strong>⚡ Darurat:</strong> 24/7 untuk insiden kritis</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Contact Section -->

    <style>
        /* File Upload Styles */
        .file-upload-container {
            position: relative;
        }

        .file-preview {
            border: 2px dashed rgba(102, 126, 234, 0.3);
            border-radius: 15px;
            padding: 1rem;
            background: rgba(102, 126, 234, 0.05);
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.5rem;
            margin-bottom: 0.5rem;
            background: white;
            border-radius: 10px;
            border: 1px solid rgba(102, 126, 234, 0.2);
            transition: all 0.3s ease;
        }

        .file-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .file-info {
            display: flex;
            align-items: center;
            flex-grow: 1;
        }

        .file-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
            font-size: 14px;
            font-weight: bold;
        }

        .file-details h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .file-details small {
            color: #666;
            font-size: 12px;
        }

        .file-remove {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-remove:hover {
            background: #c82333;
            transform: scale(1.1);
        }

        /* File type colors */
        .file-icon.image { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
        .file-icon.pdf { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; }
        .file-icon.doc { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333; }
        .file-icon.archive { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333; }
        .file-icon.text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    </style>

    <!-- Contact Form JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File upload functionality
            const fileInput = document.getElementById('attachments');
            const filePreview = document.getElementById('filePreview');
            const fileList = document.getElementById('fileList');
            let selectedFiles = [];

            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    handleFiles(e.target.files);
                });
            }

            function handleFiles(files) {
                Array.from(files).forEach(file => {
                    if (selectedFiles.length >= 5) {
                        alert('Maksimal 5 file yang dapat diunggah');
                        return;
                    }

                    if (file.size > 10 * 1024 * 1024) {
                        alert(`File ${file.name} terlalu besar. Maksimal 10MB per file.`);
                        return;
                    }

                    selectedFiles.push(file);
                    addFileToPreview(file, selectedFiles.length - 1);
                });

                updateFileInput();
                togglePreview();
            }

            function addFileToPreview(file, index) {
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item';
                fileItem.setAttribute('data-index', index);

                const fileType = getFileType(file.name);
                const fileSize = formatFileSize(file.size);
                const fileIcon = getFileIcon(fileType);

                fileItem.innerHTML = `
                    <div class="file-info">
                        <div class="file-icon ${fileType}">${fileIcon}</div>
                        <div class="file-details">
                            <h6>${file.name}</h6>
                            <small>${fileSize} • ${fileType.toUpperCase()}</small>
                        </div>
                    </div>
                    <button type="button" class="file-remove" onclick="removeFile(${index})" title="Hapus file">
                        <i class="bx bx-x"></i>
                    </button>
                `;

                fileList.appendChild(fileItem);
            }

            window.removeFile = function(index) {
                selectedFiles.splice(index, 1);
                updateFileInput();
                refreshPreview();
                togglePreview();
            };

            function updateFileInput() {
                const dt = new DataTransfer();
                selectedFiles.forEach(file => dt.items.add(file));
                fileInput.files = dt.files;
            }

            function refreshPreview() {
                fileList.innerHTML = '';
                selectedFiles.forEach((file, index) => {
                    addFileToPreview(file, index);
                });
            }

            function togglePreview() {
                if (selectedFiles.length > 0) {
                    filePreview.style.display = 'block';
                } else {
                    filePreview.style.display = 'none';
                }
            }

            function getFileType(filename) {
                const ext = filename.split('.').pop().toLowerCase();
                if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) return 'image';
                if (['pdf'].includes(ext)) return 'pdf';
                if (['doc', 'docx'].includes(ext)) return 'doc';
                if (['zip'].includes(ext)) return 'archive';
                if (['txt'].includes(ext)) return 'text';
                return 'file';
            }

            function getFileIcon(type) {
                const icons = {
                    'image': '🖼️',
                    'pdf': '📄',
                    'doc': '📝',
                    'archive': '📦',
                    'text': '📃',
                    'file': '📁'
                };
                return icons[type] || icons['file'];
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Original form handling
            const contactForm = document.getElementById('contactForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.querySelector('.btn-text');
            const btnLoading = document.querySelector('.btn-loading');
            
            if (contactForm) {
                contactForm.addEventListener('submit', function() {
                    // Show loading state
                    submitBtn.disabled = true;
                    btnText.classList.add('d-none');
                    btnLoading.classList.remove('d-none');
                });
            }
            
            // Auto dismiss alerts after 5 seconds (exclude permanent alerts)
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Enhanced form validation
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const messageInput = document.getElementById('message');
            const subjectSelect = document.getElementById('subject');
            
            // Real-time validation feedback
            function validateField(field, validationFn, errorMessage) {
                field.addEventListener('blur', function() {
                    if (!validationFn(field.value)) {
                        field.classList.add('is-invalid');
                        let feedback = field.parentNode.querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            field.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = errorMessage;
                    } else {
                        field.classList.remove('is-invalid');
                        field.classList.add('is-valid');
                    }
                });
                
                field.addEventListener('input', function() {
                    if (field.classList.contains('is-invalid') && validationFn(field.value)) {
                        field.classList.remove('is-invalid');
                        field.classList.add('is-valid');
                    }
                });
            }
            
            // Validation rules
            if (nameInput) {
                validateField(nameInput, 
                    value => value.trim().length >= 2, 
                    'Nama minimal 2 karakter');
            }
            
            if (emailInput) {
                validateField(emailInput, 
                    value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value), 
                    'Format email tidak valid');
            }
            
            if (messageInput) {
                validateField(messageInput, 
                    value => value.trim().length >= 10, 
                    'Pesan minimal 10 karakter');
                
                // Character counter
                const charCounter = document.createElement('small');
                charCounter.className = 'text-muted';
                messageInput.parentNode.appendChild(charCounter);
                
                messageInput.addEventListener('input', function() {
                    const length = this.value.length;
                    charCounter.textContent = `${length} karakter`;
                    
                    if (length >= 10) {
                        charCounter.className = 'text-success';
                    } else {
                        charCounter.className = 'text-muted';
                    }
                });
            }
            
            // Subject change handler
            if (subjectSelect) {
                subjectSelect.addEventListener('change', function() {
                    const urgentNote = document.querySelector('.urgent-notice');
                    if (urgentNote) {
                        urgentNote.remove();
                    }
                    
                    if (this.value === 'Pelaporan Insiden') {
                        const notice = document.createElement('div');
                        notice.className = 'alert alert-warning urgent-notice mt-2';
                        notice.innerHTML = `
                            <i class="bx bx-error-alt me-2"></i>
                            <strong>Perhatian:</strong> Anda memilih kategori Pelaporan Insiden. 
                            Tim kami akan merespons dengan prioritas tinggi dalam 2-4 jam kerja.
                        `;
                        this.parentNode.appendChild(notice);
                    }
                });
            }
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/contact.blade.php ENDPATH**/ ?>