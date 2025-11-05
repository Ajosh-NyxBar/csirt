

<?php $__env->startSection('container'); ?>
    <!-- Header Section with Enhanced Styling -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary mb-1">
                <i class="fas fa-users me-2"></i>User Management
            </h1>
            <p class="text-muted mb-0">Kelola pengguna dan hak akses sistem</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-download me-1"></i>Export
                </button>
            </div>
            <a href="/dashboard/users/create" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i>Add User
            </a>
        </div>
    </div>

    <!-- Success Alert with Enhanced Design -->
    <?php if(session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2 text-success"></i>
                <div>
                    <strong>Success!</strong> <?php echo e(session('success')); ?>

                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div> 
    <?php endif; ?>

    <!-- Error Alert with Enhanced Design -->
    <?php if(session()->has('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-2 text-danger"></i>
                <div>
                    <strong>Error!</strong> <?php echo e(session('error')); ?>

                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div> 
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-users text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-primary"><?php echo e($users->count()); ?></div>
                            <div class="text-muted small">Total Users</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-user-shield text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-success"><?php echo e($users->where('is_admin', true)->count()); ?></div>
                            <div class="text-muted small">Administrators</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-info"><?php echo e($users->where('is_admin', false)->count()); ?></div>
                            <div class="text-muted small">Regular Users</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-warning">Today</div>
                            <div class="text-muted small">Last Updated</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 pb-3">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="fw-bold mb-0">Users List</h5>
                    <p class="text-muted small mb-0">Manage user accounts and permissions</p>
                </div>
                <div class="col-auto">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 bg-light" placeholder="Search users..." id="searchUsers">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="usersTable">
                    <thead class="bg-light">
                        <tr>
                            <th scope="col" class="border-0 ps-4 py-3 fw-semibold text-muted">#</th>
                            <th scope="col" class="border-0 py-3 fw-semibold text-muted">
                                <i class="fas fa-user me-1"></i>Name
                            </th>
                            <th scope="col" class="border-0 py-3 fw-semibold text-muted">
                                <i class="fas fa-at me-1"></i>Username
                            </th>
                            <th scope="col" class="border-0 py-3 fw-semibold text-muted">
                                <i class="fas fa-envelope me-1"></i>Email
                            </th>
                            <th scope="col" class="border-0 py-3 fw-semibold text-muted">
                                <i class="fas fa-shield-alt me-1"></i>Role
                            </th>
                            <th scope="col" class="border-0 py-3 fw-semibold text-muted text-center">
                                <i class="fas fa-cog me-1"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="user-row">
                                <td class="ps-4 py-3 text-muted"><?php echo e($loop->iteration); ?></td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <span class="text-white fw-bold"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?php echo e($user->name); ?></div>
                                            <div class="text-muted small">Member since <?php echo e($user->created_at ? $user->created_at->format('M Y') : 'N/A'); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border"><?php echo e($user->username); ?></span>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-envelope text-muted me-2"></i>
                                        <span><?php echo e($user->email); ?></span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <?php if($user->is_admin): ?>
                                        <?php if($user->adminRole): ?>
                                            <span class="badge bg-gradient" style="background-color: <?php echo e($user->adminRole->color); ?>;">
                                                <i class="<?php echo e($user->adminRole->icon); ?> me-1"></i><?php echo e($user->adminRole->display_name); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-gradient">
                                                <i class="fas fa-user-shield me-1"></i>Administrator
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-gradient">
                                            <i class="fas fa-user me-1"></i>User
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="/dashboard/users/<?php echo e($user->username); ?>/edit">
                                                    <i class="fas fa-edit me-2 text-warning"></i>Edit User
                                                </a>
                                            </li>
                                            <?php if (! ($user->is_superadmin)): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="/dashboard/users/<?php echo e($user->username); ?>" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete user <?php echo e($user->name); ?>? This action cannot be undone!')">
                                                    <?php echo method_field('delete'); ?>
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-trash-alt me-2"></i>Delete User
                                                    </button>
                                                </form>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style nonce="<?php echo e(csp_nonce()); ?>">
        .avatar-sm {
            width: 40px;
            height: 40px;
            font-size: 0.875rem;
        }
        
        .user-row:hover {
            background-color: #f8f9fa;
        }
        
        .card {
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .table th {
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
        }
        
        .dropdown-toggle::after {
            display: none;
        }
    </style>

    <script nonce="<?php echo e(csp_nonce()); ?>">
        // Search functionality
        document.getElementById('searchUsers').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/users/index.blade.php ENDPATH**/ ?>