    <!-- Footer Section -->
    <footer class="sticky-footer" id="contact">
        <div class="footer-top">
          <div class="container">
            <div class="row gy-4">
              <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">
                  <i class="bx bx-category me-2"></i>Article Categories
                </h5>
                <div class="d-flex flex-column">
                  <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <a href="/posts?category=<?php echo e($category->slug); ?>" class="mb-2 text-decoration-none">
                        <i class="bx bx-chevron-right me-1"></i><?php echo e($category->name); ?>

                      </a>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
              </div>
              
              <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">
                  <i class="bx bx-news me-2"></i>Latest Articles
                </h5>
                <div class="d-flex flex-column">
                  <?php $__currentLoopData = $posts->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="/posts/<?php echo e($post->slug); ?>" class="mb-2 text-decoration-none">
                      <i class="bx bx-chevron-right me-1"></i><?php echo e(Str::limit($post->title, 40)); ?>

                    </a>   
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>              
              </div>
              
              <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">
                  <i class="bx bx-phone me-2"></i>Contact Info
                </h5>
                <?php $__currentLoopData = $footers->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="contact-info">
                    <div class="mb-3">
                      <i class="bx bx-map me-2"></i>
                      <span><?php echo e($footer->address); ?></span>
                    </div>
                    <div class="mb-3">
                      <i class="bx bx-envelope me-2"></i>
                      <a href="mailto:<?php echo e($footer->email); ?>" class="text-decoration-none"><?php echo e($footer->email); ?></a>
                    </div>
                    <div class="mb-3">
                      <i class="bx bx-phone-call me-2"></i>
                      <a href="tel:<?php echo e($footer->telephone); ?>" class="text-decoration-none"><?php echo e($footer->telephone); ?></a>
                    </div>
                    <?php $__currentLoopData = $keys->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <div class="mb-3">
                        <i class="bx bx-key me-2"></i>
                        <a href="<?php echo e('storage/' .  $key->path); ?>" class="text-decoration-none">Download PGP Key</a>
                      </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
              
              <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">
                  <i class="bx bx-map me-2"></i>Location
                </h5>
                <div class="map">
                  <?php $__currentLoopData = $footers->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php echo $footer->maps; ?>

                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="footer-bottom">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-md-6">
                <small class="text-white">
                  Copyright &copy; <?php echo e(date('Y')); ?> 
                  <?php $__currentLoopData = $profils->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="text-primary"><?php echo e($profil->name); ?></span>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  . All Rights Reserved
                </small>
              </div>
              <div class="col-md-6 text-md-end">
                <small class="text-white">
                  <i class="bx bx-shield-check me-1"></i>
                  Secured with modern encryption
                </small>
              </div>
            </div>
          </div>
        </div>
    </footer>
    <!-- End Footer Section -->
        </div>
    </footer>
    <!-- End Footer Section -->


    


<?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/layouts/footer.blade.php ENDPATH**/ ?>