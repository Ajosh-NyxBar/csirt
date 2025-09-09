@extends('layouts.main')

@section('container')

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
                                <i class="bx bx-file-blank me-2"></i>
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
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="card-body text-center">
                                    <div class="info-icon mb-3">
                                        <i class="bx bx-shield-check"></i>
                                    </div>
                                    <h6 class="fw-bold">Standar Compliance</h6>
                                    <p class="text-muted small mb-0">RFC2350 Standard</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="card-body text-center">
                                    <div class="info-icon mb-3">
                                        <i class="bx bx-calendar"></i>
                                    </div>
                                    <h6 class="fw-bold">Tahun Publikasi</h6>
                                    <p class="text-muted small mb-0">{{ date('Y') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="card-body text-center">
                                    <div class="info-icon mb-3">
                                        <i class="bx bx-download"></i>
                                    </div>
                                    <h6 class="fw-bold">Format Dokumen</h6>
                                    <p class="text-muted small mb-0">PDF Document</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Overview -->
                    <div class="document-overview mb-5">
                        <div class="card-effect">
                            <div class="card-body p-4">
                                <h4 class="mb-3">
                                    <i class="bx bx-info-circle text-primary me-2"></i>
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
                                            <li><i class="bx bx-check text-success"></i> Informasi Kontak dan Komunikasi</li>
                                            <li><i class="bx bx-check text-success"></i> Layanan yang Disediakan</li>
                                            <li><i class="bx bx-check text-success"></i> Prosedur Pelaporan Insiden</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="feature-list">
                                            <li><i class="bx bx-check text-success"></i> Kebijakan dan Prosedur</li>
                                            <li><i class="bx bx-check text-success"></i> Struktur Organisasi</li>
                                            <li><i class="bx bx-check text-success"></i> Jam Operasional dan Konstituen</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PDF Viewer Container -->
                    <div class="pdf-viewer-container">
                        <div class="pdf-header d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="bx bx-file-pdf text-danger me-2"></i>
                                RFC2350-Purwakarta-CSIRT-id.pdf
                            </h5>
                            <div class="pdf-actions">
                                <a href="{{ asset('RFC2350-Purwakarta-CSIRT-id.pdf') }}" 
                                   target="_blank" 
                                   class="btn btn-outline-primary btn-sm me-2">
                                    <i class="bx bx-expand me-1"></i>Full Screen
                                </a>
                                <a href="{{ asset('RFC2350-Purwakarta-CSIRT-id.pdf') }}" 
                                   download 
                                   class="btn btn-primary btn-sm">
                                    <i class="bx bx-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        
                        <div class="pdf-container">
                            <div class="loading-indicator" id="loadingIndicator">
                                <div class="spinner-border text-primary me-3" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <span>Loading RFC2350 Document...</span>
                            </div>
                            
                            <div id="pdfViewer" class="pdf-viewer" style="display: none;">
                                <embed src="{{ asset('RFC2350-Purwakarta-CSIRT-id.pdf') }}" 
                                       type="application/pdf" 
                                       width="100%" 
                                       height="800px"
                                       class="pdf-embed">
                            </div>
                            
                            <div id="pdfFallback" class="pdf-fallback text-center py-5" style="display: none;">
                                <i class="bx bx-file-pdf display-1 text-muted mb-3"></i>
                                <h5 class="mb-3">PDF Viewer Not Supported</h5>
                                <p class="text-muted mb-4">Your browser doesn't support embedded PDF viewing.</p>
                                <a href="{{ asset('RFC2350-Purwakarta-CSIRT-id.pdf') }}" 
                                   target="_blank" 
                                   class="btn btn-primary">
                                    <i class="bx bx-external-link me-2"></i>Open in New Tab
                                </a>
                            </div>
                        </div>
                    </div>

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
                                                <strong>Last Updated:</strong> {{ date('F Y') }}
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

<script nonce="{{ csp_nonce() }}">
document.addEventListener('DOMContentLoaded', function() {
    const loadingIndicator = document.getElementById('loadingIndicator');
    const pdfViewer = document.getElementById('pdfViewer');
    const pdfFallback = document.getElementById('pdfFallback');
    
    // Simulate loading delay
    setTimeout(() => {
        loadingIndicator.style.display = 'none';
        
        // Check if PDF can be displayed
        const embed = pdfViewer.querySelector('embed');
        if (embed) {
            pdfViewer.style.display = 'block';
            pdfViewer.style.opacity = '0';
            pdfViewer.style.transition = 'opacity 0.5s ease-in';
            
            setTimeout(() => {
                pdfViewer.style.opacity = '1';
            }, 100);
        } else {
            pdfFallback.style.display = 'block';
        }
    }, 2000);
    
    // Handle PDF load error
    const pdfEmbed = document.querySelector('.pdf-embed');
    if (pdfEmbed) {
        pdfEmbed.addEventListener('error', function() {
            pdfViewer.style.display = 'none';
            pdfFallback.style.display = 'block';
        });
    }
});
</script>

@endsection