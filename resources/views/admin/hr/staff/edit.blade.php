@extends('admin.layouts.app')

@section('title', 'Edit Staff Member')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            Edit Staff Member: {{ $staff->first_name }} {{ $staff->last_name }}
        </h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.hr.staff.update', $staff) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label required">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $staff->first_name) }}" placeholder="Enter first name" required>
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label required">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', $staff->last_name) }}" placeholder="Enter last name" required>
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Position -->
                <div class="col-md-6 mb-3">
                    <label for="position" class="form-label required">Position / Job Title</label>
                    <input type="text" name="position" id="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position', $staff->position) }}" placeholder="Enter position/job title" required>
                    @error('position')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-md-6 mb-3">
                    <label for="description" class="form-label">
                        Short Bio / Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Write a short description...">{{ old('description', $staff->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Current Image -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Photo</label>

                    <div class="mb-2">
                        @if($staff->image)
                            <img src="{{ Storage::disk('r2')->url($staff->image) }}" id="previewImg" class="img-thumbnail" style="max-width:200px; max-height:200px;">
                        @else
                            <img src="#" id="previewImg" class="img-thumbnail" style="max-width:200px; max-height:200px; display:none;">
                            <p id="noImageText" class="text-muted">
                                No image uploaded.
                            </p>
                        @endif
                    </div>

                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">
                        Leave empty to keep the current photo.
                    </small>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Options -->
                <div class="col-md-6">

                    <div class="form-check form-switch mb-3 mt-4">
                        <input class="form-check-input" type="checkbox" id="is_management" name="is_management" value="1" {{ old('is_management', $staff->is_management) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_management">
                            Management Member
                        </label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_primary_contact" name="is_primary_contact" value="1" {{ old('is_primary_contact', $staff->is_primary_contact) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_primary_contact">
                            Primary Contact Person
                        </label>
                    </div>

                </div>

            </div>

            <!-- Buttons -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    Update Staff Member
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
document.getElementById('image').addEventListener('change', function(e) {

    const file = e.target.files[0];

    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        alert('Image size must not exceed 2MB.');
        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function(event) {

        const img = document.getElementById('previewImg');
        const noImage = document.getElementById('noImageText');

        img.src = event.target.result;
        img.style.display = 'block';

        if (noImage) {
            noImage.style.display = 'none';
        }
    };

    reader.readAsDataURL(file);
});
</script>
@endpush