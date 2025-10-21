

<?php $__env->startSection('container'); ?>
    <!-- Posts Section -->
    <section class="py-5" style="margin-top: 6rem;">
        <div class="container">
            <!-- Header Section -->
            <div class="section-title text-center mb-5">
                <h1 class="display-4 fw-bold text-primary mb-4">
                    <i class="bx bx-news me-3"></i>
                    <?php echo e($title); ?>

                </h1>
                <p class="lead text-muted">
                    Dapatkan informasi terkini seputar keamanan siber, berita, dan panduan dari tim Purwakarta-CSIRT
                </p>
            </div>

            <!-- Search & Filter Section -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="search-wrapper">
                        <form action="/posts" method="GET">
                            <?php if(request('category')): ?>
                                <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
                            <?php endif; ?>
                            <?php if(request('author')): ?>
                                <input type="hidden" name="author" value="<?php echo e(request('author')); ?>">
                            <?php endif; ?>
                            
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-primary text-white border-0">
                                    <i class="bx bx-search"></i>
                                </span>
                                <input type="text" 
                                       class="form-control form-control-lg border-0" 
                                       placeholder="Cari berita, artikel, atau informasi..." 
                                       name="search" 
                                       value="<?php echo e(request('search')); ?>">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="bx bx-search me-2"></i>Cari
                                </button>
                            </div>
                        </form>
                        
                        <!-- Active Filters -->
                        <?php if(request('search') || request('category') || request('author')): ?>
                        <div class="active-filters mt-3">
                            <small class="text-muted me-2">Filter aktif:</small>
                            <?php if(request('search')): ?>
                                <span class="badge bg-light text-dark me-2">
                                    <i class="bx bx-search me-1"></i>
                                    "<?php echo e(request('search')); ?>"
                                    <a href="<?php echo e(request()->fullUrlWithQuery(['search' => null])); ?>" class="text-dark ms-1">×</a>
                                </span>
                            <?php endif; ?>
                            <?php if(request('category')): ?>
                                <span class="badge bg-success me-2">
                                    <i class="bx bx-category me-1"></i>
                                    Kategori
                                    <a href="<?php echo e(request()->fullUrlWithQuery(['category' => null])); ?>" class="text-white ms-1">×</a>
                                </span>
                            <?php endif; ?>
                            <?php if(request('author')): ?>
                                <span class="badge bg-info me-2">
                                    <i class="bx bx-user me-1"></i>
                                    Penulis
                                    <a href="<?php echo e(request()->fullUrlWithQuery(['author' => null])); ?>" class="text-white ms-1">×</a>
                                </span>
                            <?php endif; ?>
                            <a href="/posts" class="btn btn-outline-secondary btn-sm ms-2">
                                <i class="bx bx-x me-1"></i>Hapus Semua Filter
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if($posts->count()): ?>
                <!-- Featured Post -->
                <div class="featured-post mb-5">
                    <div class="card border-0 shadow-lg overflow-hidden">
                        <div class="row g-0">
                            <div class="col-lg-6">
                                <div class="featured-image position-relative">
                                    <img src="<?php echo e(asset('storage/' . $posts[0]->image)); ?>" 
                                         alt="<?php echo e($posts[0]->title); ?>" 
                                         class="featured-img">
                                    <div class="featured-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end">
                                        <div class="p-4">
                                            <span class="badge bg-danger px-3 py-2 fs-6">
                                                <i class="bx bx-star me-1"></i>Featured
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card-body p-4 p-lg-5 h-100 d-flex flex-column">
                                    <div class="post-meta mb-3">
                                        <a href="/posts?category=<?php echo e($posts[0]->category->slug); ?>" 
                                           class="badge bg-primary text-decoration-none px-3 py-2 me-2">
                                            <i class="bx bx-category me-1"></i>
                                            <?php echo e($posts[0]->category->name); ?>

                                        </a>
                                        <span class="text-muted">
                                            <i class="bx bx-calendar me-1"></i>
                                            <?php echo e($posts[0]->created_at->format('d M Y')); ?>

                                        </span>
                                    </div>
                                    
                                    <h2 class="card-title fw-bold mb-3">
                                        <a href="/posts/<?php echo e($posts[0]->slug); ?>" 
                                           class="text-decoration-none text-dark">
                                            <?php echo e($posts[0]->title); ?>

                                        </a>
                                    </h2>
                                    
                                    <p class="card-text text-muted mb-3 flex-grow-1">
                                        <?php echo e(Str::limit($posts[0]->excerpt, 150)); ?>

                                    </p>
                                    
                                    <div class="post-author mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="author-avatar me-2">
                                                <i class="bx bx-user-circle fs-4 text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted">Oleh</small>
                                                <a href="/posts?author=<?php echo e($posts[0]->author->username); ?>" 
                                                   class="text-decoration-none fw-semibold text-dark d-block">
                                                    <?php echo e($posts[0]->author->name); ?>

                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <a href="/posts/<?php echo e($posts[0]->slug); ?>" 
                                       class="btn btn-primary rounded-pill px-4">
                                        <i class="bx bx-right-arrow-alt me-2"></i>
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Posts Grid -->
                <div class="posts-grid">
                    <div class="row g-4">
                        <?php $__currentLoopData = $posts->skip(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100 border-0 shadow-sm post-card">
                                    <div class="card-img-wrapper">
                                        <img src="<?php echo e(asset('storage/' . $post->image)); ?>" 
                                             alt="<?php echo e($post->title); ?>" 
                                             class="post-img">
                                        <div class="category-badge position-absolute top-0 start-0 m-3">
                                            <a href="/posts?category=<?php echo e($post->category->slug); ?>" 
                                               class="badge bg-dark bg-opacity-75 text-decoration-none px-3 py-2">
                                                <?php echo e($post->category->name); ?>

                                            </a>
                                        </div>
                                        <div class="card-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                            <a href="/posts/<?php echo e($post->slug); ?>" 
                                               class="btn btn-light btn-lg rounded-circle">
                                                <i class="bx bx-right-arrow-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <div class="card-body p-4">
                                        <div class="post-meta mb-2">
                                            <small class="text-muted">
                                                <i class="bx bx-calendar me-1"></i>
                                                <?php echo e($post->created_at->format('d M Y')); ?>

                                                <span class="mx-2">•</span>
                                                <i class="bx bx-time me-1"></i>
                                                <?php echo e(ceil(str_word_count(strip_tags($post->body)) / 200)); ?> min baca
                                            </small>
                                        </div>
                                        
                                        <h5 class="card-title mb-3">
                                            <a href="/posts/<?php echo e($post->slug); ?>" 
                                               class="text-decoration-none text-dark">
                                                <?php echo e(Str::limit($post->title, 60)); ?>

                                            </a>
                                        </h5>
                                        
                                        <p class="card-text text-muted mb-3">
                                            <?php echo e(Str::limit($post->excerpt, 100)); ?>

                                        </p>
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="author-info">
                                                <small class="text-muted">
                                                    Oleh 
                                                    <a href="/posts?author=<?php echo e($post->author->username); ?>" 
                                                       class="text-decoration-none fw-semibold">
                                                        <?php echo e($post->author->name); ?>

                                                    </a>
                                                </small>
                                            </div>
                                            <a href="/posts/<?php echo e($post->slug); ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                Baca
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <!-- Pagination -->
                <?php if($posts->hasPages()): ?>
                <div class="pagination-wrapper mt-5">
                    <div class="d-flex justify-content-center">
                        <?php echo e($posts->links('pagination::bootstrap-4')); ?>

                    </div>
                </div>
                <?php endif; ?>

            <?php else: ?>
                <!-- Empty State -->
                <div class="empty-state text-center py-5">
                    <div class="empty-icon mb-4">
                        <i class="bx bx-news display-1 text-muted"></i>
                    </div>
                    <h3 class="text-muted mb-3">Tidak Ada Berita Ditemukan</h3>
                    <p class="text-muted mb-4">
                        <?php if(request('search')): ?>
                            Pencarian untuk "<strong><?php echo e(request('search')); ?></strong>" tidak ditemukan.
                        <?php else: ?>
                            Belum ada berita atau artikel yang dipublikasikan.
                        <?php endif; ?>
                    </p>
                    <?php if(request('search') || request('category') || request('author')): ?>
                        <a href="/posts" class="btn btn-primary rounded-pill px-4">
                            <i class="bx bx-refresh me-2"></i>
                            Lihat Semua Berita
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- End Posts Section -->

    <style>
        .section-title h1 {
            position: relative;
        }

        .section-title h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .search-wrapper {
            background: rgba(102, 126, 234, 0.05);
            padding: 2rem;
            border-radius: 20px;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .input-group {
            border-radius: 15px;
            overflow: hidden;
        }

        .featured-image {
            height: 350px;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }

        .featured-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 30%;
            display: block;
        }

        .featured-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .featured-post:hover .featured-overlay {
            opacity: 1;
        }

        .author-avatar {
            width: 35px;
            height: 35px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Card Container */
        .post-card {
            transition: all 0.3s ease;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden;
            border-radius: 12px !important;
            height: 100% !important;
        }

        /* Card Body */
        .post-card .card-body {
            flex: 1 !important;
            display: flex !important;
            flex-direction: column !important;
            padding: 1.5rem !important;
            margin: 0 !important;
        }

        .post-card .card-text {
            flex-grow: 1;
        }

        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
        }

        /* Card Image Wrapper - Fixed Height Container */
        .post-card .card-img-wrapper {
            position: relative !important;
            overflow: hidden !important;
            height: 200px !important;
            width: 100% !important;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 12px 12px 0 0 !important;
        }

        /* Card Image - Fill Container Completely */
        .post-card .card-img-wrapper .post-img {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            border-radius: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            display: block !important;
            transition: transform 0.3s ease;
        }

        .card-overlay {
            background: rgba(0,0,0,0.5);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .post-card:hover .card-overlay {
            opacity: 1;
        }

        .post-card:hover .card-img-wrapper .post-img {
            transform: scale(1.1);
        }

        .category-badge {
            z-index: 2;
        }

        .active-filters .badge a {
            text-decoration: none;
            font-weight: bold;
        }

        .active-filters .badge a:hover {
            opacity: 0.7;
        }

        .empty-icon {
            opacity: 0.5;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        @media (max-width: 768px) {
            .featured-post .row {
                flex-direction: column-reverse;
            }
            
            .search-wrapper {
                padding: 1.5rem;
            }
            
            .input-group .btn {
                white-space: nowrap;
            }
        }
    </style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/posts.blade.php ENDPATH**/ ?>