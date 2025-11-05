@extends('dashboard.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Create a Property</h1>
    </div>

    <div class="col-lg-8">
        <form method="post" action="/dashboard/properties" class="mb-5" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required value="{{ old('name') }}">
              @error('name')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="property" class="form-label">Property</label>
              <select class="form-select @error('property') is-invalid @enderror" id="property" name="property" required>
                <option value="">Choose Property Type...</option>
                <option value="Logo" {{ old('property') == 'Logo' ? 'selected' : '' }}>Logo</option>
                <option value="Banner" {{ old('property') == 'Banner' ? 'selected' : '' }}>Banner</option>
                <option value="Team" {{ old('property') == 'Team' ? 'selected' : '' }}>Team Member</option>
              </select>
              @error('property')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3" id="position-field" style="display: none;">
              <label for="position" class="form-label">Position / Jabatan</label>
              <input type="text" class="form-control @error('position') is-invalid @enderror" id="position" name="position" value="{{ old('position') }}" placeholder="e.g., Ketua Tim">
              @error('position')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3" id="description-field" style="display: none;">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Short bio or description">{{ old('description') }}</textarea>
              @error('description')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="image" class="form-label">Image Property <span class="text-danger">*</span></label>
              <img class="img-preview img-fluid mb-3 col-sm-5" style="display: none;">
              <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" onchange="previewImage()" required accept="image/*">
              @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">
                <i class="bi bi-info-circle me-1"></i>
                Supported formats: JPEG, PNG, JPG, GIF, SVG. Maximum file size: 2MB.
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Create Property</button>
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

        // Show/hide position and description fields based on property type
        document.addEventListener('DOMContentLoaded', function() {
            const propertySelect = document.getElementById('property');
            const positionField = document.getElementById('position-field');
            const descriptionField = document.getElementById('description-field');

            function toggleTeamFields() {
                if (propertySelect.value === 'Team') {
                    positionField.style.display = 'block';
                    descriptionField.style.display = 'block';
                } else {
                    positionField.style.display = 'none';
                    descriptionField.style.display = 'none';
                }
            }

            propertySelect.addEventListener('change', toggleTeamFields);
            toggleTeamFields(); // Run on page load
        });
    </script>
@endsection


