```blade
@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit User</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label required">First Name</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name', $user->first_name) }}"
                        placeholder="Enter first name"
                        required>

                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label required">Last Name</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        class="form-control @error('last_name') is-invalid @enderror"
                        value="{{ old('last_name', $user->last_name) }}"
                        placeholder="Enter last name"
                        required>

                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Username -->
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label required">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username', $user->username) }}"
                        placeholder="Enter username"
                        required>

                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label required">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Enter email address"
                        required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror">

                    <small class="text-muted">
                        Leave blank to keep the current password.
                    </small>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror">

                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone Number -->
                <div class="col-md-6 mb-3">
                    <label for="phone_number" class="form-label">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone_number"
                        name="phone_number"
                        class="form-control @error('phone_number') is-invalid @enderror"
                        value="{{ old('phone_number', $user->phone_number) }}"
                        placeholder="Enter phone number">

                    @error('phone_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Avatar -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">
                        Avatar Image
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        class="form-control @error('image') is-invalid @enderror">

                    <small class="text-muted">
                        Max size: 2MB. Allowed formats: JPG, JPEG, PNG, WEBP.
                    </small>

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div id="imagePreview" class="mt-3"
                        @if(!$user->image) style="display:none;" @endif>

                        <img
                            id="previewImg"
                            src="{{ $user->image ? asset('storage/'.$user->image) : '#' }}"
                            alt="Preview"
                            style="max-width:200px; max-height:180px; border-radius:8px; border:2px solid #ddd;">
                    </div>
                </div>

            </div>

            <hr>

            <div class="row">

                <!-- Administrator -->
                <div class="col-md-4 mb-3">
                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="is_admin"
                            name="is_admin"
                            value="1"
                            {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                            {{ auth()->id() == $user->id ? 'disabled' : '' }}>

                        <label class="form-check-label" for="is_admin">
                            Administrator Access
                        </label>

                    </div>
                </div>

                <!-- Staff -->
                <div class="col-md-4 mb-3">
                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="is_staff"
                            name="is_staff"
                            value="1"
                            {{ old('is_staff', $user->is_staff) ? 'checked' : '' }}
                            {{ auth()->id() == $user->id ? 'disabled' : '' }}>

                        <label class="form-check-label" for="is_staff">
                            Staff Member
                        </label>

                    </div>
                </div>

                <!-- Active -->
                <div class="col-md-4 mb-3">
                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                            {{ auth()->id() == $user->id ? 'disabled' : '' }}>

                        <label class="form-check-label" for="is_active">
                            Account Active
                        </label>

                    </div>
                </div>

            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    Save User
                </button>

                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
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
    const preview = document.getElementById('imagePreview');
    const image = document.getElementById('previewImg');

    if (!file) {
        preview.style.display = 'none';
        image.src = '#';
        return;
    }

    if (file.size > (2 * 1024 * 1024)) {
        alert('Image size must not exceed 2MB.');
        this.value = '';
        preview.style.display = 'none';
        image.src = '#';
        return;
    }

    const reader = new FileReader();

    reader.onload = function(event) {
        image.src = event.target.result;
        preview.style.display = 'block';
    };

    reader.readAsDataURL(file);
});
</script>
@endpush
```
