@extends('admin.layouts.app')

@section('title', 'Edit Case Study')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Case Study: {{ $caseStudy->title }}</h3>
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

        <form action="{{ route('admin.cms.case-studies.update', $caseStudy) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label required">Case Study Title</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $caseStudy->title) }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label required">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $caseStudy->slug) }}" required>
                    @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="project_id" class="form-label required">Project</label>
                    <select name="project_id" id="project_id" class="form-control @error('project_id') is-invalid @enderror" required>
                        <option value="">— Select Project —</option>
                        @foreach($projects as $id => $title)
                            <option value="{{ $id }}" {{ old('project_id', $caseStudy->project_id) == $id ? 'selected' : '' }}>{{ $title }}</option>
                        @endforeach
                    </select>
                    @error('project_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="service_id" class="form-label">Service (optional)</label>
                    <select name="service_id" id="service_id" class="form-control @error('service_id') is-invalid @enderror">
                        <option value="">— Select Service —</option>
                        @foreach($services as $id => $name)
                            <option value="{{ $id }}" {{ old('service_id', $caseStudy->service_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('service_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="cover_image" class="form-label">Cover Image</label>
                    @if($caseStudy->cover_image)
                        <div class="mb-2">
                            <img src="{{ Storage::disk('r2')->url($caseStudy->cover_image) }}" alt="Current Cover" style="max-width: 100px; max-height: 100px; border-radius: 8px;">
                            <br>
                            <small class="text-muted">Current cover</small>
                        </div>
                    @endif
                    <input type="file" name="cover_image" id="cover_image" class="form-control @error('cover_image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Leave empty to keep current image. Max size: 4MB, JPG/PNG/WEBP</small>
                    @error('cover_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="outcome" class="form-label">Outcome (key metric)</label>
                    <input type="text" name="outcome" id="outcome" class="form-control @error('outcome') is-invalid @enderror" value="{{ old('outcome', $caseStudy->outcome) }}" placeholder="e.g. 30% Cost Reduction">
                    @error('outcome')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label for="summary" class="form-label required">Summary</label>
                    <textarea name="summary" id="summary" rows="3" class="form-control @error('summary') is-invalid @enderror" required>{{ old('summary', $caseStudy->summary) }}</textarea>
                    <small class="text-muted">Short excerpt shown on listing cards (max 500 characters).</small>
                    @error('summary')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3 form-check form-switch">
                <input type="checkbox" name="is_published" value="1" id="is_published" class="form-check-input" {{ old('is_published', $caseStudy->is_published) ? 'checked' : '' }}>
                <label for="is_published" class="form-check-label">Publish case study</label>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Case Study Content</h5>
                </div>
                <div class="card-body">
                    <textarea name="content" id="content" class="form-control">{{ old('content', $caseStudy->content) }}</textarea>
                    @error('content')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Case Study</button>
                <a href="{{ route('admin.cms.case-studies.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    ClassicEditor.create(document.querySelector('#content')).catch(console.error);

    document.getElementById('title').addEventListener('input', function() {
        const slug = document.getElementById('slug');
        if (!slug.dataset.manual) {
            slug.value = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    });

    document.getElementById('slug').addEventListener('input', function() {
        this.dataset.manual = '1';
    });

    document.getElementById('cover_image').addEventListener('change', function(e) {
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
