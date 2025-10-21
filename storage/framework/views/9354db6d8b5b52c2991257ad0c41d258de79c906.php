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

      // Loading animation
      window.addEventListener('load', function() {
          document.body.classList.add('loaded');
      });
    </script>
  </body>
</html>
<?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/layouts/main.blade.php ENDPATH**/ ?>