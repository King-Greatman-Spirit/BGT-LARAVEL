@extends('admin.layouts.app')

@section('title', 'Create Service')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create Service</h3>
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

        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label required">Service Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label required">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" required>
                    @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Featured Image</label>
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Max size: 2MB, JPG/PNG/WEBP</small>
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Process Steps</h5>
                    <button type="button" class="btn btn-sm btn-success" id="addProcess">Add Step</button>
                </div>
                <div class="card-body" id="processesContainer">
                    <p class="text-muted" id="noProcesses">No process steps added yet.</p>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let processIndex = 0;

    document.getElementById('addProcess').addEventListener('click', function() {
        const container = document.getElementById('processesContainer');
        const noMsg = document.getElementById('noProcesses');
        if (noMsg) noMsg.remove();

        const div = document.createElement('div');
        div.className = 'card bg-light mb-3 process-step';
        div.dataset.index = processIndex;
        div.innerHTML = `
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <strong>Step #${processIndex + 1}</strong>
                    <button type="button" class="btn btn-sm btn-danger remove-process">&times;</button>
                </div>
                <div class="row">
                    <input type="hidden" name="processes[${processIndex}][order]" value="${processIndex}">
                    <div class="col-md-6 mb-2">
                        <label class="form-label small">Headline</label>
                        <input type="text" name="processes[${processIndex}][first_name]" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small">Subtitle</label>
                        <input type="text" name="processes[${processIndex}][last_name]" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12 mb-2">
                        <label class="form-label small">Description</label>
                        <textarea name="processes[${processIndex}][description]" class="form-control form-control-sm" rows="3" required></textarea>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small">Step Image</label>
                        <input type="file" name="processes[${processIndex}][image]" class="form-control form-control-sm" accept="image/*">
                    </div>
                </div>
            </div>
        `;

        div.querySelector('.remove-process').addEventListener('click', function() {
            div.remove();
            reindexProcesses();
        });

        container.appendChild(div);
        processIndex++;
    });

    function reindexProcesses() {
        const steps = document.querySelectorAll('.process-step');
        steps.forEach((step, idx) => {
            step.querySelector('strong').textContent = `Step #${idx + 1}`;
            step.querySelector('[name$="[order]"]').value = idx;
        });
    }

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
