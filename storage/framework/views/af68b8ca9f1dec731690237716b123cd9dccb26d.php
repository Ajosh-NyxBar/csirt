

<?php $__env->startSection('container'); ?>
    <!-- Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                <i class="fas fa-cogs text-white"></i>
            </div>
            <div>
                <h1 class="h2 mb-0 text-primary fw-bold">Services Management</h1>
                <p class="text-muted mb-0">Manage your service offerings</p>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Services</li>
            </ol>
        </nav>
    </div>

    <!-- Success Alert -->
    <?php if(session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show col-lg-12 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Success!</strong> <?php echo e(session('success')); ?>

            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div> 
    <?php endif; ?>

    <!-- Action Bar -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <a href="/dashboard/services/create" class="btn btn-primary btn-lg shadow-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Create new service">
                <i class="fas fa-plus me-2"></i>Create New Service
            </a>
        </div>
        <div class="col-lg-6">
            <div class="d-flex justify-content-end align-items-center gap-3">
                <!-- Search Input -->
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" 
                           class="form-control border-start-0" 
                           id="serviceSearch" 
                           placeholder="Search services..."
                           autocomplete="off">
                </div>
                <span class="text-muted">
                    <i class="fas fa-list me-1"></i>
                    Total: <span class="fw-bold text-primary"><?php echo e($services->count()); ?></span>
                </span>
            </div>
        </div>
    </div>

    <!-- Services Table Card -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex align-items-center">
                <i class="fas fa-table text-primary me-2"></i>
                <h5 class="mb-0 fw-semibold">Services List</h5>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if($services->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" class="border-0 py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-hashtag text-muted me-2"></i>No
                                    </div>
                                </th>
                                <th scope="col" class="border-0 py-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-tag text-muted me-2"></i>Service Name
                                    </div>
                                </th>
                                <th scope="col" class="border-0 py-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-alt text-muted me-2"></i>Content Preview
                                    </div>
                                </th>
                                <th scope="col" class="border-0 py-3 text-center">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <i class="fas fa-tools text-muted me-2"></i>Actions
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="service-row">
                                    <td class="px-4 py-3">
                                        <span class="badge bg-light text-dark fs-6"><?php echo e($loop->iteration); ?></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-gradient rounded-circle p-2 me-3" style="width: 35px; height: 35px;">
                                                <i class="fas fa-cog text-white small"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold"><?php echo e($service->name); ?></h6>
                                                <small class="text-muted"><?php echo e($service->slug); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="content-preview">
                                            <?php echo e(Str::limit(strip_tags($service->content), 80)); ?>

                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="btn-group" role="group" aria-label="Service actions">
                                            <a href="/dashboard/services/<?php echo e($service->slug); ?>" 
                                               class="btn btn-sm btn-outline-info" 
                                               data-bs-toggle="tooltip" 
                                               data-bs-placement="top" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/dashboard/services/<?php echo e($service->slug); ?>/edit" 
                                               class="btn btn-sm btn-outline-warning" 
                                               data-bs-toggle="tooltip" 
                                               data-bs-placement="top" 
                                               title="Edit Service">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="/dashboard/services/<?php echo e($service->slug); ?>" 
                                                  method="post" 
                                                  class="d-inline"
                                                  onsubmit="return confirmDelete('<?php echo e($service->name); ?>')">
                                                <?php echo method_field('delete'); ?>
                                                <?php echo csrf_field(); ?>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        type="submit"
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top" 
                                                        title="Delete Service">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>    
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-cogs text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                    </div>
                    <h5 class="text-muted mb-2">No Services Found</h5>
                    <p class="text-muted mb-4">You haven't created any services yet. Start by creating your first service.</p>
                    <a href="/dashboard/services/create" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Your First Service
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .service-row {
            transition: all 0.3s ease;
        }
        .service-row:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
        }
        .content-preview {
            color: #6c757d;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        .btn-group .btn {
            transition: all 0.2s ease;
        }
        .btn-group .btn:hover {
            transform: translateY(-1px);
        }
        .card {
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            font-weight: bold;
        }
        .alert {
            border: none;
            border-radius: 10px;
        }
        .table thead th {
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>

    <!-- JavaScript -->
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // Confirm delete function
        function confirmDelete(serviceName) {
            return confirm(`Are you sure you want to delete the service "${serviceName}"? This action cannot be undone.`);
        }

        // Add loading state to buttons
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('form[onsubmit*="confirmDelete"] button');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (confirm(`Are you sure you want to delete this service? This action cannot be undone.`)) {
                        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        button.disabled = true;
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/services/index.blade.php ENDPATH**/ ?>