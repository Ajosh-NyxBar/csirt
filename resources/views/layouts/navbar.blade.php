<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="/">
          @foreach ($properties->take(1) as $property)
            <img class="logo me-2" src="{{ asset('storage/' . $property->image) }}" alt="{{ $property->property }}">
          @endforeach    
          @foreach ($profils->take(1) as $profil)
            <span class="fw-bold text-dark">{{ explode(' ', $profil->name)[0] }}</span>
          @endforeach
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">
              <i class="bx bx-home me-1"></i>Beranda
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('profil') ? 'active' : '' }}" href="/profil">
              <i class="bx bx-user me-1"></i>Profil
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('posts') ? 'active' : '' }}" href="/posts">
              <i class="bx bx-news me-1"></i>Artikel
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('file') ? 'active' : '' }}" href="/file">
              <i class="bx bx-file me-1"></i>RFC2350
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('service') ? 'active' : '' }}" href="/service">
              <i class="bx bx-cog me-1"></i>Layanan
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('guidance') ? 'active' : '' }}" href="/guidance">
              <i class="bx bx-book me-1"></i>Panduan
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('report-incident') ? 'active' : '' }}" href="{{ route('public.tickets.create') }}">
              <i class="bx bx-error-alt me-1"></i>Lapor Insiden
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('track-ticket') ? 'active' : '' }}" href="{{ route('public.tickets.track') }}">
              <i class="bx bx-search me-1"></i>Lacak Tiket
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="/contact">
              <i class="bx bx-phone me-1"></i>Kontak
            </a>
          </li>
        </ul>
      </div>
    </div>
</nav>
<!-- End Navigation Bar -->