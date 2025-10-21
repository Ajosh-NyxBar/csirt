<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky">
        <!-- Logo/Brand Section -->
        <div class="sidebar-brand text-center py-4 border-bottom">
            <?php $__currentLoopData = $properties->where('property', 'Logo')->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <img src="<?php echo e(asset('storage/' . $property->image)); ?>" alt="Logo" class="sidebar-logo mb-2" style="width: 40px; height: 40px; object-fit: contain;">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <h6 class="sidebar-brand-text mb-0 fw-bold text-primary">CSIRT Dashboard</h6>
            <small class="text-muted"><?php echo e(auth()->user()->name); ?></small>
        </div>

        <!-- Navigation Menu -->
        <div class="sidebar-content">
            <!-- Main Navigation -->
            <div class="nav-section">
                <ul class="nav flex-column nav-pills">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(Request::is('dashboard') ? 'active' : ''); ?>" href="/dashboard">
                            <i class="fas fa-tachometer-alt nav-icon"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(Request::is('dashboard/posts*') ? 'active' : ''); ?>" href="/dashboard/posts">
                            <i class="fas fa-edit nav-icon"></i>
                            <span class="nav-text">My Posts</span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Dinas Reports Section (Always Visible) -->
            <div class="nav-section mt-4">
                <h6 class="nav-section-title">
                    <i class="fas fa-building me-2"></i>
                    Laporan Dinas
                </h6>
                <ul class="nav flex-column nav-pills">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(Request::is('dashboard/dinas-reports*') ? 'active' : ''); ?>" href="/dashboard/dinas-reports">
                            <i class="fas fa-file-alt nav-icon text-primary"></i>
                            <span class="nav-text">Kelola Laporan</span>
                            <?php
                                if (auth()->user()->is_superadmin) {
                                    // Superadmin can see all reports
                                    $userReportsCount = \App\Models\DinasReport::count();
                                } elseif (auth()->user()->is_admin && auth()->user()->adminRole) {
                                    // Admin can only see reports matching their specialization
                                    $userReportsCount = \App\Models\DinasReport::where('field_type', auth()->user()->adminRole->name)->count();
                                } elseif (auth()->user()->is_admin) {
                                    // Admin without specific role can see all reports
                                    $userReportsCount = \App\Models\DinasReport::count();
                                } else {
                                    // Regular users can only see their own reports
                                    $userReportsCount = \App\Models\DinasReport::where('user_id', auth()->id())->count();
                                }
                            ?>
                            <?php if($userReportsCount > 0): ?>
                                <span class="badge bg-primary rounded-pill ms-auto"><?php echo e($userReportsCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                <!-- Content Management Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-cogs me-2"></i>
                        Content Management
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/categories*') ? 'active' : ''); ?>" href="/dashboard/categories">
                                <i class="fas fa-tags nav-icon"></i>
                                <span class="nav-text">Post Categories</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/footers*') ? 'active' : ''); ?>" href="/dashboard/footers">
                                <i class="fas fa-window-maximize nav-icon"></i>
                                <span class="nav-text">Footer Content</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- System Configuration Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-wrench me-2"></i>
                        System Configuration
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/profils*') ? 'active' : ''); ?>" href="/dashboard/profils">
                                <i class="fas fa-building nav-icon"></i>
                                <span class="nav-text">Organization Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/properties*') ? 'active' : ''); ?>" href="/dashboard/properties">
                                <i class="fas fa-image nav-icon"></i>
                                <span class="nav-text">Image Properties</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/services*') ? 'active' : ''); ?>" href="/dashboard/services">
                                <i class="fas fa-concierge-bell nav-icon"></i>
                                <span class="nav-text">Services</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/keys*') ? 'active' : ''); ?>" href="/dashboard/keys">
                                <i class="fas fa-key nav-icon"></i>
                                <span class="nav-text">PGP Keys</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Documents & Files Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-folder me-2"></i>
                        Documents & Files
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/files*') ? 'active' : ''); ?>" href="/dashboard/files">
                                <i class="fas fa-file-pdf nav-icon"></i>
                                <span class="nav-text">RFC2350 Files</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/guidances*') ? 'active' : ''); ?>" href="/dashboard/guidances">
                                <i class="fas fa-book-open nav-icon"></i>
                                <span class="nav-text">Guidance Documents</span>
                            </a>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('superadmin')): ?>
                <!-- Super Admin Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-crown me-2 text-warning"></i>
                        Super Admin
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(Request::is('dashboard/users*') ? 'active' : ''); ?>" href="/dashboard/users">
                                <i class="fas fa-users nav-icon"></i>
                                <span class="nav-text">User Management</span>
                            </a>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/layouts/sidebar.blade.php ENDPATH**/ ?>