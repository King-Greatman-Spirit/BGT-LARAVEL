@extends('admin.layouts.app')

@section('title', 'Authors')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Authors</h3>
        <a href="{{ route('admin.cms.authors.create') }}" class="btn btn-primary float-end">Add Author</a>
    </div>
    <div class="card-body">
        
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>Avatar</tr>
                        <tr>Author Name</tr>
                        <tr>Linked User</tr>
                        <tr>Biography</tr>
                        <tr>Actions</tr>
                    </thead>
                    <tbody>
                    
                        <tr>
                            <td>
                                
                                <img src="#">
                                
                                    <span class=text-muted">No avatar</span>
                                
                            </td>
                            <td></td>
                            <td>
                               
                                    <span class="text-muted">No linked user</span>
                               
                            </td>
                            <td></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">Edit</a>
                                <form action="#" method="POST" style="display: inline-block;">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this author?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
            
        
            <p class="text-muted">No authors found. <a href="{{ route('admin.cms.authors.create') }}">Create one</a></p>
        
    </div>
</div>
@endsection
