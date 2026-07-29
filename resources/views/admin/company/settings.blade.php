@extends('admin.layouts.app')

@section('title', 'Company Settings')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Company Settings</h3>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <ul class="nav nav-tabs mb-4" id="settingsTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="company-details-tab" data-bs-toggle="tab" data-bs-target="#company-details" type="button" role="tab">
                    <i class="fas fa-building me-2"></i>Company Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="company-profiles-tab" data-bs-toggle="tab" data-bs-target="#company-profiles" type="button" role="tab">
                    <i class="fas fa-file-alt me-2"></i>Company Profiles
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="company-locations-tab" data-bs-toggle="tab" data-bs-target="#company-locations" type="button" role="tab">
                    <i class="fas fa-map-marker-alt me-2"></i>Company Locations
                </button>
            </li>
        </ul>

        <div class="tab-content" id="settingsTabContent">

            {{-- Tab 1: Company Details --}}
            <div class="tab-pane fade show active" id="company-details" role="tabpanel">
                @if($errors->any() && session('error_tab') !== 'profiles')
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.company.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="company_name" class="form-label required">Company Name</label>
                            <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $company->company_name) }}" required>
                            @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="website_address" class="form-label required">Website URL</label>
                            <input type="url" name="website_address" id="website_address" class="form-control @error('website_address') is-invalid @enderror" value="{{ old('website_address', $company->website_address) }}" required>
                            @error('website_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label required">Business Email</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $company->email) }}" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone_number" class="form-label required">Phone Number</label>
                            <input type="text" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $company->phone_number) }}" required>
                            @error('phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $company->address) }}">
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="postal_code" class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" id="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code', $company->postal_code) }}">
                            @error('postal_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label for="vision" class="form-label">Vision & Overview</label>
                            <textarea name="vision" id="vision" class="form-control ckeditor @error('vision') is-invalid @enderror" rows="6">{{ old('vision', $company->vision) }}</textarea>
                            @error('vision')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-4">
                            <label for="logo" class="form-label">Company Logo</label>

                            @if($company->logo)
                                <div class="mb-2">
                                    <img src="{{ Storage::disk('r2')->url($company->logo) }}" alt="Company Logo" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                                    <br>
                                    <small class="text-muted">Current logo</small>
                                </div>
                            @endif

                            <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp">
                            <small class="text-muted">Max size: 2MB. Allowed formats: PNG, JPG, JPEG, WEBP</small>
                            @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div id="logoPreview" class="mt-2" style="display: none;">
                                <img id="previewLogo" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h4 class="mb-3">Social Links</h4>
                        <div id="socialLinksContainer">
                            @php $socialLinks = $company->social_links ?? []; @endphp

                            <div class="social-link-row mb-3" id="socialLinkTemplate" style="display: none;">
                                <div class="row">
                                    <div class="col-md-5">
                                        <select name="social_platforms[]" class="form-control" disabled>
                                            <option value="">Select Platform</option>
                                            <option value="Facebook">Facebook</option>
                                            <option value="Twitter">Twitter</option>
                                            <option value="LinkedIn">LinkedIn</option>
                                            <option value="Instagram">Instagram</option>
                                            <option value="YouTube">YouTube</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <input type="url" name="social_urls[]" class="form-control" placeholder="https://" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-social-row">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @forelse($socialLinks as $link)
                                <div class="social-link-row mb-3">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <select name="social_platforms[]" class="form-control">
                                                <option value="">Select Platform</option>
                                                <option value="Facebook" {{ $link['platform'] == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                                                <option value="Twitter" {{ $link['platform'] == 'Twitter' ? 'selected' : '' }}>Twitter</option>
                                                <option value="LinkedIn" {{ $link['platform'] == 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                                                <option value="Instagram" {{ $link['platform'] == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                                                <option value="YouTube" {{ $link['platform'] == 'YouTube' ? 'selected' : '' }}>YouTube</option>
                                                <option value="Other" {{ $link['platform'] == 'Other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="url" name="social_urls[]" class="form-control" value="{{ $link['url'] }}" placeholder="https://">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger remove-social-row">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted" id="noSocialLinks">No social links added yet.</p>
                            @endforelse
                        </div>

                        <button type="button" id="addSocialLink" class="btn btn-sm btn-info mt-2">
                            <i class="fas fa-plus me-1"></i>Add Social Link
                        </button>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Company Details</button>
                    </div>
                </form>
            </div>

            {{-- Tab 2: Company Profiles --}}
            <div class="tab-pane fade" id="company-profiles" role="tabpanel">
                @if($errors->any() && session('error_tab') === 'profiles')
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.company.settings.profiles') }}" method="POST">
                    @csrf

                    <div id="profilesContainer">
                        @forelse($profiles as $pIdx => $profile)
                            <div class="profile-item mb-4 p-3 border rounded">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label required">Profile Type</label>
                                        <input type="hidden" name="profiles[{{ $pIdx }}][id]" value="{{ $profile->id }}">
                                        <input type="hidden" name="profiles[{{ $pIdx }}][order]" value="{{ $pIdx }}">
                                        <select name="profiles[{{ $pIdx }}][type]" class="form-control @error('profiles.' . $pIdx . '.type') is-invalid @enderror" required>
                                            <option value="">Select Type</option>
                                            <option value="mission" {{ old("profiles.{$pIdx}.type", $profile->type) == 'mission' ? 'selected' : '' }}>Mission</option>
                                            <option value="bio" {{ old("profiles.{$pIdx}.type", $profile->type) == 'bio' ? 'selected' : '' }}>Bio</option>
                                            <option value="ims" {{ old("profiles.{$pIdx}.type", $profile->type) == 'ims' ? 'selected' : '' }}>IMS</option>
                                        </select>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label required">Profile Content</label>
                                        <textarea name="profiles[{{ $pIdx }}][content]" class="form-control ckeditor @error('profiles.' . $pIdx . '.content') is-invalid @enderror" rows="5" required>{{ old("profiles.{$pIdx}.content", $profile->content) }}</textarea>
                                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-profile">
                                            <i class="fas fa-trash"></i> Remove Profile
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted" id="noProfiles">No profiles added yet.</p>
                        @endforelse
                    </div>

                    <button type="button" id="addProfile" class="btn btn-sm btn-info mt-2">
                        <i class="fas fa-plus me-1"></i>Add Profile
                    </button>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Profiles</button>
                    </div>
                </form>
            </div>
            {{-- Tab 3: Company Locations --}}
            <div class="tab-pane fade" id="company-locations" role="tabpanel">
                @if($errors->any() && session('error_tab') === 'locations')
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.company.settings.locations') }}" method="POST">
                    @csrf

                    <div id="locationsContainer">
                        @forelse($locations as $lIdx => $location)
                            <div class="location-item mb-4 p-3 border rounded">
                                <input type="hidden" name="locations[{{ $lIdx }}][id]" value="{{ $location->id }}">
                                <input type="hidden" name="locations[{{ $lIdx }}][order]" value="{{ $lIdx }}">
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label required">Location Name</label>
                                        <input type="text" name="locations[{{ $lIdx }}][name]" class="form-control" value="{{ $location->name }}" placeholder="e.g. Head Office" required>
                                    </div>
                                    <div class="col-md-8 mb-2">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="locations[{{ $lIdx }}][address]" class="form-control" value="{{ $location->address }}" placeholder="Full physical address">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="locations[{{ $lIdx }}][phone]" class="form-control" value="{{ $location->phone }}" placeholder="Phone numbers">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Fax</label>
                                        <input type="text" name="locations[{{ $lIdx }}][fax]" class="form-control" value="{{ $location->fax }}" placeholder="Fax numbers">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Postal Code</label>
                                        <input type="text" name="locations[{{ $lIdx }}][postal_code]" class="form-control" value="{{ $location->postal_code }}" placeholder="Postal code">
                                    </div>
                                    <div class="col-12 mt-2">
                                        <button type="button" class="btn btn-danger btn-sm remove-location">
                                            <i class="fas fa-trash"></i> Remove Location
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted" id="noLocations">No locations added yet.</p>
                        @endforelse
                    </div>

                    <button type="button" id="addLocation" class="btn btn-sm btn-info mt-2">
                        <i class="fas fa-plus me-1"></i>Add Location
                    </button>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Locations</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    let profileCount = {{ max($profiles->count(), 0) }};
    let locationCount = {{ max($locations->count(), 0) }};

    document.querySelectorAll('.ckeditor').forEach(textarea => {
        ClassicEditor.create(textarea).catch(console.error);
    });

    document.getElementById('logo')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('logoPreview');
                const img = document.getElementById('previewLogo');
                img.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    const noSocialLinks = document.getElementById('noSocialLinks');

    document.getElementById('addSocialLink')?.addEventListener('click', function() {
        if (noSocialLinks) noSocialLinks.remove();
        const template = document.getElementById('socialLinkTemplate');
        const newRow = template.cloneNode(true);
        newRow.style.display = 'block';
        newRow.removeAttribute('id');
        const selectElement = newRow.querySelector('select');
        const inputElement = newRow.querySelector('input');
        selectElement.removeAttribute('disabled');
        inputElement.removeAttribute('disabled');
        selectElement.value = '';
        inputElement.value = '';
        newRow.querySelector('.remove-social-row').addEventListener('click', function() {
            newRow.remove();
        });
        document.getElementById('socialLinksContainer').appendChild(newRow);
    });

    document.querySelectorAll('.remove-social-row').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.social-link-row').remove();
        });
    });

    document.getElementById('addProfile')?.addEventListener('click', function() {
        const noMsg = document.getElementById('noProfiles');
        if (noMsg) noMsg.remove();
        const container = document.getElementById('profilesContainer');
        const div = document.createElement('div');
        div.className = 'profile-item mb-4 p-3 border rounded';
        div.innerHTML = `
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label required">Profile Type</label>
                    <input type="hidden" name="profiles[${profileCount}][order]" value="${profileCount}">
                    <select name="profiles[${profileCount}][type]" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="mission">Mission</option>
                        <option value="bio">Bio</option>
                        <option value="ims">IMS</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label required">Profile Content</label>
                    <textarea name="profiles[${profileCount}][content]" class="form-control ckeditor-new" rows="5" required></textarea>
                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-profile">
                        <i class="fas fa-trash"></i> Remove Profile
                    </button>
                </div>
            </div>
        `;
        const newTextarea = div.querySelector('.ckeditor-new');
        newTextarea.classList.remove('ckeditor-new');
        newTextarea.classList.add('ckeditor');
        ClassicEditor.create(newTextarea).catch(console.error);
        div.querySelector('.remove-profile').addEventListener('click', function() {
            div.remove();
        });
        container.appendChild(div);
        profileCount++;
    });

    document.querySelectorAll('.remove-profile').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.profile-item').remove();
        });
    });

    // Locations handling
    document.getElementById('addLocation')?.addEventListener('click', function() {
        const noMsg = document.getElementById('noLocations');
        if (noMsg) noMsg.remove();
        const container = document.getElementById('locationsContainer');
        const div = document.createElement('div');
        div.className = 'location-item mb-4 p-3 border rounded';
        div.innerHTML = `
            <input type="hidden" name="locations[${locationCount}][order]" value="${locationCount}">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="form-label required">Location Name</label>
                    <input type="text" name="locations[${locationCount}][name]" class="form-control" placeholder="e.g. Head Office" required>
                </div>
                <div class="col-md-8 mb-2">
                    <label class="form-label">Address</label>
                    <input type="text" name="locations[${locationCount}][address]" class="form-control" placeholder="Full physical address">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Phone</label>
                    <input type="text" name="locations[${locationCount}][phone]" class="form-control" placeholder="Phone numbers">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Fax</label>
                    <input type="text" name="locations[${locationCount}][fax]" class="form-control" placeholder="Fax numbers">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Postal Code</label>
                    <input type="text" name="locations[${locationCount}][postal_code]" class="form-control" placeholder="Postal code">
                </div>
                <div class="col-12 mt-2">
                    <button type="button" class="btn btn-danger btn-sm remove-location">
                        <i class="fas fa-trash"></i> Remove Location
                    </button>
                </div>
            </div>
        `;
        div.querySelector('.remove-location').addEventListener('click', function() {
            div.remove();
        });
        container.appendChild(div);
        locationCount++;
    });

    document.querySelectorAll('.remove-location').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.location-item').remove();
        });
    });
</script>

<style>
    .nav-tabs .nav-link { color: #495057; font-weight: 500; }
    .nav-tabs .nav-link.active { color: #667eea; border-bottom: 2px solid #667eea; }
    .required:after { content: " *"; color: red; }
    .social-link-row, .profile-item { background-color: #f8f9fa; border-radius: 8px; }
</style>
@endpush
