<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @foreach ($properties->take(1) as $property)
      <link rel="icon" href="{{ asset('storage/' . $property->image) }}">
    @endforeach   

    

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Core CSS -->
    <link rel="stylesheet" href="/css/style.css">
    <!-- Boxicons CSS -->
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <script nonce="{{ csp_nonce() }}" src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <style> 
      .hero {
        @foreach ($propertiez->take(1) as $property)
          background-image: url('{{ asset('storage/' . $property->image) }}');
        @endforeach
      }
      .pdfobject-container { 
        height: 100vh;
        border: 1rem solid rgba(0,0,0,.1);
      }
    </style>
    @foreach ($profils->take(1) as $profil)
      <title>{{ $profil->name }}</title>
    @endforeach
    

  </head>
  <body>
      @include('layouts.navbar')
      
      @includeWhen($includeHero, 'layouts.hero')

      <div class="m-0 p-0">
          @yield('container')
      </div>

      @include('layouts.footer')



    
    <!-- Bootstrap Bundle with Popper -->
    <script nonce="{{ csp_nonce() }}" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    
    <script nonce="{{ csp_nonce() }}" type="text/javascript">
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
