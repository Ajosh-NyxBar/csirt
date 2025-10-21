
    <!-- Hero Section -->
    <div class="hero vh-100 d-flex justify-content-center align-items-center" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 hero-content">
                    <div class="mb-4">
                        <span class="badge bg-primary fs-6 px-3 py-2 mb-3">
                            <i class="bx bx-shield-check me-2"></i>
                            Tim Tanggap Insiden Siber
                        </span>
                    </div>
                    
                    <h1 class="display-3 text-white fw-bold mb-4">
                        <span class="text-primary">PurwakartaKab-CSIRT</span>
                    </h1>
                    
                    <p class="text-white mb-4 lead fs-5" style="line-height: 1.6;">
                        Kabupaten Purwakarta – Computer Security Incident Response Team (CSIRT), disingkat <strong>PurwakartaKab-CSIRT</strong> merupakan CSIRT sektor Pemerintah Kabupaten Purwakarta yang ditetapkan oleh Bupati Purwakarta dalam <strong>Keputusan Bupati Purwakarta Nomor 491.05/Kep.438-Diskominfo/2022</strong> tentang Pembentukan Tim Tanggap Insiden Keamanan Komputer Pemerintah Kabupaten Purwakarta.
                    </p>
                    
                    <div class="hero-buttons mb-4">
                        <a href="/profil" class="btn btn-outline-light btn-lg me-3">
                            <i class="bx bx-info-circle me-2"></i>Read More
                        </a>
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg">
                            <i class="bx bx-building me-2"></i>Lapor Insiden
                        </a>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="row g-3 mt-4">
                        <div class="col-6 col-md-3">
                            <div class="hero-stat text-center">
                                <div class="stat-icon mb-2">
                                    <i class="bx bx-time-five text-primary"></i>
                                </div>
                                <h6 class="text-white mb-0">24/7</h6>
                                <small class="text-white-50">Response</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="hero-stat text-center">
                                <div class="stat-icon mb-2">
                                    <i class="bx bx-buildings text-success"></i>
                                </div>
                                <h6 class="text-white mb-0"><?php echo e(date('Y') - 2022 + 1); ?> Tahun</h6>
                                <small class="text-white-50">Pengalaman</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="hero-stat text-center">
                                <div class="stat-icon mb-2">
                                    <i class="bx bx-group text-warning"></i>
                                </div>
                                <h6 class="text-white mb-0">Seluruh</h6>
                                <small class="text-white-50">OPD</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="hero-stat text-center">
                                <div class="stat-icon mb-2">
                                    <i class="bx bx-shield-check text-info"></i>
                                </div>
                                <h6 class="text-white mb-0">100%</h6>
                                <small class="text-white-50">Secure</small>
                            </div>
                        </div>
                    </div>                
                </div>
                
                <div class="col-lg-4">
                    <div class="hero-visual text-center">
                        <!-- CSIRT Logo/Icon -->
                        <div class="hero-logo mb-4">
                            <div class="logo-container">
                                <i class="bx bx-shield-alt-2 display-1 text-white"></i>
                                <div class="shield-overlay">
                                    <i class="bx bx-check text-white"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Info Cards -->
                        <div class="hero-info-cards">
                            <div class="hero-info-card mb-3">
                                <div class="card-body text-start">
                                    <div class="d-flex align-items-center">
                                        <div class="info-icon me-3">
                                            <i class="bx bx-calendar text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white mb-1">Tahun Pembentukan</h6>
                                            <p class="text-white-50 mb-0">2022</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="hero-info-card mb-3">
                                <div class="card-body text-start">
                                    <div class="d-flex align-items-center">
                                        <div class="info-icon me-3">
                                            <i class="bx bx-map text-success"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white mb-1">Cakupan Area</h6>
                                            <p class="text-white-50 mb-0">Kabupaten Purwakarta</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="hero-info-card">
                                <div class="card-body text-start">
                                    <div class="d-flex align-items-center">
                                        <div class="info-icon me-3">
                                            <i class="bx bx-file-blank text-warning"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white mb-1">Dasar Hukum</h6>
                                            <p class="text-white-50 mb-0">Keputusan Bupati</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll indicator -->
        <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4">
            <a href="#blog" class="text-white text-decoration-none">
                <div class="d-flex flex-column align-items-center">
                    <small class="mb-2">Scroll Down</small>
                    <i class="bx bx-chevron-down bx-fade-down" style="font-size: 1.5rem;"></i>
                </div>
            </a>
        </div>
    </div>
    <!-- End Hero Section --><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/layouts/hero.blade.php ENDPATH**/ ?>