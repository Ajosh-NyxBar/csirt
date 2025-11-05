<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php $__currentLoopData = $properties->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <link rel="icon" href="<?php echo e(asset('storage/' . $property->image)); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   

    

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <!-- Boxicons CSS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Bootstrap Icons as fallback -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <style> 
      .hero {
        <?php $__currentLoopData = $propertiez->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          background-image: url('<?php echo e(asset('storage/' . $property->image)); ?>');
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      }
      .pdfobject-container { 
        height: 100vh;
        border: 1rem solid rgba(0,0,0,.1);
      }
      
      /* Fallback CSS untuk memastikan styling dasar */
      body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.6;
        color: #333;
      }
      
      .section-title {
        text-align: center;
        margin-bottom: 3rem;
      }
      
      .section-title h2 {
        color: #4a90e2;
        font-weight: 700;
        margin-bottom: 1rem;
        font-size: 2.5rem;
      }
      
      .section-title p {
        color: #666;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
      }
      
      .card-effect {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
        overflow: hidden;
      }
      
      .card-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
      }
      
      .profile-icon i {
        color: #4a90e2;
        font-size: 4rem;
        margin-bottom: 1rem;
      }
      
      .stat-item h4 {
        font-size: 2rem;
        font-weight: 700;
      }
      
      /* Responsive margins */
      section {
        padding: 5rem 0;
      }
      
      .loader-logo {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        animation: pulse 1.5s ease-in-out infinite;
      }
      
      @keyframes  pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.8; }
      }
      
      .loader-text {
        font-size: 1.2rem;
        font-weight: 600;
        margin-top: 15px;
        animation: fadeInOut 1.5s ease-in-out infinite;
      }
      
      @keyframes  fadeInOut {
        0%, 100% { opacity: 0.6; }
        50% { opacity: 1; }
      }
      
      /* Team Cards - Stacked & Expand on Hover */
      .team-cards-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 500px;
        padding: 3rem 2rem;
        position: relative;
        margin: 0 auto;
        max-width: 1400px;
      }
      
      .team-card {
        position: absolute;
        width: 280px;
        height: 420px;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        border: 2px solid #f0f0f0;
        overflow: hidden;
        /* Dynamic center positioning for any number of cards */
        left: 50%;
        /* Stacked state: offset 60px per card, centered */
        transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 60px));
        z-index: calc(10 - var(--card-index));
      }
      
      /* Hover state - expand and separate */
      .team-cards-container:hover .team-card {
        /* Expanded state: offset 280px per card, centered */
        transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 280px));
      }
      
      .team-card:hover {
        transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 280px)) scale(1.08) translateY(-20px) !important;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        border-color: #4a90e2;
        z-index: 100 !important;
      }
      
      /* Background Logo Layer - Samar di belakang */
      .team-card-bg {
        position: absolute;
        inset: 0;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.06;
        transition: opacity 0.4s ease;
        pointer-events: none;
      }
      
      .team-card-bg img {
        width: 80%;
        height: 80%;
        object-fit: contain;
        filter: blur(1px);
      }
      
      .team-card:hover .team-card-bg {
        opacity: 0.12;
      }
      
      /* Member Photo - Grayscale Effect */
      .team-card-image {
        position: relative;
        z-index: 2;
        overflow: hidden;
        height: 300px;
        padding: 1.5rem 1.5rem 0.5rem;
      }
      
      .team-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        border-radius: 15px;
        filter: grayscale(100%);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      }
      
      .team-card:hover .team-card-image img {
        filter: grayscale(0%);
        transform: scale(1.05);
      }
      
      /* Card Content */
      .team-card-content {
        position: relative;
        z-index: 2;
        padding: 1rem 1.5rem 1.5rem;
        text-align: center;
      }
      
      .team-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.3rem;
        transition: color 0.3s ease;
      }
      
      .team-card:hover .team-name {
        color: #4a90e2;
      }
      
      .team-position {
        font-size: 0.8rem;
        font-weight: 600;
        color: #4a90e2;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
        opacity: 0.8;
      }
      
      .team-description {
        font-size: 0.8rem;
        color: #6c757d;
        line-height: 1.4;
        margin-bottom: 0;
        opacity: 0;
        max-height: 0;
        transition: all 0.4s ease;
        overflow: hidden;
      }
      
      .team-card:hover .team-description {
        opacity: 1;
        max-height: 100px;
      }
      
      /* Responsive adjustments */
      @media (max-width: 1400px) {
        .team-card {
          width: 260px;
          height: 400px;
          transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 55px));
        }
        
        .team-cards-container:hover .team-card {
          transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 260px));
        }
        
        .team-card:hover {
          transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 260px)) scale(1.08) translateY(-20px) !important;
        }
        
        .team-card-image {
          height: 280px;
        }
      }
      
      @media (max-width: 1200px) {
        .team-card {
          width: 240px;
          height: 380px;
          transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 50px));
        }
        
        .team-cards-container:hover .team-card {
          transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 240px));
        }
        
        .team-card:hover {
          transform: translateX(calc(-50% + (var(--card-index) - 1.5) * 240px)) scale(1.08) translateY(-20px) !important;
        }
        
        .team-card-image {
          height: 260px;
        }
      }
      
      @media (max-width: 991px) {
        .team-cards-container {
          flex-direction: column;
          min-height: auto;
          padding: 2rem 1rem;
        }
        
        .team-card {
          position: relative;
          width: 100%;
          max-width: 320px;
          height: 400px;
          margin: 0 auto 2rem;
          left: 0;
          transform: none !important;
        }
        
        .team-cards-container:hover .team-card {
          transform: none !important;
        }
        
        .team-card:hover {
          transform: scale(1.03) translateY(-10px) !important;
        }
        
        .team-card-image {
          height: 280px;
        }
        
        .team-description {
          opacity: 1;
          max-height: 100px;
        }
      }
      
      @media (max-width: 576px) {
        .team-card {
          max-width: 280px;
          height: 380px;
        }
        
        .team-card-image {
          height: 260px;
        }
      }
    </style>
    <?php $__currentLoopData = $profils->take(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <title><?php echo e($profil->name); ?></title>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    

  </head>
  <body>
      
      <?php echo $__env->make('layouts.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      
      <?php echo $__env->renderWhen($includeHero, 'layouts.hero', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

      <div class="m-0 p-0">
          <?php echo $__env->yieldContent('container'); ?>
      </div>

      <?php echo $__env->make('layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>



    
    <!-- Bootstrap Bundle with Popper -->
    <script nonce="<?php echo e(csp_nonce()); ?>" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    
    <script nonce="<?php echo e(csp_nonce()); ?>" type="text/javascript">
      // Modern Navbar Scroll Effect
      const navbar = document.querySelector('.navbar');
      
      window.addEventListener('scroll', function(){
          if(window.pageYOffset > 50){
              navbar.classList.add('scrolled');
          } else {
              navbar.classList.remove('scrolled');
          }
      });

      // Smooth scroll for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
          anchor.addEventListener('click', function (e) {
              e.preventDefault();
              const target = document.querySelector(this.getAttribute('href'));
              if (target) {
                  target.scrollIntoView({
                      behavior: 'smooth',
                      block: 'start'
                  });
              }
          });
      });

      // Card hover effects
      document.addEventListener('DOMContentLoaded', function() {
          const cards = document.querySelectorAll('.card-effect');
          
          cards.forEach(card => {
              card.addEventListener('mouseenter', function() {
                  this.style.transform = 'translateY(-8px)';
              });
              
              card.addEventListener('mouseleave', function() {
                  this.style.transform = 'translateY(0)';
              });
          });
      });

      // Captcha reload functionality
      $('#reload').click(function () {
        $.ajax({
            type: 'GET',
            url: '/login/reload-captcha',
            success: function (data) {
                $(".captcha span").html(data.captcha);
            }
        });
      });
    </script>
    
    <!-- AOS Animation Script -->
    <script nonce="<?php echo e(csp_nonce()); ?>" src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script nonce="<?php echo e(csp_nonce()); ?>">
      // Initialize AOS
      AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        offset: 100
      });
    </script>
  </body>
</html>
<?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/layouts/main.blade.php ENDPATH**/ ?>