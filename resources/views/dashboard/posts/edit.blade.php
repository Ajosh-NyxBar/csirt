@extends('dashboard.layouts.main')

@section('container')
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-pencil-square me-2 text-warning"></i>
                Edit Post
            </h1>
            <p class="text-muted mb-0">Perbarui informasi post "{{ $post->title }}"</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="/dashboard/posts" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali ke Daftar
                </a>
                <a href="/dashboard/posts/{{ $post->slug }}" class="btn btn-outline-info">
                    <i class="bi bi-eye me-2"></i>
                    Lihat Post
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Edit Informasi Post
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="/dashboard/posts/{{ $post->slug }}" class="mb-5" enctype="multipart/form-data">
                        @method('put')
                        @csrf
                        
                        <!-- Title Field -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">
                                <i class="bi bi-type me-1"></i>
                                Judul Post <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   required 
                                   autofocus 
                                   value="{{ old('title', $post->title) }}"
                                   placeholder="Masukkan judul post yang menarik...">
                            @error('title')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Judul yang baik: jelas, menarik, dan SEO-friendly (50-60 karakter)
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="mb-4">
                            <label for="slug" class="form-label fw-bold">
                                <i class="bi bi-link-45deg me-1"></i>
                                URL Slug <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-globe text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control @error('slug') is-invalid @enderror" 
                                       id="slug" 
                                       name="slug" 
                                       required 
                                       value="{{ old('slug', $post->slug) }}"
                                       placeholder="url-friendly-slug">
                                @error('slug')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-text">
                                <i class="bi bi-magic me-1"></i>
                                Slug akan otomatis dibuat berdasarkan judul, atau Anda bisa mengubahnya manual
                            </div>
                        </div>

                        <!-- Category Field -->
                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-bold">
                                <i class="bi bi-bookmark me-1"></i>
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg @error('category_id') is-invalid @enderror" 
                                    id="category_id"
                                    name="category_id" required>
                                <option value="">Pilih kategori post...</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-tag me-1"></i>
                                Kategori saat ini: <strong>{{ $post->category ? $post->category->name : 'Tidak ada kategori' }}</strong>
                            </div>
                        </div>
                        
                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label fw-bold">
                                <i class="bi bi-image me-1"></i>
                                Gambar Post
                            </label>
                            
                            <!-- Current Image Display -->
                            @if ($post->image)
                                <div class="current-image-container mb-3">
                                    <div class="alert alert-info border-0">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-info-circle me-2"></i>
                                            <span>Gambar saat ini:</span>
                                        </div>
                                    </div>
                                    <div class="position-relative">
                                        <img src="{{ asset('storage/' . $post->image) }}" 
                                             class="img-preview img-fluid rounded shadow-sm d-block" 
                                             style="max-height: 300px; object-fit: cover;">
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Gambar aktif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- New Image Preview -->
                            <div class="new-image-preview-container mb-3" style="display: none;">
                                <div class="alert alert-warning border-0">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        <span>Gambar baru yang akan menggantikan gambar lama:</span>
                                    </div>
                                </div>
                                <div class="position-relative">
                                    <img class="new-img-preview img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: cover;">
                                    <button type="button" 
                                            class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                            onclick="removeNewPreview()"
                                            title="Hapus gambar baru">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- File Input -->
                            <div class="upload-area border-2 border-dashed rounded p-4 text-center">
                                <input class="form-control @error('image') is-invalid @enderror d-none" 
                                       type="file" 
                                       id="image" 
                                       name="image" 
                                       onchange="previewImage()" 
                                       accept="image/*">
                                <label for="image" class="cursor-pointer w-100">
                                    <div class="upload-icon mb-3">
                                        <i class="bi bi-cloud-upload display-3 text-primary"></i>
                                    </div>
                                    <h6 class="mb-2">
                                        {{ $post->image ? 'Ganti gambar' : 'Upload gambar baru' }}
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        Klik untuk upload atau drag & drop file<br>
                                        Format: JPG, PNG, GIF (Max: 2MB)
                                    </p>
                                </label>
                            </div>
                            
                            @error('image')
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Content Editor -->
                        <div class="mb-4">
                            <label for="body" class="form-label fw-bold">
                                <i class="bi bi-file-text me-1"></i>
                                Konten Post <span class="text-danger">*</span>
                            </label>
                            @error('body')
                                <div class="alert alert-danger border-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <input id="body" type="hidden" name="body" value="{{ old('body', $post->body) }}">
                            <div class="editor-container">
                                <trix-editor class="trix-content border rounded" input="body"></trix-editor>
                            </div>
                            <div class="form-text">
                                <i class="bi bi-lightbulb me-1"></i>
                                Perbarui konten sesuai kebutuhan. Pastikan informasi tetap akurat dan up-to-date.
                            </div>
                        </div>

                        <!-- Publish Checkbox -->
                        <div class="mb-4">
                            <div class="card bg-light border-0">
                                <div class="card-body py-3">
                                    <div class="form-check form-switch">
                                        <input type="checkbox" 
                                               class="form-check-input @error('published') is-invalid @enderror" 
                                               id="published" 
                                               name="published" 
                                               value="1"
                                               {{ $post->published ? 'checked' : '' }}>
                                        <label for="published" class="form-check-label fw-bold">
                                            <i class="bi bi-globe me-1"></i>
                                            Post dipublikasikan
                                        </label>
                                        <div class="form-text">
                                            Status saat ini: 
                                            @if($post->published)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    Terpublikasi
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-clock me-1"></i>
                                                    Draft
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    @error('published')
                                        <div class="invalid-feedback d-block">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="bi bi-check-lg me-2"></i>
                                Update Post
                            </button>
                            <a href="/dashboard/posts" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-x-lg me-2"></i>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Post Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Post
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Dibuat:</small>
                            <small class="fw-bold">{{ $post->created_at->format('d M Y') }}</small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Update terakhir:</small>
                            <small class="fw-bold">{{ $post->updated_at->diffForHumans() }}</small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Penulis:</small>
                            <small class="fw-bold">{{ $post->author ? $post->author->name : 'Unknown Author' }}</small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Kategori:</small>
                            <small class="fw-bold">{{ $post->category ? $post->category->name : 'Tidak ada kategori' }}</small>
                        </div>
                        <div class="col-12">
                            <small class="text-muted d-block">Status publikasi:</small>
                            @if($post->published)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Terpublikasi
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-clock me-1"></i>
                                    Draft
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightning me-2"></i>
                        Aksi Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/posts/{{ $post->slug }}" target="_blank" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-eye me-2"></i>
                            Lihat di Website
                        </a>
                        <a href="/dashboard/posts/{{ $post->slug }}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            Lihat Detail
                        </a>
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm"
                                onclick="confirmDelete()">
                            <i class="bi bi-trash me-2"></i>
                            Hapus Post
                        </button>
                    </div>
                </div>
            </div>

            <!-- Edit Tips -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark border-0">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightbulb me-2"></i>
                        Tips Edit Post
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Periksa kembali judul dan konten</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Pastikan gambar masih relevan</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Update informasi yang sudah kadaluarsa</small>
                        </li>
                        <li class="mb-0">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Simpan sebagai draft jika belum siap</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Konfirmasi Hapus Post
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Apakah Anda yakin ingin menghapus post ini?</p>
                    <div class="alert alert-danger border-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan. 
                        Post akan dihapus secara permanen.
                    </div>
                    <p class="text-muted small mb-0">
                        Post: <strong>{{ $post->title }}</strong>
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" onclick="deletePost()">
                        <i class="bi bi-trash me-1"></i>
                        Hapus Post
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden delete form -->
    <form id="delete-form" action="/dashboard/posts/{{ $post->slug }}" method="post" class="d-none">
        @method('delete')
        @csrf
    </form>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .upload-area {
            border-color: #dee2e6 !important;
            transition: all 0.3s ease;
        }

        .upload-area:hover {
            border-color: #0d6efd !important;
            background-color: rgba(13, 110, 253, 0.05);
        }

        .current-image-container,
        .new-image-preview-container {
            max-width: 100%;
        }

        .editor-container .trix-content {
            min-height: 300px;
            max-height: 500px;
            overflow-y: auto;
        }

        .form-control-lg {
            font-size: 1.1rem;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
        }
    </style>

    <script>
        const title = document.querySelector('#title');
        const slug = document.querySelector('#slug');

        title.addEventListener('change', function(){
            if (title.value) {
                fetch('/dashboard/posts/checkSlug?title=' + title.value)
                    .then(response => response.json())
                    .then(data => slug.value = data.slug)
                    .catch(error => console.error('Error:', error));
            }
        });

        // Prevent file uploads in Trix editor
        document.addEventListener('trix-file-accept', function(e){
            e.preventDefault();
        });

        function previewImage(){
            const image = document.querySelector('#image');
            const newImgPreview = document.querySelector('.new-img-preview');
            const newPreviewContainer = document.querySelector('.new-image-preview-container');

            if (image.files && image.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    newImgPreview.src = e.target.result;
                    newPreviewContainer.style.display = 'block';
                }
                
                reader.readAsDataURL(image.files[0]);
            }
        }

        function removeNewPreview() {
            const image = document.querySelector('#image');
            const newPreviewContainer = document.querySelector('.new-image-preview-container');
            
            image.value = '';
            newPreviewContainer.style.display = 'none';
        }

        function confirmDelete() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function deletePost() {
            document.getElementById('delete-form').submit();
        }

        // Drag and drop functionality
        const uploadArea = document.querySelector('.upload-area');
        const fileInput = document.querySelector('#image');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        uploadArea.addEventListener('drop', handleDrop, false);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            uploadArea.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                fileInput.files = files;
                previewImage();
            }
        }
    </script>
@endsection


