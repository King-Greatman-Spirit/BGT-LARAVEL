@extends('admin.layouts.app')

@section('title', 'Create Blog Post')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create Blog Article</h3>
    </div>
    <div class="card-body">
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <!-- Article Title -->
                <div class="col-md-8 mb-3">
                    <label for="title" class="form-label required">Article Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Enter article title" required>
                </div>

                <!-- Article Slug -->
                <div class="col-md-4 mb-3">
                    <label for="slug" class="form-label">Article Slug</label>
                    <input type="text" name="slug"  id="slug" class="form-control" placeholder="auto-generated-from-title">
                    <small class="text-muted">Leave empty to auto-generate from title</small>
                </div>

                <!-- Author -->
                <div class="col-md-6 mb-3">
                    <label for="author_id" class="form-label required">Author</label>
                    <select name="author_id" id="author_id" class="form-control" required>
                        <option value="">Select Author</option>
                        <option value="1">John Doe</option>
                    </select>
                </div>

                <!-- Cover Image -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Cover Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">Max size: 2MB. Allowed: JPG, PNG, WEBP</small>
                    
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="previewImg" src="#" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                    </div>
                </div>
            </div>

            <!-- Paragraphs Section (Draggable Sortable with CKEditor) -->
            <div class="mt-4">
                <h4 class="mb-3">Article Paragraphs</h4>
                <small class="text-muted d-block mb-3">Drag and drop to reorder paragraphs. Each paragraph supports rich text formatting.</small>
                
                <div id="paragraphsContainer" class="sortable-container">
                    <!-- Paragraph Template -->
                    <div class="paragraph-item mb-4 p-3 border rounded" id="paragraphTemplate" style="display: none;">
                        <div class="drag-handle mb-2">
                            <i class="fas fa-grip-vertical"></i> Drag to reorder
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label required">Paragraph Content</label>
                                <textarea name="paragraphs[][paragraph_content]" class="form-control ckeditor-paragraph" rows="5" required></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Demo Paragraph 1 -->
                    <div class="paragraph-item mb-4 p-3 border rounded" data-id="">
                        <div class="drag-handle mb-2">
                            <i class="fas fa-grip-vertical"></i> Drag to reorder
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label required">Paragraph Content</label>
                                <textarea name="paragraphs[][paragraph_content]" class="form-control ckeditor-paragraph" rows="5" required>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Demo Paragraph 2 -->
                    <div class="paragraph-item mb-4 p-3 border rounded" data-id="">
                        <div class="drag-handle mb-2">
                            <i class="fas fa-grip-vertical"></i> Drag to reorder
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label required">Paragraph Content</label>
                                <textarea name="paragraphs[][paragraph_content]" class="form-control ckeditor-paragraph" rows="5" required>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</textarea>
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
                <button type="submit" class="btn btn-primary">Publish Article</button>
                <button type="button" class="btn btn-secondary">Save as Draft</button>
                <a href="{{ route('admin.cms.blog.index') }}" class="btn btn-link">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
    // Store CKEditor instances
    let editors = [];
    
    // Initialize CKEditor for existing paragraphs
    function initializeCKEditor(element) {
        ClassicEditor.create(element)
            .then(editor => {
                editors.push(editor);
            })
            .catch(error => {
                console.error(error);
            });
    }
    
    // Initialize all existing CKEditor instances
    document.querySelectorAll('.ckeditor-paragraph').forEach(textarea => {
        initializeCKEditor(textarea);
    });
    
    // Auto-generate slug from title
    document.getElementById('title').addEventListener('keyup', function() {
        const slugInput = document.getElementById('slug');
        if (!slugInput.value || slugInput.value === '') {
            let slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
        }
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
    
    // Make paragraphs sortable
    const container = document.getElementById('paragraphsContainer');
    new Sortable(container, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen'
    });
    
    // Add new paragraph
    const addParagraph = document.getElementById('addParagraph');
    const template = document.getElementById('paragraphTemplate');
    let paragraphCount = document.querySelectorAll('.paragraph-item').length;
    
    addParagraph.addEventListener('click', function() {
        const newParagraph = template.cloneNode(true);
        newParagraph.style.display = 'block';
        newParagraph.removeAttribute('id');
        newParagraph.removeAttribute('data-id');
        
        // Clear textarea value
        const textarea = newParagraph.querySelector('textarea');
        textarea.value = '';
        
        // Initialize CKEditor for new paragraph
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
