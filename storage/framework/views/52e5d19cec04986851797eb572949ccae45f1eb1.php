<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="/">
          <?php $__currentLoopData = $properties->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <img class="logo me-2" src="<?php echo e(asset('storage/' . $property->image)); ?>" alt="<?php echo e($property->property); ?>">
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>    
          <?php $__currentLoopData = $profils->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="fw-bold text-dark"><?php echo e(explode(' ', $profil->name)[0]); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('/') ? 'active' : ''); ?>" href="/">
              <i class="bx bx-home me-1"></i>Beranda
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('profil') ? 'active' : ''); ?>" href="/profil">
              <i class="bx bx-user me-1"></i>Profil
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('posts') ? 'active' : ''); ?>" href="/posts">
              <i class="bx bx-news me-1"></i>Artikel
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('file') ? 'active' : ''); ?>" href="/file">
              <i class="bx bx-file me-1"></i>RFC2350
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('service') ? 'active' : ''); ?>" href="/service">
              <i class="bx bx-cog me-1"></i>Layanan
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('guidance') ? 'active' : ''); ?>" href="/guidance">
              <i class="bx bx-book me-1"></i>Panduan
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('csirt-login') ? 'active' : ''); ?>" href="<?php echo e(route('login')); ?>">
              <i class="bx bx-log-in me-1"></i>Login
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('contact') ? 'active' : ''); ?>" href="/contact">
              <i class="bx bx-phone me-1"></i>Kontak
            </a>
          </li>
        </ul>
      </div>
    </div>
</nav>
<!-- End Navigation Bar --><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>