

<?php $__env->startSection('container'); ?>
    <!-- Enhanced Header Section -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item">
                        <a href="/dashboard/users" class="text-decoration-none">
                            <i class="fas fa-users me-1"></i>Users
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit User</li>
                </ol>
            </nav>
            <h1 class="h2 fw-bold text-primary mb-1">
                <i class="fas fa-user-edit me-2"></i>Edit User
            </h1>
            <p class="text-muted mb-0">Update user information and permissions</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/dashboard/users" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to Users
            </a>
        </div>
    </div>

    <div class="row">
        <!-- User Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="avatar-xl bg-primary bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                        <span class="text-white fw-bold fs-1"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                    </div>
                    <h5 class="fw-bold mb-1"><?php echo e($user->name); ?></h5>
                    <p class="text-muted mb-2"><?php echo e($user->email); ?></p>
                    <div class="mb-3">
                        <?php if($user->is_admin): ?>
                            <span class="badge bg-success bg-gradient px-3 py-2">
                                <i class="fas fa-user-shield me-1"></i>Administrator
                            </span>
                        <?php else: ?>
                            <span class="badge bg-secondary bg-gradient px-3 py-2">
                                <i class="fas fa-user me-1"></i>Regular User
                            </span>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="fw-bold text-primary"><?php echo e($user->username); ?></div>
                            <small class="text-muted">Username</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-success"><?php echo e($user->created_at ? $user->created_at->format('M Y') : 'N/A'); ?></div>
                            <small class="text-muted">Member Since</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-edit me-2 text-primary"></i>User Information
                    </h5>
                    <p class="text-muted small mb-0">Update user details and account settings</p>
                </div>
                <div class="card-body">
                    <form method="post" action="/dashboard/users/<?php echo e($user->username); ?>" class="needs-validation" novalidate>
                        <?php echo method_field('put'); ?>
                        <?php echo csrf_field(); ?>
                        
                        <!-- Name Field -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="fas fa-user me-2 text-muted"></i>Full Name
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control border-start-0 bg-light <?php $__errorArgs = ['name'];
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
                                       value="<?php echo e(old('name', $user->name)); ?>"
                                       placeholder="Enter full name">
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <!-- Username Field -->
                        <div class="mb-4">
                            <label for="username" class="form-label fw-semibold">
                                <i class="fas fa-at me-2 text-muted"></i>Username
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-at text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control border-start-0 bg-light <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="username" 
                                       name="username" 
                                       required 
                                       value="<?php echo e(old('username', $user->username)); ?>"
                                       placeholder="Enter username">
                                <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fas fa-envelope me-2 text-muted"></i>Email Address
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" 
                                       class="form-control border-start-0 bg-light <?php $__errorArgs = ['email'];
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
                                       value="<?php echo e(old('email', $user->email)); ?>"
                                       placeholder="Enter email address">
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="mb-4 <?php echo e($user->is_superadmin ? 'visually-hidden' : ''); ?>">
                            <label for="password" class="form-label fw-semibold">
                                <i class="fas fa-lock me-2 text-muted"></i>New Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-start-0 bg-light <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="password" 
                                       name="password" 
                                       autocomplete="off" 
                                       <?php echo e($user->is_superadmin ? 'disabled' : 'required'); ?>

                                       placeholder="Enter new password"
                                       aria-describedby="passwordHelpBlock">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                            <div id="passwordHelpBlock" class="form-text mt-2">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-info-circle me-2 text-primary mt-1"></i>
                                    <div>
                                        <strong>Password Requirements:</strong>
                                        <ul class="mb-0 mt-1">
                                            <li>Minimal 8 karakter</li>
                                            <li>Kombinasi huruf besar dan kecil</li>
                                            <li>Mengandung angka dan simbol</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Admin Checkbox -->
                        <div class="mb-4 <?php echo e($user->is_superadmin ? 'visually-hidden' : ''); ?>">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input <?php $__errorArgs = ['is_admin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                               type="checkbox" 
                                               role="switch"
                                               id="is_admin" 
                                               name="is_admin" 
                                               <?php echo e($user->is_admin ? 'checked' : ''); ?> 
                                               <?php echo e($user->is_superadmin ? 'disabled' : ''); ?>

                                               value="1">
                                        <label class="form-check-label fw-semibold" for="is_admin">
                                            <i class="fas fa-user-shield me-2 text-primary"></i>Administrator Privileges
                                        </label>
                                        <div class="form-text mt-1">
                                            Grant administrative access to this user
                                        </div>
                                    </div>
                                    <?php $__errorArgs = ['is_admin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                                        </div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    
                                    <!-- Admin Role Selection (only visible when admin is checked and not superadmin) -->
                                    <div class="mt-3" id="adminRoleSection">
                                        <label for="admin_role_id" class="form-label fw-semibold">
                                            <i class="fas fa-user-tag me-2 text-muted"></i>Admin Specialization
                                        </label>
                                        <select class="form-select <?php $__errorArgs = ['admin_role_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                id="admin_role_id" 
                                                name="admin_role_id">
                                            <option value="">Select Admin Role</option>
                                            <?php $__currentLoopData = $adminRoles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($role->id); ?>" 
                                                        <?php echo e($user->admin_role_id == $role->id ? 'selected' : ''); ?>

                                                        data-color="<?php echo e($role->color); ?>"
                                                        data-icon="<?php echo e($role->icon); ?>">
                                                    <?php echo e($role->display_name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <?php $__errorArgs = ['admin_role_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        <div class="form-text small">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Choose the specialization area for this admin to handle specific types of reports
                                        </div>
                                        
                                        <?php if($user->adminRole): ?>
                                        <div class="mt-2 p-2 rounded" style="background-color: <?php echo e($user->adminRole->color); ?>15; border-left: 3px solid <?php echo e($user->adminRole->color); ?>;">
                                            <small class="text-muted">
                                                <i class="<?php echo e($user->adminRole->icon); ?> me-1"></i>
                                                Current: <strong><?php echo e($user->adminRole->display_name); ?></strong>
                                                <br><?php echo e($user->adminRole->description); ?>

                                            </small>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Update User
                            </button>
                            <a href="/dashboard/users" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style nonce="<?php echo e(csp_nonce()); ?>">
        .avatar-xl {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
        
        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        
        .input-group:focus-within .input-group-text {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        
        .card {
            transition: all 0.3s ease;
        }
        
        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #0b5ed7 0%, #0a58ca 100%);
            transform: translateY(-1px);
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: ">";
        }
        
        .invalid-feedback {
            display: block;
        }
        
        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
        }
    </style>

    <script nonce="<?php echo e(csp_nonce()); ?>">
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        });

        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const helpBlock = document.getElementById('passwordHelpBlock');
            
            if (password.length > 0) {
                let strength = 0;
                let feedback = [];
                
                if (password.length >= 8) strength++;
                else feedback.push('Minimal 8 karakter');
                
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
                else feedback.push('Huruf besar dan kecil');
                
                if (/\d/.test(password)) strength++;
                else feedback.push('Angka');
                
                if (/[^A-Za-z0-9]/.test(password)) strength++;
                else feedback.push('Simbol');
                
                // Update visual feedback based on strength
                this.classList.remove('is-valid', 'is-invalid');
                if (strength >= 3) {
                    this.classList.add('is-valid');
                } else if (password.length > 0) {
                    this.classList.add('is-invalid');
                }
            }
        });

        // Smooth scroll to form errors
        const firstError = document.querySelector('.is-invalid');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        
        // Admin role section toggle
        const adminCheckbox = document.getElementById('is_admin');
        const adminRoleSection = document.getElementById('adminRoleSection');
        
        function toggleAdminRoleSection() {
            if (adminCheckbox.checked) {
                adminRoleSection.style.display = 'block';
            } else {
                adminRoleSection.style.display = 'none';
                document.getElementById('admin_role_id').value = '';
            }
        }
        
        if (adminCheckbox && adminRoleSection) {
            adminCheckbox.addEventListener('change', toggleAdminRoleSection);
            
            // Initial state
            toggleAdminRoleSection();
        }
    </script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/users/edit.blade.php ENDPATH**/ ?>