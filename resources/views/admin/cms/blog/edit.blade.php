@extends('admin.layouts.app')

@section('title', 'Edit Blog Post')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Blog Article: 10 Tips for Better Writing</h3>
    </div>
    <div class="card-body">
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <!-- Article Title -->
                <div class="col-md-8 mb-3">
                    <label for="title" class="form-label required">Article Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="10 Tips for Better Writing" required>  
                </div>

                <!-- Article Slug -->
                <div class="col-md-4 mb-3">
                    <label for="slug" class="form-label">Article Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control" value="10-tips-for-better-writing">
                    <small class="text-muted">Custom slug - can be manually overridden</small>
                </div>

                <!-- Author -->
                <div class="col-md-6 mb-3">
                    <label for="author_id" class="form-label required">Author</label>
                    <select name="author_id" id="author_id" class="form-control" required>
                        <option value="">Select Author</option>
                        <option value="1" selected>John Doe</option>
                    </select>
                </div>

                <!-- Cover Image -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Cover Image</label>
                    
                    <!-- Current Image Display -->
                    <div class="mb-2">
                        <img src="#" alt="Current Cover Image" style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                        <br>
                        <small class="text-muted">Current cover image</small>
                    </div>
                    
                    <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">Leave empty to keep current image. Max size: 2MB</small>
                    
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>
            </div>

            <!-- Paragraphs Section with Existing IDs -->
            <div class="mt-4">
                <h4 class="mb-3">Article Paragraphs</h4>
                <small class="text-muted d-block mb-3">Drag and drop to reorder paragraphs.</small>
                
                <div id="paragraphsContainer" class="sortable-container">
                    <!-- Existing Paragraph 1 (with ID) -->
                    <div class="paragraph-item mb-4 p-3 border rounded" data-id="1">
                        <input type="hidden" name="paragraphs[][id]" value="1">
                        <div class="drag-handle mb-2">
                            <i class="fas fa-grip-vertical"></i> Drag to reorder
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label required">Paragraph Content</label>
                                <textarea name="paragraphs[][paragraph_content]" class="form-control ckeditor-paragraph" rows="5" required>Writing is a skill that requires consistent practice. Here are some proven tips to improve your writing immediately.</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Existing Paragraph 2 (with ID) -->
                    <div class="paragraph-item mb-4 p-3 border rounded" data-id="2">
                        <input type="hidden" name="paragraphs[][id]" value="2">
                        <div class="drag-handle mb-2">
                            <i class="fas fa-grip-vertical"></i> Drag to reorder
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label required">Paragraph Content</label>
                                <textarea name="paragraphs[][paragraph_content]" class="form-control ckeditor-paragraph" rows="5" required>First, read your work aloud. This helps identify awkward phrasing and improves flow. Second, eliminate unnecessary words.</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Existing Paragraph 3 (with ID) -->
                    <div class="paragraph-item mb-4 p-3 border rounded" data-id="3">
                        <input type="hidden" name="paragraphs[][id]" value="3">
                        <div class="drag-handle mb-2">
                            <i class="fas fa-grip-vertical"></i> Drag to reorder
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label required">Paragraph Content</label>
                                <textarea name="paragraphs[][paragraph_content]" class="form-control ckeditor-paragraph" rows="5" required>Remember to show, don't tell. Use concrete examples to illustrate your points rather than abstract statements.</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="button" id="addParagraph" class="btn btn-sm btn-info mt-2">
                    <i class="fas fa-plus me-1"></i>Add Paragraph
                </button>
            </div>

            <!-- Form Buttons -->
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Article</button>
                <button type="button" class="btn btn-danger">Delete</button>
                <a href="{{ route('admin.cms.blog.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
    let editors = [];
    
    function initializeCKEditor(element) {
        ClassicEditor.create(element)
            .then(editor => {
                editors.push(editor);
            })
            .catch(error => console.error(error));
    }
    
    // Initialize existing CKEditor instances
    document.querySelectorAll('.ckeditor-paragraph').forEach(textarea => {
        initializeCKEditor(textarea);
    });
    
    // Auto-generate slug from title
    document.getElementById('title').addEventListener('keyup', function() {
        const slugInput = document.getElementById('slug');
        if (!slugInput.value || slugInput.getAttribute('data-auto') === 'true') {
            let slug = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            slugInput.value = slug;
            slugInput.setAttribute('data-auto', 'true');
        }
    });
    
    // Manual slug override detection
    document.getElementById('slug').addEventListener('keyup', function() {
        this.setAttribute('data-auto', 'false');
    });
    
    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('previewImg').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Make sortable
    const container = document.getElementById('paragraphsContainer');
    new Sortable(container, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen'
    });
    
    // Add new paragraph (without ID for new records)
    const addParagraph = document.getElementById('addParagraph');
    const template = document.getElementById('paragraphTemplate');
    
    // Create template dynamically
    function createParagraphTemplate() {
        const div = document.createElement('div');
        div.className = 'paragraph-item mb-4 p-3 border rounded';
        div.innerHTML = `
            <div class="drag-handle mb-2">
                <i class="fas fa-grip-vertical"></i> Drag to reorder
            </div>
            <div class="row">
                <div class="col-12">
                    <label class="form-label required">Paragraph Content</label>
                    <textarea name="paragraphs[][paragraph_content]" class="form-control ckeditor-paragraph-new" rows="5" required></textarea>
                </div>
            </div>
        `;
        return div;
    }
    
    addParagraph.addEventListener('click', function() {
        const newParagraph = createParagraphTemplate();
        const textarea = newParagraph.querySelector('.ckeditor-paragraph-new');
        textarea.classList.remove('ckeditor-paragraph-new');
        textarea.classList.add('ckeditor-paragraph');
        
        initializeCKEditor(textarea);
        container.appendChild(newParagraph);
    });
</script>

<style>
    .drag-handle {
        cursor: move;
        background-color: #f8f9fa;
        padding: 8px;
        border-radius: 4px;
        user-select: none;
    }
    .drag-handle i {
        margin-right: 8px;
        color: #6c757d;
    }
    .sortable-ghost {
        opacity: 0.4;
        background-color: #e9ecef;
    }
    .sortable-chosen {
        background-color: #fff3cd;
    }
    .paragraph-item {
        background-color: #ffffff;
        transition: all 0.3s ease;
    }
    .paragraph-item:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
</style>
@endpush
