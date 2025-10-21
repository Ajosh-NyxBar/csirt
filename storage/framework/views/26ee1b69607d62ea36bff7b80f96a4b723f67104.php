

<?php $__env->startSection('container'); ?>

<!-- RFC2350 Document Section -->
<section class="rfc-section" style="margin-top: 6rem; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-11 col-xl-10">
                <div class="rfc-container">
                    <!-- Header -->
                    <div class="rfc-header text-center mb-5">
                        <div class="mb-4">
                            <span class="badge bg-primary fs-6 px-3 py-2 mb-3">
                                <i class="bi bi-file-earmark-text me-2"></i>
                                RFC2350 Compliance Document
                            </span>
                        </div>
                        
                        <h1 class="display-5 fw-bold mb-3">
                            RFC2350 <span class="text-primary">PurwakartaKab-CSIRT</span>
                        </h1>
                        
                        <p class="lead text-muted mb-4">
                            Dokumen Standar RFC2350 untuk Computer Security Incident Response Team Pemerintah Kabupaten Purwakarta
                        </p>
                        
                        <div class="rfc-divider"></div>
                    </div>

                    <!-- Document Information Cards -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="card-body text-center">
                                    <div class="info-icon mb-3">
                                        <i class="bi bi-shield-check">🛡️</i>
                                    </div>
                                    <h6 class="fw-bold">Standar Compliance</h6>
                                    <p class="text-muted small mb-0">RFC2350 Standard</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="card-body text-center">
                                    <div class="info-icon mb-3">
                                        <i class="bi bi-files">📄</i>
                                    </div>
                                    <h6 class="fw-bold">Total Dokumen</h6>
                                    <p class="text-muted small mb-0">
                                        <?php
                                            $totalFiles = $files->count();
                                            if(file_exists(public_path('RFC2350-Purwakarta-CSIRT-id.pdf')) && !$files->where('name', 'RFC2350-Purwakarta-CSIRT-id.pdf')->count()) {
                                                $totalFiles++;
                                            }
                                        ?>
                                        <?php echo e($totalFiles); ?> File Tersedia
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="card-body text-center">
                                    <div class="info-icon mb-3">
                                        <i class="bi bi-calendar3">📅</i>
                                    </div>
                                    <h6 class="fw-bold">Update Terakhir</h6>
                                    <p class="text-muted small mb-0">
                                        <?php if($files->count() > 0): ?>
                                            <?php echo e($files->first()->created_at ? $files->first()->created_at->format('M Y') : date('M Y')); ?>

                                        <?php else: ?>
                                            <?php echo e(date('M Y')); ?>

                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="card-body text-center">
                                    <div class="info-icon mb-3">
                                        <i class="bi bi-download">⬇️</i>
                                    </div>
                                    <h6 class="fw-bold">Status Akses</h6>
                                    <p class="text-muted small mb-0">
                                        <?php if($files->count() > 0 || file_exists(public_path('RFC2350-Purwakarta-CSIRT-id.pdf'))): ?>
                                            <span class="text-success">Tersedia Publik</span>
                                        <?php else: ?>
                                            <span class="text-warning">Tidak Tersedia</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Overview -->
                    <div class="document-overview mb-5">
                        <div class="card-effect">
                            <div class="card-body p-4">
                                <h4 class="mb-3">
                                    <i class="bi bi-info-circle text-primary me-2"></i>
                                    Tentang Dokumen RFC2350
                                </h4>
                                <p class="mb-3">
                                    RFC2350 adalah standar yang mendefinisikan format dan isi dari dokumen yang menjelaskan 
                                    tentang Computer Security Incident Response Team (CSIRT). Dokumen ini menyediakan 
                                    informasi penting tentang:
                                </p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="feature-list">
                                            <li><i class="bi bi-check-circle text-success"></i> Informasi Kontak dan Komunikasi</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Layanan yang Disediakan</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Prosedur Pelaporan Insiden</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="feature-list">
                                            <li><i class="bi bi-check-circle text-success"></i> Kebijakan dan Prosedur</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Struktur Organisasi</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Jam Operasional dan Konstituen</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Files Section -->
                    <?php if($files->count() > 0 || file_exists(public_path('RFC2350-Purwakarta-CSIRT-id.pdf'))): ?>
                        <!-- Database Files -->
                        <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="pdf-viewer-container mb-5">
                            <div class="pdf-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <?php if(Str::endsWith($file->name, '.pdf')): ?>
                                        <i class="bi bi-file-earmark-pdf text-white me-2"></i>
                                    <?php elseif(Str::endsWith($file->name, ['.doc', '.docx'])): ?>
                                        <i class="bi bi-file-earmark-word text-white me-2"></i>
                                    <?php else: ?>
                                        <i class="bi bi-file-earmark-text text-white me-2"></i>
                                    <?php endif; ?>
                                    <?php echo e($file->name); ?>

                                </h5>
                                <div class="pdf-actions">
                                    <a href="<?php echo e(asset('storage/' . $file->path)); ?>" 
                                       target="_blank" 
                                       class="btn btn-light btn-sm me-2">
                                        <i class="bi bi-arrows-fullscreen me-1"></i>Full Screen
                                    </a>
                                    <a href="<?php echo e(asset('storage/' . $file->path)); ?>" 
                                       download 
                                       class="btn btn-outline-light btn-sm">
                                        <i class="bi bi-download me-1"></i>Download
                                    </a>
                                </div>
                            </div>
                            
                            <div class="pdf-container">
                                <div class="loading-indicator" id="loadingIndicator<?php echo e($loop->iteration); ?>">
                                    <div class="spinner-border text-primary me-3" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <span>Loading <?php echo e($file->name); ?>...</span>
                                </div>
                                
                                <?php if(Str::endsWith($file->name, '.pdf')): ?>
                                <div id="pdfViewer<?php echo e($loop->iteration); ?>" class="pdf-viewer" style="display: none;">
                                    <embed src="<?php echo e(asset('storage/' . $file->path)); ?>" 
                                           type="application/pdf" 
                                           width="100%" 
                                           height="800px"
                                           class="pdf-embed">
                                </div>
                                
                                <div id="pdfFallback<?php echo e($loop->iteration); ?>" class="pdf-fallback text-center py-5" style="display: none;">
                                    <i class="bi bi-file-earmark-pdf display-1 text-muted mb-3"></i>
                                    <h5 class="mb-3">PDF Viewer Not Supported</h5>
                                    <p class="text-muted mb-4">Your browser doesn't support embedded PDF viewing.</p>
                                    <a href="<?php echo e(asset('storage/' . $file->path)); ?>" 
                                       target="_blank" 
                                       class="btn btn-primary">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Open in New Tab
                                    </a>
                                </div>
                                <?php else: ?>
                                <div id="documentViewer<?php echo e($loop->iteration); ?>" class="document-viewer text-center py-5" style="display: none;">
                                    <i class="bi bi-file-earmark-text display-1 text-muted mb-3"></i>
                                    <h5 class="mb-3"><?php echo e($file->name); ?></h5>
                                    <p class="text-muted mb-4">This document type cannot be previewed inline.</p>
                                    <a href="<?php echo e(asset('storage/' . $file->path)); ?>" 
                                       target="_blank" 
                                       class="btn btn-primary me-2">
                                        <i class="bi bi-eye me-1"></i>View Document
                                    </a>
                                    <a href="<?php echo e(asset('storage/' . $file->path)); ?>" 
                                       download 
                                       class="btn btn-outline-primary">
                                        <i class="bi bi-download me-1"></i>Download
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <!-- Legacy/Manual File (if exists and not in database) -->
                        <?php if(file_exists(public_path('RFC2350-Purwakarta-CSIRT-id.pdf')) && !$files->where('name', 'RFC2350-Purwakarta-CSIRT-id.pdf')->count()): ?>
                        <div class="pdf-viewer-container mb-5">
                            <div class="pdf-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-file-earmark-pdf text-white me-2"></i>
                                    RFC2350-Purwakarta-CSIRT-id.pdf
                                    <span class="badge bg-warning text-dark ms-2 small">Legacy</span>
                                </h5>
                                <div class="pdf-actions">
                                    <a href="<?php echo e(asset('RFC2350-Purwakarta-CSIRT-id.pdf')); ?>" 
                                       target="_blank" 
                                       class="btn btn-light btn-sm me-2">
                                        <i class="bi bi-arrows-fullscreen me-1"></i>Full Screen
                                    </a>
                                    <a href="<?php echo e(asset('RFC2350-Purwakarta-CSIRT-id.pdf')); ?>" 
                                       download 
                                       class="btn btn-outline-light btn-sm">
                                        <i class="bi bi-download me-1"></i>Download
                                    </a>
                                </div>
                            </div>
                            
                            <div class="pdf-container">
                                <div class="loading-indicator" id="loadingIndicatorLegacy">
                                    <div class="spinner-border text-primary me-3" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <span>Loading RFC2350 Document (Legacy)...</span>
                                </div>
                                
                                <div id="pdfViewerLegacy" class="pdf-viewer" style="display: none;">
                                    <embed src="<?php echo e(asset('RFC2350-Purwakarta-CSIRT-id.pdf')); ?>" 
                                           type="application/pdf" 
                                           width="100%" 
                                           height="800px"
                                           class="pdf-embed">
                                </div>
                                
                                <div id="pdfFallbackLegacy" class="pdf-fallback text-center py-5" style="display: none;">
                                    <i class="bi bi-file-earmark-pdf display-1 text-muted mb-3"></i>
                                    <h5 class="mb-3">PDF Viewer Not Supported</h5>
                                    <p class="text-muted mb-4">Your browser doesn't support embedded PDF viewing.</p>
                                    <a href="<?php echo e(asset('RFC2350-Purwakarta-CSIRT-id.pdf')); ?>" 
                                       target="_blank" 
                                       class="btn btn-primary">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Open in New Tab
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- No Files Available -->
                        <div class="empty-state text-center py-5">
                            <div class="empty-icon mb-4">
                                <i class="bi bi-file-earmark-x display-1 text-muted"></i>
                            </div>
                            <h4 class="text-muted mb-3">Belum Ada Dokumen RFC2350</h4>
                            <p class="text-muted mb-4">
                                Dokumen RFC2350 belum tersedia. Silakan hubungi administrator untuk informasi lebih lanjut.
                            </p>
                            <div class="contact-info mt-4">
                                <p class="mb-2">
                                    <i class="bi bi-envelope me-2"></i>
                                    <strong>Email:</strong> csirt@purwakartakab.go.id
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-telephone me-2"></i>
                                    <strong>Hotline:</strong> 24/7 Response Team
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Additional Information -->
                    <div class="additional-info mt-5">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="card-effect h-100">
                                    <div class="card-body">
                                        <h5 class="mb-3">
                                            <i class="bx bx-phone text-primary me-2"></i>
                                            Kontak Darurat
                                        </h5>
                                        <p class="text-muted">Untuk pelaporan insiden keamanan siber yang mendesak:</p>
                                        <div class="contact-info">
                                            <p class="mb-2">
                                                <i class="bx bx-envelope me-2"></i>
                                                <strong>csirt@purwakartakab.go.id</strong>
                                            </p>
                                            <p class="mb-0">
                                                <i class="bx bx-time me-2"></i>
                                                24/7 Response Team
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="card-effect h-100">
                                    <div class="card-body">
                                        <h5 class="mb-3">
                                            <i class="bx bx-info-circle text-success me-2"></i>
                                            Informasi Dokumen
                                        </h5>
                                        <p class="text-muted">Dokumen ini mengikuti standar RFC2350 yang ditetapkan oleh IETF.</p>
                                        <div class="doc-meta">
                                            <p class="mb-2">
                                                <i class="bx bx-calendar me-2"></i>
                                                <strong>Last Updated:</strong> <?php echo e(date('F Y')); ?>

                                            </p>
                                            <p class="mb-0">
                                                <i class="bx bx-shield-check me-2"></i>
                                                <strong>Version:</strong> 1.0
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script nonce="<?php echo e(csp_nonce()); ?>">
document.addEventListener('DOMContentLoaded', function() {
    let fileCount = 0;
    
    <?php if($files->count() > 0): ?>
        <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(Str::endsWith($file->name, '.pdf')): ?>
                // Handle PDF viewer for file <?php echo e($loop->iteration); ?>

                const loadingIndicator<?php echo e($loop->iteration); ?> = document.getElementById('loadingIndicator<?php echo e($loop->iteration); ?>');
                const pdfViewer<?php echo e($loop->iteration); ?> = document.getElementById('pdfViewer<?php echo e($loop->iteration); ?>');
                const pdfFallback<?php echo e($loop->iteration); ?> = document.getElementById('pdfFallback<?php echo e($loop->iteration); ?>');
                
                if (loadingIndicator<?php echo e($loop->iteration); ?> && pdfViewer<?php echo e($loop->iteration); ?>) {
                    // Simulate loading delay
                    setTimeout(() => {
                        loadingIndicator<?php echo e($loop->iteration); ?>.style.display = 'none';
                        
                        // Check if PDF can be displayed
                        const embed<?php echo e($loop->iteration); ?> = pdfViewer<?php echo e($loop->iteration); ?>.querySelector('embed');
                        if (embed<?php echo e($loop->iteration); ?>) {
                            pdfViewer<?php echo e($loop->iteration); ?>.style.display = 'block';
                            pdfViewer<?php echo e($loop->iteration); ?>.style.opacity = '0';
                            pdfViewer<?php echo e($loop->iteration); ?>.style.transition = 'opacity 0.5s ease-in';
                            
                            setTimeout(() => {
                                pdfViewer<?php echo e($loop->iteration); ?>.style.opacity = '1';
                            }, 100);
                            
                            // Handle PDF load error
                            embed<?php echo e($loop->iteration); ?>.addEventListener('error', function() {
                                pdfViewer<?php echo e($loop->iteration); ?>.style.display = 'none';
                                if (pdfFallback<?php echo e($loop->iteration); ?>) {
                                    pdfFallback<?php echo e($loop->iteration); ?>.style.display = 'block';
                                }
                            });
                        } else if (pdfFallback<?php echo e($loop->iteration); ?>) {
                            pdfFallback<?php echo e($loop->iteration); ?>.style.display = 'block';
                        }
                    }, 1000 + (<?php echo e($loop->iteration); ?> * 500)); // Staggered loading
                }
                fileCount++;
            <?php else: ?>
                // Handle non-PDF documents for file <?php echo e($loop->iteration); ?>

                const loadingIndicator<?php echo e($loop->iteration); ?> = document.getElementById('loadingIndicator<?php echo e($loop->iteration); ?>');
                const documentViewer<?php echo e($loop->iteration); ?> = document.getElementById('documentViewer<?php echo e($loop->iteration); ?>');
                
                if (loadingIndicator<?php echo e($loop->iteration); ?> && documentViewer<?php echo e($loop->iteration); ?>) {
                    setTimeout(() => {
                        loadingIndicator<?php echo e($loop->iteration); ?>.style.display = 'none';
                        documentViewer<?php echo e($loop->iteration); ?>.style.display = 'block';
                        documentViewer<?php echo e($loop->iteration); ?>.style.opacity = '0';
                        documentViewer<?php echo e($loop->iteration); ?>.style.transition = 'opacity 0.5s ease-in';
                        
                        setTimeout(() => {
                            documentViewer<?php echo e($loop->iteration); ?>.style.opacity = '1';
                        }, 100);
                    }, 500 + (<?php echo e($loop->iteration); ?> * 300)); // Faster loading for non-PDF
                }
                fileCount++;
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    // Handle legacy PDF file
});
</script>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .pdf-viewer-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background: white;
    }
    
    .pdf-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        margin-bottom: 0 !important;
    }
    
    .pdf-header h5 {
        color: white !important;
        margin-bottom: 0;
    }
    
    .pdf-container {
        min-height: 600px;
        position: relative;
        background: #f8f9fa;
    }
    
    .loading-indicator {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        display: flex;
        align-items: center;
        font-weight: 500;
        color: #6c757d;
    }
    
    .pdf-viewer {
        border-radius: 0 0 15px 15px;
        overflow: hidden;
    }
    
    .pdf-embed {
        border: none;
        border-radius: 0 0 15px 15px;
    }
    
    .document-viewer {
        background: white;
        border-radius: 0 0 15px 15px;
        border: 2px dashed #dee2e6;
        margin: 2rem;
        padding: 3rem 2rem !important;
    }
    
    .empty-state {
        background: white;
        border-radius: 15px;
        padding: 3rem 2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .info-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .info-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white !important;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 24px;
        position: relative;
        z-index: 1;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .info-icon i {
        color: white !important;
        font-size: 24px !important;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 400;
        text-align: center;
    }
    
    .info-icon i::before {
        display: inline-block;
        font-family: "bootstrap-icons" !important;
        font-style: normal;
        font-weight: normal !important;
        font-variant: normal;
        text-transform: none;
        line-height: 1;
        vertical-align: -0.125em;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
    
    /* Emoji fallback styling */
    .info-icon i {
        font-family: "bootstrap-icons", "Apple Color Emoji", "Segoe UI Emoji", "Noto Color Emoji", sans-serif;
    }
    
    /* If Bootstrap Icons don't load, show emoji */
    .info-icon i:empty::after {
        content: attr(data-fallback);
        font-size: 24px;
    }
    
    /* Make sure Bootstrap Icons are loaded properly */
    @import  url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css');
    
    /* Fallback icons using Unicode if Bootstrap Icons fail to load */
    .info-icon i.bi-shield-check:before { content: "🛡️"; }
    .info-icon i.bi-files:before { content: "📄"; }
    .info-icon i.bi-calendar3:before { content: "📅"; }
    .info-icon i.bi-download:before { content: "⬇️"; }
    
    .card-effect {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .card-effect:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .rfc-divider {
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
        width: 100px;
        margin: 0 auto;
    }
    
    .feature-list {
        list-style: none;
        padding: 0;
    }
    
    .feature-list li {
        padding: 0.5rem 0;
        display: flex;
        align-items: center;
    }
    
    .feature-list li i {
        margin-right: 0.75rem;
        font-size: 1.1rem;
    }
    
    .contact-info p {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .contact-info i {
        width: 20px;
        text-align: center;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Bootstrap Icons loaded in styles section -->
<script nonce="<?php echo e(csp_nonce()); ?>">
// Ensure Bootstrap Icons are loaded
if (!document.querySelector('link[href*="bootstrap-icons"]')) {
    const link = document.createElement('link');
    link.href = 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css';
    link.rel = 'stylesheet';
    document.head.appendChild(link);
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/file.blade.php ENDPATH**/ ?>