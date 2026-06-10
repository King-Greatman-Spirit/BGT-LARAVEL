@extends('admin.layouts.app')

@section('title', 'Company Settings')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Company Settings</h3>
    </div>
    <div class="card-body">
        <!-- Tabs Navigation -->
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
        </ul>
        
        <!-- Tabs Content -->
        <div class="tab-content" id="settingsTabContent">
            
            <!-- Tab 1: Company Details -->
            <div class="tab-pane fade show active" id="company-details" role="tabpanel">
                <form action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <!-- Company Name -->
                        <div class="col-md-6 mb-3">
                            <label for="company_name" class="form-label required">Company Name</label>
                            <input type="text" name="company_name" id="company_name" class="form-control" value="Your Company Name"required>      
                        </div>
                        
                        <!-- Website URL -->
                        <div class="col-md-6 mb-3">
                            <label for="website_address" class="form-label required">Website URL</label>
                            <input type="url" name="website_address" id="website_address" class="form-control" value="https://example.com"required>     
                        </div>
                        
                        <!-- Business Email -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label required">Business Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="info@example.com"required>   
                        </div>
                        
                        <!-- Phone Number -->
                        <div class="col-md-6 mb-3">
                            <label for="phone_number" class="form-label required">Phone Number</label>
                            <input type="text" name="phone_number" id="phone_number" class="form-control" value="+1 234 567 8900"required>   
                        </div>
                        
                        <!-- Vision & Overview -->
                        <div class="col-12 mb-3">
                            <label for="vision" class="form-label">Vision & Overview</label>
                            <textarea name="vision" id="vision" class="form-control ckeditor" rows="6">Our vision is to provide exceptional service and innovative solutions to our clients worldwide.</textarea>     
                        </div>
                        
                        <!-- Company Logo -->
                        <div class="col-12 mb-4">
                            <label for="logo" class="form-label">Company Logo</label>
                            
                            <!-- Current Logo Display -->
                            <div class="mb-2">
                                <img src="#" alt="Company Logo" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                                <br>
                                <small class="text-muted">Current logo</small>
                            </div>
                            
                            <input type="file" name="logo" id="logo" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp">
                            <small class="text-muted">Max size: 2MB. Allowed formats: PNG, JPG, JPEG, WEBP</small>
                            
                            <!-- Logo Preview -->
                            <div id="logoPreview" class="mt-2" style="display: none;">
                                <img id="previewLogo" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Links Section -->
                    <div class="mt-4">
                        <h4 class="mb-3">Social Links</h4>
                        <div id="socialLinksContainer">
                            <!-- Social Link Row Template -->
                            <div class="social-link-row mb-3" id="socialLinkTemplate" style="display: none;">
                                <div class="row">
                                    <div class="col-md-5">
                                        <select name="social_platforms[]" class="form-control">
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
                                        <input type="url" name="social_urls[]" class="form-control" placeholder="https://">   
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-social-row">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Existing Social Links (Demo) -->
                            <div class="social-link-row mb-3">
                                <div class="row">
                                    <div class="col-md-5">
                                        <select name="social_platforms[]" class="form-control">
                                            <option value="">Select Platform</option>
                                            <option value="Facebook" selected>Facebook</option>
                                            <option value="Twitter">Twitter</option>
                                            <option value="LinkedIn">LinkedIn</option>
                                            <option value="Instagram">Instagram</option>
                                            <option value="YouTube">YouTube</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <input type="url" name="social_urls[]" class="form-control" value="https://facebook.com/company" placeholder="https://">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-social-row">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="social-link-row mb-3">
                                <div class="row">
                                    <div class="col-md-5">
                                        <select name="social_platforms[]" class="form-control">
                                            <option value="">Select Platform</option>
                                            <option value="Facebook">Facebook</option>
                                            <option value="Twitter" selected>Twitter</option>
                                            <option value="LinkedIn">LinkedIn</option>
                                            <option value="Instagram">Instagram</option>
                                            <option value="YouTube">YouTube</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <input type="url"  name="social_urls[]" class="form-control" value="https://twitter.com/company" placeholder="https://">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-social-row">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" id="addSocialLink" class="btn btn-sm btn-info mt-2">
                            <i class="fas fa-plus me-1"></i>Add Social Link
                        </button>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Company Details</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
            
            <!-- Tab 2: Company Profiles -->
            <div class="tab-pane fade" id="company-profiles" role="tabpanel">
                <form action="#" method="POST">
                    @csrf
                    
                    <div id="profilesContainer">
                        <!-- Mission Profile -->
                        <div class="profile-item mb-4 p-3 border rounded">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label required">Profile Type</label>
                                    <select name="type[]" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="mission" selected>Mission</option>
                                        <option value="bio">Bio</option>
                                        <option value="ims">IMS</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label required">Profile Content</label>
                                    <textarea name="content[]" class="form-control ckeditor" rows="5" required>Our mission is to deliver excellence and innovation in every project we undertake.</textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bio Profile -->
                        <div class="profile-item mb-4 p-3 border rounded">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label required">Profile Type</label>
                                    <select name="type[]" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="mission">Mission</option>
                                        <option value="bio" selected>Bio</option>
                                        <option value="ims">IMS</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label required">Profile Content</label>
                                    <textarea name="content[]" class="form-control ckeditor" rows="5" required>Founded in 2010, our company has grown to become a leader in the industry with over 500+ successful projects delivered worldwide.</textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- IMS Profile -->
                        <div class="profile-item mb-4 p-3 border rounded">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label required">Profile Type</label>
                                    <select name="type[]" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="mission">Mission</option>
                                        <option value="bio">Bio</option>
                                        <option value="ims" selected>IMS</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label required">Profile Content</label>
                                    <textarea name="content[]" class="form-control ckeditor" rows="5" required>Integrated Management System (IMS) ensuring quality, safety, and environmental compliance across all operations.</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" id="addProfile" class="btn btn-sm btn-info mt-2">
                        <i class="fas fa-plus me-1"></i>Add Profile
                    </button>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Profiles</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- CKEditor Script -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    // Initialize CKEditor for all textareas with ckeditor class
    document.querySelectorAll('.ckeditor').forEach(textarea => {
        ClassicEditor
            .create(textarea)
            .catch(error => {
                console.error(error);
            });
    });
    
    // Logo Preview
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
    
    // Social Links Repeater Functionality
    const addSocialLink = document.getElementById('addSocialLink');
    const socialLinksContainer = document.getElementById('socialLinksContainer');
    const template = document.getElementById('socialLinkTemplate');
    
    addSocialLink?.addEventListener('click', function() {
        const newRow = template.cloneNode(true);
        newRow.style.display = 'block';
        newRow.removeAttribute('id');
        
        // Clear input values
        newRow.querySelector('select').value = '';
        newRow.querySelector('input').value = '';
        
        // Add remove event listener
        newRow.querySelector('.remove-social-row').addEventListener('click', function() {
            newRow.remove();
        });
        
        socialLinksContainer.appendChild(newRow);
    });
    
    // Remove social link rows
    document.querySelectorAll('.remove-social-row').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.social-link-row').remove();
        });
    });
    
    // Profile Repeater Functionality
    const addProfile = document.getElementById('addProfile');
    const profilesContainer = document.getElementById('profilesContainer');
    let profileCount = document.querySelectorAll('.profile-item').length;
    
    addProfile?.addEventListener('click', function() {
        profileCount++;
        const newProfile = document.createElement('div');
        newProfile.className = 'profile-item mb-4 p-3 border rounded';
        newProfile.innerHTML = `
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label required">Profile Type</label>
                    <select name="type[]" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="mission">Mission</option>
                        <option value="bio">Bio</option>
                        <option value="ims">IMS</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label required">Profile Content</label>
                    <textarea name="content[]" class="form-control ckeditor-new" rows="5" required></textarea>
                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-profile">
                        <i class="fas fa-trash"></i> Remove Profile
                    </button>
                </div>
            </div>
        `;
        
        // Initialize CKEditor for the new textarea
        const newTextarea = newProfile.querySelector('.ckeditor-new');
        newTextarea.classList.remove('ckeditor-new');
        newTextarea.classList.add('ckeditor');
        
        ClassicEditor.create(newTextarea).catch(error => {
            console.error(error);
        });
        
        // Add remove event listener
        newProfile.querySelector('.remove-profile').addEventListener('click', function() {
            newProfile.remove();
        });
        
        profilesContainer.appendChild(newProfile);
    });
    
    // Remove profile functionality for existing profiles
    document.querySelectorAll('.profile-item').forEach(profile => {
        // Add remove button if not exists
        if (!profile.querySelector('.remove-profile')) {
            const lastCol = profile.querySelector('.col-md-9');
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-danger btn-sm mt-2 remove-profile';
            removeBtn.innerHTML = '<i class="fas fa-trash"></i> Remove Profile';
            removeBtn.addEventListener('click', function() {
                profile.remove();
            });
            lastCol.appendChild(removeBtn);
        }
    });
</script>

<style>
    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
    }
    .nav-tabs .nav-link.active {
        color: #667eea;
        border-bottom: 2px solid #667eea;
    }
    .required:after {
        content: " *";
        color: red;
    }
    .social-link-row, .profile-item {
        background-color: #f8f9fa;
        border-radius: 8px;
    }
</style>
@endpush