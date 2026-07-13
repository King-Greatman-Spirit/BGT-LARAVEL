@extends('admin.layouts.app')

@section('title', 'Add Staff')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create Staff Member</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.hr.staff.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label required">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" placeholder="Enter first name" required>
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label required">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" placeholder="Enter last name" required>
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Position -->
                <div class="col-md-6 mb-3">
                    <label for="position" class="form-label required">Position / Job Title</label>
                    <input type="text" name="position" id="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position') }}" placeholder="Enter position/job title" required>
                    @error('position')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Image -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Staff Photo</label>
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <small class="text-muted">
                        Max size: 2MB. Allowed formats: JPG, PNG & WEBP.
                    </small>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-3" style="display:none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width:200px;max-height:200px;border-radius:8px;border:2px solid #ddd;">
                    </div>
                </div>

                <!-- Description -->
                <div class="col-12 mb-3">
                    <label for="description" class="form-label">
                        Short Bio / Description
                    </label>

                    <textarea name="description" id="description"rows="5"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Write a short description...">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Management Member -->
                <div class="col-md-6 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_management" name="is_management" value="1" {{ old('is_management') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_management">
                            Management Member
                        </label>
                    </div>
                </div>

                <!-- Primary Contact -->
                <div class="col-md-6 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_primary_contact" name="is_primary_contact" value="1" {{ old('is_primary_contact') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_primary_contact">
                            Primary Contact Person
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-primary" type="submit">
                    Create Staff Member
                </button>
                <a href="{{ route('admin.hr.staff.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>

document.getElementById('image').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(!file) return;

    if(file.size > 2 * 1024 * 1024){

        alert('Image must be less than 2MB.');

        this.value = '';

        return;
    }

    const reader = new FileReader();

    reader.onload = function(e){

        document.getElementById('previewImg').src = e.target.result;

        document.getElementById('imagePreview').style.display = 'block';

    }

    reader.readAsDataURL(file);

});

</script>
@endpush