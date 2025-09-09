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
                  @foreach ($categories as $category)
                      <a href="/posts?category={{ $category->slug }}" class="mb-2 text-decoration-none">
                        <i class="bx bx-chevron-right me-1"></i>{{ $category->name }}
                      </a>
                  @endforeach
                </div>
              </div>
              
              <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">
                  <i class="bx bx-news me-2"></i>Latest Articles
                </h5>
                <div class="d-flex flex-column">
                  @foreach ($posts->take(4) as $post)
                    <a href="/posts/{{ $post->slug }}" class="mb-2 text-decoration-none">
                      <i class="bx bx-chevron-right me-1"></i>{{ Str::limit($post->title, 40) }}
                    </a>   
                  @endforeach
                </div>              
              </div>
              
              <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">
                  <i class="bx bx-phone me-2"></i>Contact Info
                </h5>
                @foreach ($footers->take(1) as $footer)
                  <div class="contact-info">
                    <div class="mb-3">
                      <i class="bx bx-map me-2"></i>
                      <span>{{ $footer->address }}</span>
                    </div>
                    <div class="mb-3">
                      <i class="bx bx-envelope me-2"></i>
                      <a href="mailto:{{ $footer->email }}" class="text-decoration-none">{{ $footer->email }}</a>
                    </div>
                    <div class="mb-3">
                      <i class="bx bx-phone-call me-2"></i>
                      <a href="tel:{{ $footer->telephone }}" class="text-decoration-none">{{ $footer->telephone }}</a>
                    </div>
                    @foreach ($keys->take(1) as $key)
                      <div class="mb-3">
                        <i class="bx bx-key me-2"></i>
                        <a href="{{'storage/' .  $key->path }}" class="text-decoration-none">Download PGP Key</a>
                      </div>
                    @endforeach
                  </div>
                @endforeach
              </div>
              
              <div class="col-lg-3 col-md-6">
                <h5 class="text-white mb-3">
                  <i class="bx bx-map me-2"></i>Location
                </h5>
                <div class="map">
                  @foreach ($footers->take(1) as $footer)
                      {!! $footer->maps !!}
                  @endforeach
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
                  Copyright &copy; {{ date('Y') }} 
                  @foreach ($profils->take(1) as $profil)
                    <span class="text-primary">{{ $profil->name }}</span>
                  @endforeach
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


    


