@extends('admin.layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Project: {{ $project->title }}</h3>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label required">Project Title</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $project->title) }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label required">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $project->slug) }}" required>
                    @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="client_id" class="form-label required">Client</label>
                    <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                        <option value="">— Select Client —</option>
                        @foreach($clients as $id => $name)
                            <option value="{{ $id }}" {{ old('client_id', $project->client_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('client_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="completion_date" class="form-label required">Completion Date</label>
                    <input type="date" name="completion_date" id="completion_date" class="form-control @error('completion_date') is-invalid @enderror" value="{{ old('completion_date', $project->completion_date?->format('Y-m-d')) }}" required>
                    @error('completion_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="country_id" class="form-label">Country</label>
                    <select id="country_id" class="form-control">
                        <option value="">— Select Country —</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ $project->city?->state?->country_id == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="state_id" class="form-label">State</label>
                    <select id="state_id" class="form-control">
                        <option value="">— Select State —</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="city_id" class="form-label required">City</label>
                    <select name="city_id" id="city_id" class="form-control @error('city_id') is-invalid @enderror" required>
                        <option value="">— Select City —</option>
                    </select>
                    @error('city_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="location" class="form-label required">Street Location</label>
                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $project->location) }}" required placeholder="e.g., 123 Main Street">
                    @error('location')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label required">Description</label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5" required>{{ old('description', $project->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Current Images</label>
                    <div class="row">
                        @foreach($project->images as $image)
                            <div class="col-md-3 col-6 mb-2 text-center">
                                <img src="{{ Storage::disk('r2')->url($image->image) }}"
                                     alt="Project Image"
                                     style="max-width: 100%; max-height: 120px; border-radius: 8px; object-fit: cover;">
                                <br>
                                <form action="{{ route('admin.projects.images.destroy', $image) }}"
                                      method="POST"
                                      style="display: inline-block; margin-top: 4px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this image?')">Delete</button>
                                </form>
                                @if($image->is_feature)
                                    <span class="badge bg-primary d-block mt-1">Featured</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label for="images" class="form-label">Add New Images</label>
                    <input type="file" name="images[]" id="images" class="form-control @error('images.*') is-invalid @enderror" accept="image/*" multiple>
                    <small class="text-muted">Max 4MB per image. Select multiple images.</small>
                    @error('images.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div id="imagePreviews" class="row mt-2"></div>
                    <input type="hidden" name="featured_image_index" id="featured_image_index" value="">
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Project</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const countries = @json($countries);

    const countrySelect = document.getElementById('country_id');
    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');

    const initialCityId = {{ $project->city_id ?? 'null' }};

    function populateStates(countryId) {
        const country = countries.find(c => c.id == countryId);
        stateSelect.innerHTML = '<option value="">— Select State —</option>';
        citySelect.innerHTML = '<option value="">— Select City —</option>';

        if (country && country.states) {
            country.states.forEach(state => {
                const opt = document.createElement('option');
                opt.value = state.id;
                opt.textContent = state.name;
                if (state.id == {{ $project->city?->state_id ?? 'null' }}) {
                    opt.selected = true;
                }
                stateSelect.appendChild(opt);
            });
        }

        populateCities(stateSelect.value);
    }

    function populateCities(stateId) {
        const country = countries.find(c => c.id == countrySelect.value);
        if (!country) return;
        const state = country.states.find(s => s.id == stateId);
        citySelect.innerHTML = '<option value="">— Select City —</option>';

        if (state && state.cities) {
            state.cities.forEach(city => {
                const opt = document.createElement('option');
                opt.value = city.id;
                opt.textContent = city.name;
                if (city.id == initialCityId) {
                    opt.selected = true;
                }
                citySelect.appendChild(opt);
            });
        }
    }

    countrySelect.addEventListener('change', function() {
        populateStates(this.value);
    });

    stateSelect.addEventListener('change', function() {
        populateCities(this.value);
    });

    if (countrySelect.value) {
        populateStates(countrySelect.value);
    }

    document.getElementById('images').addEventListener('change', function(e) {
        const container = document.getElementById('imagePreviews');
        container.innerHTML = '';

        Array.from(e.target.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-md-3 col-6 mb-2 text-center';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.style = 'max-width: 100%; max-height: 120px; border-radius: 8px; cursor: pointer; object-fit: cover;';
                img.dataset.index = index;

                img.addEventListener('click', function() {
                    document.querySelectorAll('#imagePreviews img').forEach(i => i.style.border = 'none');
                    this.style.border = '3px solid #0d6efd';
                    document.getElementById('featured_image_index').value = this.dataset.index;
                });

                const label = document.createElement('p');
                label.className = 'small text-muted mt-1 mb-0';
                label.textContent = 'Click to set as featured';

                col.appendChild(img);
                col.appendChild(label);
                container.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
