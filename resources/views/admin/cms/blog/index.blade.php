@extends('admin.layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Blog Posts</h3>
        <a href="{{ route('admin.cms.blog.create') }}" class="btn btn-primary float-end">Add New Post</a>
    </div>
    <div class="card-body">
        
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Cover Image</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <tr>
                            <td>
                                <img src="#">
                                <span class="text-muted">No image</span>
                            </td>
                            <td>
                                <span class="badge bg-success">Published</span>
                                <span class="badge bg-warning">Draft</span>
                            </td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">Edit</a>
                                <form action="#" style="display: inline-block;">
                                    <button type="submit" 
                                        class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Are you sure?')">Delete</button>  
                                </form>                                    
                        </td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
            
        
            <p class="text-muted">No blog posts found. <a href="{{ route('admin.cms.blog.create') }}">Create one</a></p>
        
    </div>
</div>
@endsection