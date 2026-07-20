@extends('admin.layouts.app')

@section('title', 'Edit Gallery Image')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Gallery Image</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.gallery.update', $galleryItem) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <!-- Image Title -->
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label required">Image Title</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $galleryItem->title) }}" placeholder="Enter image title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Event Type -->
                <div class="col-md-6 mb-3">
                    <label for="event_type" class="form-label required">Event Type</label>
                    <select name="event_type" id="event_type" class="form-control @error('event_type') is-invalid @enderror" required>
                        <option value="">Select Event Type</option>
                        <option value="Industry Awards & Recognitions" {{ old('event_type', $galleryItem->event_type) == 'Industry Awards & Recognitions' ? 'selected' : '' }}>Industry Awards & Recognitions</option>
                        <option value="Celebrating Our Excellence" {{ old('event_type', $galleryItem->event_type) == 'Celebrating Our Excellence' ? 'selected' : '' }}>Celebrating Our Excellence</option>
                        <option value="Site Visits & Field Operations" {{ old('event_type', $galleryItem->event_type) == 'Site Visits & Field Operations' ? 'selected' : '' }}>Site Visits & Field Operations</option>
                        <option value="BGT Executives at Conferences" {{ old('event_type', $galleryItem->event_type) == 'BGT Executives at Conferences' ? 'selected' : '' }}>BGT Executives at Conferences</option>
                        <option value="BGT Base Visit Highlights" {{ old('event_type', $galleryItem->event_type) == 'BGT Base Visit Highlights' ? 'selected' : '' }}>BGT Base Visit Highlights</option>
                        <option value="Celebrating Distinction" {{ old('event_type', $galleryItem->event_type) == 'Celebrating Distinction' ? 'selected' : '' }}>Celebrating Distinction</option>
                    </select>
                    @error('event_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Event Date -->
                <div class="col-md-6 mb-3">
                    <label for="date" class="form-label required">Event Date</label>
                    <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $galleryItem->date->format('Y-m-d')) }}" required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Gallery Photo -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Gallery Photo</label>
                    
                    @if ($galleryItem->image)
                        <div class="mb-2">
                            <img src="{{ Storage::disk('r2')->url($galleryItem->image) }}" alt="{{ $galleryItem->title }}" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 2px solid #ddd;">
                            <br>
                            <small class="text-muted">Current image</small>
                        </div>
                    @endif
                    
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <small class="text-muted">Leave empty to keep current image. Max size: 4MB. Allowed formats: JPG, PNG, WEBP</small>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 2px solid #ddd;">
                    </div>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Image</button>
                <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image preview functionality
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (4MB = 4 * 1024 * 1024 bytes)
            if (file.size > 4 * 1024 * 1024) {
                alert('File size must be less than 4MB');
                this.value = '';
                return;
            }
            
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
