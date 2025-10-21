

<?php $__env->startSection('container'); ?>
    <!-- Post Detail Section -->
    <section class="py-5" style="margin-top: 6rem;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/" class="text-decoration-none">
                                    <i class="bx bx-home-alt me-1"></i>Home
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="/posts" class="text-decoration-none">
                                    <i class="bx bx-news me-1"></i>Berita & Informasi
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo e(Str::limit($post->title, 30)); ?></li>
                        </ol>
                    </nav>

                    <!-- Post Header -->
                    <div class="post-header mb-5">
                        <h1 class="display-5 fw-bold text-dark mb-4 lh-base"><?php echo e($post->title); ?></h1>
                        
                        <!-- Post Meta -->
                        <div class="post-meta mb-4">
                            <div class="row g-3">
                                <div class="col-auto">
                                    <div class="d-flex align-items-center">
                                        <div class="author-avatar me-2">
                                            <i class="bx bx-user-circle fs-3 text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Penulis</small>
                                            <a href="/posts?author=<?php echo e($post->author->username); ?>" 
                                               class="text-decoration-none fw-semibold text-dark">
                                                <?php echo e($post->author->name); ?>

                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="d-flex align-items-center">
                                        <i class="bx bx-category fs-4 text-success me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Kategori</small>
                                            <a href="/posts?category=<?php echo e($post->category->slug); ?>" 
                                               class="badge bg-success text-decoration-none px-3 py-2">
                                                <?php echo e($post->category->name); ?>

                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="d-flex align-items-center">
                                        <i class="bx bx-calendar fs-4 text-warning me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Tanggal</small>
                                            <span class="fw-semibold text-dark">
                                                <?php echo e($post->created_at->format('d M Y')); ?>

                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="d-flex align-items-center">
                                        <i class="bx bx-time fs-4 text-info me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Waktu Baca</small>
                                            <span class="fw-semibold text-dark">
                                                <?php echo e(ceil(str_word_count(strip_tags($post->body)) / 200)); ?> min
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Featured Image -->
                        <?php if($post->image): ?>
                        <div class="post-image mb-5">
                            <div class="image-container position-relative overflow-hidden rounded-3 shadow-lg">
                                <img src="<?php echo e(asset('storage/' . $post->image)); ?>" 
                                     alt="<?php echo e($post->title); ?>" 
                                     class="img-fluid w-100"
                                     style="height: 400px; width: 100%; object-fit: cover;">
                                <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end">
                                    <div class="p-3">
                                        <span class="badge bg-dark bg-opacity-75 px-3 py-2">
                                            <i class="bx bx-image me-1"></i>
                                            <?php echo e($post->category->name); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Post Content -->
                    <div class="post-content">
                        <div class="content-wrapper">
                            <article class="prose prose-lg">
                                <?php echo $post->body; ?>

                            </article>
                        </div>
                    </div>

                    <!-- Post Footer -->
                    <div class="post-footer mt-5 pt-4 border-top">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="bx bx-share-alt fs-4 text-primary me-2"></i>
                                    <span class="fw-semibold">Bagikan artikel ini:</span>
                                </div>
                                <div class="share-buttons mt-2">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(request()->fullUrl())); ?>" 
                                       target="_blank" 
                                       class="btn btn-outline-primary btn-sm me-2">
                                        <i class="bx bxl-facebook me-1"></i>Facebook
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(request()->fullUrl())); ?>&text=<?php echo e(urlencode($post->title)); ?>" 
                                       target="_blank" 
                                       class="btn btn-outline-info btn-sm me-2">
                                        <i class="bx bxl-twitter me-1"></i>Twitter
                                    </a>
                                    <a href="https://wa.me/?text=<?php echo e(urlencode($post->title . ' - ' . request()->fullUrl())); ?>" 
                                       target="_blank" 
                                       class="btn btn-outline-success btn-sm">
                                        <i class="bx bxl-whatsapp me-1"></i>WhatsApp
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                <a href="/posts" class="btn btn-primary rounded-pill px-4">
                                    <i class="bx bx-arrow-back me-2"></i>
                                    Kembali ke Berita
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Related Posts Section -->
                    <?php
                        $relatedPosts = \App\Models\Post::where('category_id', $post->category_id)
                                                       ->where('id', '!=', $post->id)
                                                       ->where('published', true)
                                                       ->latest()
                                                       ->take(3)
                                                       ->get();
                    ?>

                    <?php if($relatedPosts->count() > 0): ?>
                    <div class="related-posts mt-5 pt-5 border-top">
                        <h4 class="mb-4">
                            <i class="bx bx-news me-2 text-primary"></i>
                            Berita Terkait
                        </h4>
                        <div class="row g-4">
                            <?php $__currentLoopData = $relatedPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedPost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4">
                                <div class="card h-100 border-0 shadow-sm related-post-card">
                                    <?php if($relatedPost->image): ?>
                                    <div class="card-img-wrapper">
                                        <img src="<?php echo e(asset('storage/' . $relatedPost->image)); ?>" 
                                             class="card-img-top" 
                                             alt="<?php echo e($relatedPost->title); ?>"
                                             style="height: 150px; object-fit: cover;">
                                    </div>
                                    <?php endif; ?>
                                    <div class="card-body p-3">
                                        <h6 class="card-title">
                                            <a href="/posts/<?php echo e($relatedPost->slug); ?>" 
                                               class="text-decoration-none text-dark">
                                                <?php echo e(Str::limit($relatedPost->title, 60)); ?>

                                            </a>
                                        </h6>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <i class="bx bx-calendar me-1"></i>
                                                <?php echo e($relatedPost->created_at->format('d M Y')); ?>

                                            </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End Post Detail Section -->

    <style>
        .post-meta {
            background: rgba(102, 126, 234, 0.05);
            padding: 1.5rem;
            border-radius: 15px;
            border-left: 4px solid #667eea;
        }

        .author-avatar {
            width: 40px;
            height: 40px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-container {
            transition: transform 0.3s ease;
        }

        .image-container:hover {
            transform: scale(1.02);
        }

        .image-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-container:hover .image-overlay {
            opacity: 1;
        }

        .prose {
            line-height: 1.8;
            color: #374151;
        }

        .prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
            color: #1f2937;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .prose p {
            margin-bottom: 1.5rem;
        }

        .prose img {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin: 2rem 0;
        }

        .prose blockquote {
            border-left: 4px solid #667eea;
            padding-left: 1rem;
            margin: 2rem 0;
            font-style: italic;
            background: rgba(102, 126, 234, 0.05);
            padding: 1rem 1rem 1rem 2rem;
            border-radius: 0 10px 10px 0;
        }

        .prose ul, .prose ol {
            padding-left: 2rem;
            margin-bottom: 1.5rem;
        }

        .prose li {
            margin-bottom: 0.5rem;
        }

        .share-buttons .btn {
            transition: all 0.3s ease;
        }

        .share-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .related-post-card {
            transition: all 0.3s ease;
        }

        .related-post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }

        .card-img-wrapper {
            overflow: hidden;
            border-radius: 10px 10px 0 0;
            height: 180px;
        }

        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .related-post-card:hover .card-img-wrapper img {
            transform: scale(1.1);
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            font-weight: bold;
            color: #667eea;
        }

        @media (max-width: 768px) {
            .post-meta .row {
                text-align: center;
            }
            
            .post-meta .col-auto {
                flex: 1 0 50%;
                margin-bottom: 1rem;
            }
            
            .share-buttons {
                text-align: center;
            }
            
            .post-footer .row {
                text-align: center;
            }
        }
    </style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/post.blade.php ENDPATH**/ ?>