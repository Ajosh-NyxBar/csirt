@extends('dashboard.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Property</h1>
    </div>

    <div class="col-lg-8">
        <form method="post" action="/dashboard/properties/{{ $property->slug }}" class="mb-5" enctype="multipart/form-data">
            @method('put')
            @csrf
            <div class="mb-3">
              <label for="property" class="form-label">Property</label>
              <input type="text" class="form-control @error('property') is-invalid @enderror" id="property" name="property" required value="{{ old('property', $property->property) }}" readonly>
              @error('property')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required value="{{ old('name', $property->name) }}" autofocus>
              @error('name')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3" id="position-field" style="display: {{ $property->property === 'Team' ? 'block' : 'none' }};">
              <label for="position" class="form-label">Position / Jabatan</label>
              <input type="text" class="form-control @error('position') is-invalid @enderror" id="position" name="position" value="{{ old('position', $property->position) }}" placeholder="e.g., Ketua Tim">
              @error('position')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3" id="description-field" style="display: {{ $property->property === 'Team' ? 'block' : 'none' }};">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Short bio or description">{{ old('description', $property->description) }}</textarea>
              @error('description')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="image" class="form-label">Image Property</label>
              @if ($property->image)
                <img src="{{ asset('storage/' . $property->image) }}" class="img-preview img-fluid mb-3 col-sm-6 d-block">  
              @else     
                <img class="img-preview img-fluid mb-3 col-sm-6">
              @endif
              <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" onchange="previewImage()">
              @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update Property</button>
        </form>
    </div>

    <script>
        function previewImage(){
          const image = document.querySelector('#image');
          const imgPreview = document.querySelector('.img-preview');

          if (image.files && image.files[0]) {
              imgPreview.style.display = 'block';
              
              const reader = new FileReader();
              reader.onload = function(e) {
                  imgPreview.src = e.target.result;
              }
              reader.readAsDataURL(image.files[0]);
          }
        }
    </script>
@endsection


