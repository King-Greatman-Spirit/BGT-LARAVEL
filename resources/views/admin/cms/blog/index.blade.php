@extends('admin.layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Blog Posts</h3>
        <a href="{{ route('admin.cms.blog.create') }}" class="btn btn-primary float-end">Add New Post</a>
        <a href="{{ route('admin.cms.blog.create') }}" class="btn btn-primary float-end">Add New Post</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($articles->count())
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Paragraphs</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                        <tr>
                            <td>
                                @if($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}"
                                         alt="{{ $article->title }}"
                                         width="50" height="50"
                                         style="object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->author?->name ?? '—' }}</td>
                            <td>{{ $article->paragraphs_count }}</td>
                            <td>
                                <a href="{{ route('admin.cms.blog.edit', $article) }}"
                                   class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.cms.blog.destroy', $article) }}"
                                      method="POST"
                                      style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $articles->links() }}
        @else
            <p class="text-muted">No blog posts found. <a href="{{ route('admin.cms.blog.create') }}">Create one</a></p>
        @endif
    </div>
</div>
@endsection