

<?php $__env->startSection('container'); ?>
    <!-- Latest Posts Section -->
    <section id="blog" class="bg-gray-50">
        <div class="container">
            <div class="section-title">
                <h2>Latest Articles</h2>
                <p>Discover the latest cybersecurity insights, threat analysis, and best practices from our CSIRT team.</p>
            </div>
        
        <?php if($posts->count()): ?>
            <div class="row g-4">
                <?php $__currentLoopData = $posts->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-md-6">
                        <article class="card-effect">
                            <div class="position-relative">
                                <span class="category-badge">
                                    <a href="/posts?category=<?php echo e($post->category->slug); ?>" class="text-white text-decoration-none">
                                        <?php echo e($post->category->name); ?>

                                    </a>
                                </span>
                                <img src="<?php echo e(asset('storage/' . $post->image)); ?>" alt="<?php echo e($post->category->name); ?>" class="card-img-top">
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="/posts/<?php echo e($post->slug); ?>" class="text-decoration-none"><?php echo e($post->title); ?></a>
                                </h5>
                                
                                <div class="mb-3">
                                    <small class="text-muted d-flex align-items-center">
                                        <i class="bx bx-user me-1"></i>
                                        <a href="/posts?author=<?php echo e($post->author->username); ?>" class="text-decoration-none me-3"><?php echo e($post->author->name); ?></a>
                                        <i class="bx bx-time me-1"></i>
                                        <span><?php echo e(date('F d, Y', strtotime($post->created_at))); ?></span>
                                    </small>
                                </div>
                                
                                <p class="card-text text-muted"><?php echo e($post->excerpt); ?></p>
                                
                                <a href="/posts/<?php echo e($post->slug); ?>" class="btn btn-primary btn-sm">
                                    Read More <i class="bx bx-right-arrow-alt ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="text-center mt-5">
                <a href="/posts" class="btn btn-outline-primary btn-lg">
                    View All Articles <i class="bx bx-collection ms-2"></i>
                </a>
            </div>

        <?php else: ?>
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bx bx-file display-1 text-muted"></i>
                </div>
                <h4 class="text-muted">No Articles Found</h4>
                <p class="text-muted">Check back later for the latest cybersecurity updates.</p>
            </div>
        <?php endif; ?>
        
        </div>
    </section>

    <!-- Services Preview Section -->
    <?php if($keys->count() > 0): ?>
    <section id="services-preview" class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Comprehensive cybersecurity services to protect your organization from digital threats.</p>
            </div>
            
            <div class="row g-4">
                <?php $__currentLoopData = $keys->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card-effect text-center h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-4">
                                <i class="bx bx-shield-check display-4 text-primary"></i>
                            </div>
                            <h5 class="card-title"><?php echo e($key->name); ?></h5>
                            <p class="card-text text-muted flex-grow-1"><?php echo e(Str::limit($key->description, 100)); ?></p>
                            <a href="/service" class="btn btn-outline-primary btn-sm mt-auto">
                                Learn More <i class="bx bx-right-arrow-alt ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Stats Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold">24/7</h3>
                        <p class="mb-0">Monitoring</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold"><?php echo e($posts->count()); ?>+</h3>
                        <p class="mb-0">Articles</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold"><?php echo e($files->count()); ?>+</h3>
                        <p class="mb-0">Resources</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold">100%</h3>
                        <p class="mb-0">Secure</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Latest Posts Section -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/home.blade.php ENDPATH**/ ?>