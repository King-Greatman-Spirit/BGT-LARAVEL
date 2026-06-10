@extends('admin.layouts.app')

@section('title', 'Edit Blog Post')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Post: {{ $post->title }}</h3>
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

        <form action="{{ route('admin.cms.blog.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label required">Article Title</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $post->title) }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label required">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $post->slug) }}" required>
                    @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="author_id" class="form-label required">Author</label>
                    <select name="author_id" id="author_id" class="form-control @error('author_id') is-invalid @enderror" required>
                        <option value="">— Select Author —</option>
                        @foreach($authors as $id => $name)
                            <option value="{{ $id }}" {{ old('author_id', $post->author_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('author_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Cover Image</label>
                    @if($post->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="Current Image" style="max-width: 100px; max-height: 100px; border-radius: 8px;">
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
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Paragraphs</h5>
                    <button type="button" class="btn btn-sm btn-success" id="addParagraph">Add Paragraph</button>
                </div>
                <div class="card-body" id="paragraphsContainer">
                    @forelse($post->paragraphs as $pIdx => $paragraph)
                        <div class="card bg-light mb-3 paragraph-item">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>Paragraph #{{ $pIdx + 1 }}</strong>
                                    <button type="button" class="btn btn-sm btn-danger remove-paragraph">&times;</button>
                                </div>
                                <input type="hidden" name="paragraphs[{{ $pIdx }}][id]" value="{{ $paragraph->id }}">
                                <input type="hidden" name="paragraphs[{{ $pIdx }}][order]" value="{{ $pIdx }}">
                                <div class="mb-2">
                                    <textarea name="paragraphs[{{ $pIdx }}][paragraph_content]" class="form-control ckeditor" rows="5">{{ old("paragraphs.{$pIdx}.paragraph_content", $paragraph->paragraph_content) }}</textarea>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted" id="noParagraphs">No paragraphs added yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Post</button>
                <a href="{{ route('admin.cms.blog.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    let paraIndex = {{ max($post->paragraphs->count(), 0) }};

    document.querySelectorAll('.ckeditor').forEach(textarea => {
        ClassicEditor.create(textarea).catch(console.error);
    });

    document.getElementById('addParagraph').addEventListener('click', function() {
        const container = document.getElementById('paragraphsContainer');
        const noMsg = document.getElementById('noParagraphs');
        if (noMsg) noMsg.remove();

        const div = document.createElement('div');
        div.className = 'card bg-light mb-3 paragraph-item';
        div.innerHTML = `
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <strong>Paragraph #${paraIndex + 1}</strong>
                    <button type="button" class="btn btn-sm btn-danger remove-paragraph">&times;</button>
                </div>
                <input type="hidden" name="paragraphs[${paraIndex}][order]" value="${paraIndex}">
                <div class="mb-2">
                    <textarea name="paragraphs[${paraIndex}][paragraph_content]" class="form-control ckeditor-new" rows="5"></textarea>
                </div>
            </div>
        `;

        div.querySelector('.remove-paragraph').addEventListener('click', function() {
            div.remove();
            reindexParagraphs();
        });

        container.appendChild(div);

        const textarea = div.querySelector('.ckeditor-new');
        textarea.classList.remove('ckeditor-new');
        textarea.classList.add('ckeditor');

        ClassicEditor.create(textarea).catch(console.error);

        paraIndex++;
    });

    function reindexParagraphs() {
        const items = document.querySelectorAll('.paragraph-item');
        items.forEach((item, idx) => {
            item.querySelector('strong').textContent = `Paragraph #${idx + 1}`;
            item.querySelector('[name$="[order]"]').value = idx;
        });
    }

    document.querySelectorAll('.remove-paragraph').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.paragraph-item').remove();
            reindexParagraphs();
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
