@extends('admin.layouts.app')

@section('title', 'Edit Recognition')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Recognition: {{ $recognition->name }}</h3>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.company.recognitions.update', $recognition) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label required">Recognition Name</label>
                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $recognition->name) }}"
                           placeholder="Enter recognition name"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Recognition Image</label>

                    @if($recognition->image)
                        <div class="mb-2">
                            <img src="{{ Storage::disk('r2')->url($recognition->image) }}"
                                 alt="Current Recognition Image"
                                 style="max-width: 100px; max-height: 100px; border-radius: 8px;">
                            <br>
                            <small class="text-muted">Current image</small>
                        </div>
                    @endif

                    <input type="file"
                           name="image"
                           id="image"
                           class="form-control @error('image') is-invalid @enderror"
                           accept="image/*">
                    <small class="text-muted">Leave empty to keep current image. Max size: 2MB, square recommended</small>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description"
                              id="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="5"
                              placeholder="Enter recognition description">{{ old('description', $recognition->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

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
