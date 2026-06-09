@extends('admin.layouts.app')

@section('title', 'Edit Recognition')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Recognition</h3>
    </div>
    <div class="card-body">
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <!-- Recognition Name -->
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label required">Recognition Name</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control" 
                           value="Sample Recognition Name"
                           placeholder="Enter recognition name"
                           required>
                </div>

                <!-- Recognition Image -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Recognition Image</label>
                    
                    <!-- Current Image Display -->
                    <div class="mb-2">
                        <img src="#" 
                             alt="Current Recognition Image" 
                             style="max-width: 100px; max-height: 100px; border-radius: 8px;">
                        <br>
                        <small class="text-muted">Current image</small>
                    </div>
                    
                    <input type="file" 
                           name="image" 
                           id="image" 
                           class="form-control"
                           accept="image/*">
                    <small class="text-muted">Leave empty to keep current image. Max size: 2MB, square recommended</small>
                    
                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>

                <!-- Description -->
                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" 
                              id="description" 
                              class="form-control" 
                              rows="5"
                              placeholder="Enter recognition description">Sample description text here...</textarea>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Recognition</button>
                <a href="{{ route('admin.company.recognitions.index') }}" class="btn btn-secondary">Cancel</a>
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