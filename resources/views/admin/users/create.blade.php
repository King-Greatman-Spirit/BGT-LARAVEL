@extends('admin.layouts.app')

@section('title', 'Create User')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create User</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label required">First Name</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name') }}"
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
                        value="{{ old('last_name') }}"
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
                        value="{{ old('username') }}"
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
                        value="{{ old('email') }}"
                        placeholder="Enter email address"
                        required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label required">Password</label>
                    <div class="position-relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control pe-5 @error('password') is-invalid @enderror"
                            required>
                        <button type="button" id="togglePassword" class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-2 p-0 text-secondary" aria-label="Toggle password visibility">
                            <span id="passwordIcon"></span>
                        </button>
                    </div>

                    <div id="strengthContainer" class="mt-2 d-none">
                        <div class="d-flex justify-content-between small text-muted">
                            <span>Password Strength</span>
                            <span id="passwordStrengthText">—</span>
                        </div>
                        <div class="progress mt-1" style="height: 6px;">
                            <div id="passwordStrengthBar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
                        </div>
                    </div>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label required">
                        Confirm Password
                    </label>

                    <div class="position-relative">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control pe-5 @error('password_confirmation') is-invalid @enderror"
                            required>
                        <button type="button" id="togglePasswordConfirmation" class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-2 p-0 text-secondary" aria-label="Toggle password visibility">
                            <span id="passwordConfirmationIcon"></span>
                        </button>
                    </div>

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
                        value="{{ old('phone_number') }}"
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

                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-3" style="display:none;">
                        <img
                            id="previewImg"
                            src="#"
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
                            {{ old('is_admin') ? 'checked' : '' }}>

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
                            {{ old('is_staff') ? 'checked' : '' }}>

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
                            {{ old('is_active', true) ? 'checked' : '' }}>

                        <label class="form-check-label" for="is_active">
                            Account Active
                        </label>
                    </div>
                </div>

            </div>

            <!-- Buttons -->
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

<script>
const eyeIcon = `
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 18px; height: 18px;">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
</svg>`;

const eyeSlashIcon = `
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 18px; height: 18px;">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
</svg>`;

function setupPasswordToggle(buttonId, inputId, iconId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (!button || !input || !icon) return;

    icon.innerHTML = eyeIcon;

    button.addEventListener('click', function () {
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = eyeSlashIcon;
        } else {
            input.type = 'password';
            icon.innerHTML = eyeIcon;
        }
    });
}

setupPasswordToggle('togglePassword', 'password', 'passwordIcon');
setupPasswordToggle('togglePasswordConfirmation', 'password_confirmation', 'passwordConfirmationIcon');

const passwordInput = document.getElementById('password');
const strengthContainer = document.getElementById('strengthContainer');
const strengthBar = document.getElementById('passwordStrengthBar');
const strengthText = document.getElementById('passwordStrengthText');

if (passwordInput) {
    passwordInput.addEventListener('input', function () {
        if (passwordInput.value.length === 0) {
            strengthContainer.classList.add('d-none');
            return;
        }

        strengthContainer.classList.remove('d-none');

        const value = passwordInput.value;
        let score = 0;

        if (value.length >= 8) score++;
        if (/[A-Z]/.test(value)) score++;
        if (/[a-z]/.test(value)) score++;
        if (/\d/.test(value)) score++;
        if (/[^A-Za-z0-9]/.test(value)) score++;

        let width = '0%';
        let colorClass = 'bg-danger';
        let label = 'Weak';

        if (score >= 4) {
            width = '100%';
            colorClass = 'bg-success';
            label = 'Strong';
        } else if (score >= 2) {
            width = '60%';
            colorClass = 'bg-warning';
            label = 'Medium';
        } else {
            width = '20%';
            colorClass = 'bg-danger';
            label = 'Weak';
        }

        strengthBar.style.width = width;
        strengthBar.className = `progress-bar ${colorClass}`;
        strengthText.textContent = label;
    });
}
</script>
@endsection

@push('scripts')
<script>
document.getElementById('image').addEventListener('change', function (e) {

    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const image = document.getElementById('previewImg');

    if (!file) {
        preview.style.display = 'none';
        image.src = '#';
        return;
    }

    // Maximum 2MB
    if (file.size > (2 * 1024 * 1024)) {
        alert('Image size must not exceed 2MB.');
        this.value = '';
        preview.style.display = 'none';
        image.src = '#';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        image.src = event.target.result;
        preview.style.display = 'block';
    };

    reader.readAsDataURL(file);
});
</script>
@endpush