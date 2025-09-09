@extends('layouts.main')

@section('container')
    <!-- Latest Posts Section -->
    <section id="blog" class="bg-gray-50">
        <div class="container">
            <div class="section-title">
                <h2>Latest Articles</h2>
                <p>Discover the latest cybersecurity insights, threat analysis, and best practices from our CSIRT team.</p>
            </div>
        
        @if ($posts->count())
            <div class="row g-4">
                @foreach ($posts->take(6) as $post)
                    <div class="col-lg-4 col-md-6">
                        <article class="card-effect">
                            <div class="position-relative">
                                <span class="category-badge">
                                    <a href="/posts?category={{ $post->category->slug }}" class="text-white text-decoration-none">
                                        {{ $post->category->name }}
                                    </a>
                                </span>
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->category->name }}" class="card-img-top">
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="/posts/{{ $post->slug }}" class="text-decoration-none">{{ $post->title }}</a>
                                </h5>
                                
                                <div class="mb-3">
                                    <small class="text-muted d-flex align-items-center">
                                        <i class="bx bx-user me-1"></i>
                                        <a href="/posts?author={{ $post->author->username }}" class="text-decoration-none me-3">{{ $post->author->name }}</a>
                                        <i class="bx bx-time me-1"></i>
                                        <span>{{ date('F d, Y', strtotime($post->created_at)) }}</span>
                                    </small>
                                </div>
                                
                                <p class="card-text text-muted">{{ $post->excerpt }}</p>
                                
                                <a href="/posts/{{ $post->slug }}" class="btn btn-primary btn-sm">
                                    Read More <i class="bx bx-right-arrow-alt ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="/posts" class="btn btn-outline-primary btn-lg">
                    View All Articles <i class="bx bx-collection ms-2"></i>
                </a>
            </div>

        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bx bx-file display-1 text-muted"></i>
                </div>
                <h4 class="text-muted">No Articles Found</h4>
                <p class="text-muted">Check back later for the latest cybersecurity updates.</p>
            </div>
        @endif
        
        </div>
    </section>

    <!-- Services Preview Section -->
    @if($keys->count() > 0)
    <section id="services-preview" class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Comprehensive cybersecurity services to protect your organization from digital threats.</p>
            </div>
            
            <div class="row g-4">
                @foreach($keys->take(3) as $key)
                <div class="col-lg-4 col-md-6">
                    <div class="card-effect text-center h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-4">
                                <i class="bx bx-shield-check display-4 text-primary"></i>
                            </div>
                            <h5 class="card-title">{{ $key->name }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ Str::limit($key->description, 100) }}</p>
                            <a href="/service" class="btn btn-outline-primary btn-sm mt-auto">
                                Learn More <i class="bx bx-right-arrow-alt ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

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
                        <h3 class="display-4 fw-bold">{{ $posts->count() }}+</h3>
                        <p class="mb-0">Articles</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-item">
                        <h3 class="display-4 fw-bold">{{ $files->count() }}+</h3>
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
@endsection