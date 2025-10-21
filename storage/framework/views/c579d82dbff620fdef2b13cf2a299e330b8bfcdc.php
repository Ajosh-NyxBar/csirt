

<?php $__env->startSection('container'); ?>

<!-- Login Section -->
<section class="login-section min-vh-100 d-flex align-items-center" style="margin-top: 0; padding-top: 6rem;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="login-card">
                    <!-- Header -->
                    <div class="login-header text-center mb-4">
                        <div class="login-logo mb-3">
                            <i class="bx bx-shield-alt-2 display-4 text-primary"></i>
                        </div>
                        <h2 class="h3 fw-bold text-dark mb-2">Login Admin</h2>
                        <p class="text-muted">PurwakartaKab-CSIRT Management Portal</p>
                    </div>

                    <!-- Alerts -->
                    <?php if(session()->has('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bx bx-check-circle me-2"></i>
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->has('loginError')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bx bx-error-circle me-2"></i>
                            <?php echo e(session('loginError')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Login Form -->
                    <form action="/login" method="post" class="login-form">
                        <?php echo csrf_field(); ?>
                        
                        <!-- Email Field -->
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">
                                <i class="bx bx-envelope me-2 text-primary"></i>Email Address
                            </label>
                            <div class="input-group">
                                <input type="email" 
                                       name="email" 
                                       class="form-control form-control-lg <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="email" 
                                       placeholder="admin@purwakartakab.go.id" 
                                       value="<?php echo e(old('email')); ?>" 
                                       autofocus 
                                       required>
                            </div>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block">
                                    <i class="bx bx-error-circle me-1"></i><?php echo e($message); ?>

                                </div> 
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">
                                <i class="bx bx-lock me-2 text-primary"></i>Password
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       name="password" 
                                       class="form-control form-control-lg" 
                                       autocomplete="off" 
                                       id="password" 
                                       placeholder="Enter your password" 
                                       required>
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                    <i class="bx bx-hide" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Show Password Checkbox -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="checkPassword">
                            <label class="form-check-label text-muted" for="checkPassword">
                                <i class="bx bx-show me-1"></i>Show Password
                            </label>
                        </div>

                        <!-- Captcha Section -->
                        <div class="form-group mb-3">
                            <label for="captcha" class="form-label">
                                <i class="bx bx-shield-check me-2 text-primary"></i>Security Verification
                            </label>
                            <div class="captcha-container mb-3">
                                <div class="captcha-image">
                                    <?php echo captcha_img(); ?>

                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="reload">
                                    <i class="bx bx-refresh"></i>
                                </button>
                            </div>
                            <input id="captcha" 
                                   type="text" 
                                   autocomplete="off" 
                                   class="form-control form-control-lg <?php $__errorArgs = ['captcha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   placeholder="Enter the captcha code" 
                                   name="captcha" 
                                   required>
                            <?php $__errorArgs = ['captcha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block">
                                    <i class="bx bx-error-circle me-1"></i>Please provide a valid captcha.
                                </div> 
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                  
                        <!-- Login Button -->
                        <button class="btn btn-primary btn-lg w-100 login-btn mb-4" type="submit">
                            <i class="bx bx-log-in me-2"></i>
                            <span class="btn-text">Login to Dashboard</span>
                            <div class="btn-loader d-none">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </button>

                        <!-- Additional Info -->
                        <div class="text-center">
                            <p class="text-muted small mb-0">
                                <i class="bx bx-info-circle me-1"></i>
                                Secure access to PurwakartaKab-CSIRT administrative panel
                            </p>
                        </div>
                    </form>
                </div>

                <!-- Security Notice -->
                <div class="security-notice text-center mt-4">
                    <div class="card border-0 bg-light">
                        <div class="card-body py-3">
                            <small class="text-muted d-flex align-items-center justify-content-center">
                                <i class="bx bx-shield-check text-success me-2"></i>
                                Your connection is secured with SSL encryption
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced JavaScript -->
<script nonce="<?php echo e(csp_nonce()); ?>" type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    // Show/Hide Password functionality
    const checkPassword = document.getElementById("checkPassword");
    const passwordField = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");
    const toggleIcon = document.getElementById("toggleIcon");

    // Checkbox toggle
    checkPassword.addEventListener("change", function() {
        if (this.checked) {
            passwordField.type = "text";
            toggleIcon.className = "bx bx-show";
        } else {
            passwordField.type = "password";
            toggleIcon.className = "bx bx-hide";
        }
    });

    // Button toggle
    togglePassword.addEventListener("click", function() {
        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleIcon.className = "bx bx-show";
            checkPassword.checked = true;
        } else {
            passwordField.type = "password";
            toggleIcon.className = "bx bx-hide";
            checkPassword.checked = false;
        }
    });

    // Captcha reload
    const reloadBtn = document.getElementById('reload');
    if (reloadBtn) {
        reloadBtn.addEventListener('click', function() {
            const captchaImg = document.querySelector('.captcha-image img');
            if (captchaImg) {
                captchaImg.src = '/captcha/default?' + Math.random();
            }
        });
    }

    // Form submission loading state
    const loginForm = document.querySelector('.login-form');
    const loginBtn = document.querySelector('.login-btn');
    const btnText = document.querySelector('.btn-text');
    const btnLoader = document.querySelector('.btn-loader');

    if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', function() {
            loginBtn.disabled = true;
            btnText.classList.add('d-none');
            btnLoader.classList.remove('d-none');
        });
    }
});
</script>

<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/login/index.blade.php ENDPATH**/ ?>