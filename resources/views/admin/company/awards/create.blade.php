@extends('admin.layouts.app')

@section('title', 'Create Award')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create Award</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.awards.store') }}" method="POST" enctype="multipart/form-data">
            @crsf
            <div class="row">
                <!-- Award Name -->
                <div lcass="col-md-6 mb-3">
                    <label for="name" class="form-label required">Award Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Award Image/Badge -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Award Image / Badge</label>
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text0muted">Recommended: Square image (e.g., 500x500px). Max size: 2MB</small>
                    
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>   
                
                <!-- Description -->
                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create Award</button>
                <a href="{{ route('admin.awards.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image Preview Functionality
    document.getElementById('image').addEventListener('chnage', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                const img = document.getElementById('previewImg');
                img.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush