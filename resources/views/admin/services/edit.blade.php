@extends('admin.layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Service: {{ $service->name }}</h3>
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

        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label required">Service Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service->name) }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label required">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $service->slug) }}" required>
                    @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Featured Image</label>
                    @if($service->image)
                        <div class="mb-2">
                            <img src="{{ Storage::disk('r2')->url($service->image) }}" alt="Current Image" style="max-width: 100px; max-height: 100px; border-radius: 8px;">
                            <br>
                            <small class="text-muted">Current image</small>
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Leave empty to keep current image. Max size: 2MB</small>
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description', $service->description) }}</textarea>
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
                    @forelse($service->processes as $pIdx => $process)
                        <div class="card bg-light mb-3 process-step" data-index="{{ $pIdx }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>Step #{{ $pIdx + 1 }}</strong>
                                    <button type="button" class="btn btn-sm btn-danger remove-process">&times;</button>
                                </div>
                                <div class="row">
                                    <input type="hidden" name="processes[{{ $pIdx }}][id]" value="{{ $process->id }}">
                                    <input type="hidden" name="processes[{{ $pIdx }}][order]" value="{{ $pIdx }}">
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label small">Headline</label>
                                        <input type="text" name="processes[{{ $pIdx }}][first_name]" class="form-control form-control-sm" value="{{ old("processes.{$pIdx}.first_name", $process->first_name) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label small">Subtitle</label>
                                        <input type="text" name="processes[{{ $pIdx }}][last_name]" class="form-control form-control-sm" value="{{ old("processes.{$pIdx}.last_name", $process->last_name) }}" required>
                                    </div>
                                    <div class="col-12 mb-2">
                                        <label class="form-label small">Description</label>
                                        <textarea name="processes[{{ $pIdx }}][description]" class="form-control form-control-sm" rows="3" required>{{ old("processes.{$pIdx}.description", $process->description) }}</textarea>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label small">Step Image</label>
                                        @if($process->image)
                                            <div class="mb-1">
                                                <img src="{{ Storage::disk('r2')->url($process->image) }}" alt="Step Image" style="max-width: 80px; max-height: 80px; border-radius: 4px;">
                                                <br>
                                                <small class="text-muted">Current</small>
                                            </div>
                                        @endif
                                        <input type="file" name="processes[{{ $pIdx }}][image]" class="form-control form-control-sm" accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted" id="noProcesses">No process steps added yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let processIndex = {{ max($service->processes->count(), 0) }};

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

    document.querySelectorAll('.remove-process').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.process-step').remove();
            reindexProcesses();
        });
    });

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
