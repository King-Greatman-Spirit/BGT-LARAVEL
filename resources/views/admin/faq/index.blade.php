@extends('admin.layouts.app')

@section('title', 'FAQ')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">FAQ</h3>
        <div>
            <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                Add New Category
            </button>
            <button type="button" class="btn btn-success float-end me-2" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                Add New Question
            </button>
        </div>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="accordion" id="faqAccordion">
            @forelse ($categories as $category)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $category->id }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $category->id }}" aria-expanded="false" aria-controls="collapse{{ $category->id }}">
                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                <span>{{ $category->name }}</span>
                                <div>
                                    <button class="btn btn-sm btn-info me-1 edit-category" data-id="{{ $category->id }}" data-name="{{ $category->name }}" data-slug="{{ $category->slug }}" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-category" data-id="{{ $category->id }}" data-name="{{ $category->name }}">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse{{ $category->id }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            @forelse ($category->questions as $question)
                                <div class="list-group">
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-2">{{ $question->question }}</h6>
                                                <div class="answer-text">{!! $question->answer !!}</div>
                                            </div>
                                            <div class="ms-3">
                                                <button class="btn btn-sm btn-info edit-question"
                                                    data-id="{{ $question->id }}"
                                                    data-category-id="{{ $question->category_id }}"
                                                    data-question="{{ $question->question }}"
                                                    data-answer="{{ $question->answer }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editQuestionModal">
                                                    <i class="fas fa-edit"></i> edit
                                                </button>
                                                <form action="{{ route('admin.faq.questions.destroy', $question->id) }}" method="POST" class="btn btn-sm btn-danger delete-question mt-1" data-id="{{ $question->id }}" data-question="{{ $question->question }}" >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this question?')">
                                                        <i class="fas fa-trash"></i> delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">No questions in this category yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4">
                    <p class="text-muted mb-3">No FAQ categories found.</p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        Create First Category
                    </button>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.faq.categories.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add FAQ Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="category_name" class="form-label required">Category Name</label>
                        <input type="text" name="name" id="category_name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category_slug" class="form-label">Slug</label>
                        <input type="text" name="slug" id="category_slug" class="form-control" placeholder="auto-generated from name">
                        <small class="text-muted">Leave empty to auto-generate from category name</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="" method="POST" id="editCategoryForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit FAQ Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_category_name" class="form-label required">Category Name</label>
                        <input type="text" name="name" id="edit_category_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_slug" class="form-label">Slug</label>
                        <input type="text" name="slug" id="edit_category_slug" class="form-control">
                        <small class="text-muted">Leave empty to auto-generate from category name</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.faq.questions.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add FAQ Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="question_category_id" class="form-label required">Category</label>
                        <select name="category_id" id="question_category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="question_text" class="form-label required">Question</label>
                        <input type="text" name="question" id="question_text" class="form-control @error('question') is-invalid @enderror" value="{{ old('question') }}" required>
                        @error('question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="answer_text" class="form-label required">Answer</label>
                        <textarea name="answer" id="answer_text" class="form-control ckeditor" rows="5" required>{{ old('answer') }}</textarea>
                        @error('answer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Question Modal -->
<div class="modal fade" id="editQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="" method="POST" id="editQuestionForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit FAQ Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_question_category_id" class="form-label required">Category</label>
                        <select name="category_id" id="edit_question_category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_question_text" class="form-label required">Question</label>
                        <input type="text" name="question" id="edit_question_text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_answer_text" class="form-label required">Answer</label>
                        <textarea name="answer" id="edit_answer_text" class="form-control ckeditor-edit" rows="5" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Category Form (Hidden) -->
<form id="deleteCategoryForm" action="" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Delete Question Form (Hidden) -->
<form id="deleteQuestionForm" action="" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('.table-datatable')) {
            $('.table-datatable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                pageLength: 10,
                lengthMenu: [[3, 5, 10, 25, 50, 100], [3, 5, 10, 25, 50, 100]],
                dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                     "<'row'<'col-sm-12'tr>>" +
                     "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
            });
        }
    });
</script>
@endpush
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    let answerEditor = null;
    let editAnswerEditor = null;
    
    // Initialize CKEditor when modals are shown
    $('#addQuestionModal').on('shown.bs.modal', function () {
        if (answerEditor) {
            answerEditor.destroy();
        }
        ClassicEditor.create(document.querySelector('#answer_text'))
            .then(editor => {
                answerEditor = editor;
            })
            .catch(error => console.error(error));
    });
    
    $('#editQuestionModal').on('shown.bs.modal', function () {
        if (editAnswerEditor) {
            editAnswerEditor.destroy();
        }
        ClassicEditor.create(document.querySelector('#edit_answer_text'))
            .then(editor => {
                editAnswerEditor = editor;
            })
            .catch(error => console.error(error));
    });
    
    // Cleanup CKEditor when modals are hidden
    $('#addQuestionModal').on('hidden.bs.modal', function () {
        if (answerEditor) {
            answerEditor.destroy();
            answerEditor = null;
        }
    });
    
    $('#editQuestionModal').on('hidden.bs.modal', function () {
        if (editAnswerEditor) {
            editAnswerEditor.destroy();
            editAnswerEditor = null;
        }
    });
    
    // Auto-generate slug for category
    $('#category_name').on('keyup', function() {
        const slugInput = $('#category_slug');
        if (!slugInput.val() || slugInput.val() === '') {
            let slug = $(this).val()
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.val(slug);
        }
    });
    
    $('#edit_category_name').on('keyup', function() {
        const slugInput = $('#edit_category_slug');
        if (!slugInput.val() || slugInput.val() === '') {
            let slug = $(this).val()
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.val(slug);
        }
    });
    
    // Edit Category - Populate modal
    $('.edit-category').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const slug = $(this).data('slug');
        
        $('#edit_category_name').val(name);
        $('#edit_category_slug').val(slug);
        $('#editCategoryForm').attr('action', '/admin/faq/categories/' + id);
    });
    
    // Edit Question - Populate modal
    $('.edit-question').on('click', function() {
        const id = $(this).data('id');
        const categoryId = $(this).data('category-id');
        const question = $(this).data('question');
        const answer = $(this).data('answer');
        
        $('#edit_question_category_id').val(categoryId);
        $('#edit_question_text').val(question);
        $('#edit_answer_text').val(answer);
        
        if (editAnswerEditor) {
            editAnswerEditor.setData(answer);
        }
        
        $('#editQuestionForm').attr('action', '/admin/faq/questions/' + id);
    });
    
    // Delete Category
    $('.delete-category').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        if (confirm(`Are you sure you want to delete category "${name}" and all its questions?`)) {
            $('#deleteCategoryForm').attr('action', '/admin/faq/categories/' + id);
            $('#deleteCategoryForm').submit();
        }
    });
    
    // Delete Question
    $('.delete-question').on('click', function() {
        const id = $(this).data('id');
        const question = $(this).data('question');
        
        if (confirm(`Are you sure you want to delete question "${question}"?`)) {
            $('#deleteQuestionForm').attr('action', '/admin/faq/questions/' + id);
            $('#deleteQuestionForm').submit();
        }
    });
</script>

<style>
    .answer-text {
        font-size: 14px;
        color: #666;
        line-height: 1.6;
    }
    .accordion-button:not(.collapsed) {
        background-color: #f8f9fa;
        color: #000;
    }
    .accordion-button .btn {
        z-index: 1;
    }
    .accordion-button::after {
        margin-left: auto;
    }
    .list-group-item {
        border-left: none;
        border-right: none;
    }
    .list-group-item:first-child {
        border-top: none;
    }
    .list-group-item:last-child {
        border-bottom: none;
    }
    .required:after {
        content: " *";
        color: red;
    }
</style>
@endpush
