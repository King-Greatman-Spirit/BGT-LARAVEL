@extends('admin.layouts.app')

@section('title', 'Edit Author')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Author</h3>
    </div>
    <div class="card-body">
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <!-- Author Name -->
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label required">Author Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="John Doe" required>   
                </div>

                <!-- Link to User Account -->
                <div class="col-md-6 mb-3">
                    <label for="user_id" class="form-label">Link to User Account</label>
                    <select name="user_id" id="user_id" class="form-control">
                        <option value="">Select User (Optional)</option>
                        <option value="1" selected>John Doe (john@example.com)</option>
                        <option value="2">Jane Smith (jane@example.com)</option>
                        <option value="3">Mike Johnson (mike@example.com)</option>
                    </select>
                </div>

                <!-- Biography -->
                <div class="col-12 mb-3">
                    <label for="bio" class="form-label">Biography</label>
                    <textarea name="bio" id="bio" class="form-control ckeditor" rows="6">John Doe is a seasoned writer with over 10 years of experience in technology and business journalism.</textarea>
                </div>

                <!-- Author Avatar/Photo -->
                <div class="col-12 mb-3">
                    <label for="image" class="form-label">Author Avatar / Photo</label>
                    
                    <!-- Current Image Display -->
                    <div class="mb-2">
                        <img src="#" alt="Current Avatar" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                        <br>
                        <small class="text-muted">Current avatar</small>
                    </div>
                    
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current image. Max size: 2MB, square recommended</small>
                    
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 50%;">
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Author</button>
                <a href="{{ route('admin.cms.authors.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor.create(document.querySelector('#bio')).catch(error => {
        console.error(error);
    });
    
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('previewImg').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
