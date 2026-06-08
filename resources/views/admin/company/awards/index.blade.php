@extends('admin.layouts.app')

@section('title', 'Awards')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Awards</h3>
        <a href="{{ route('admin.company.awards.create') }}" class="btn btn-primary float-end">Add New Award</a>
    </div>
    <div class="card-body">
        
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Award Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <tr>
                            <td>

                                <img src="" 
                                        width="50" height="50" 
                                        style="object-fit: cover; border-radius: 8px;">
                            
                                <span class="text-muted">No image</span>

                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                <a href="" 
                                   class="btn btn-sm btn-info">Edit</a>
                                <form action="" 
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
                        
                    </tbody>
                </table>
            </div>
            <p class="text-muted">No awards found. <a href="{{ route('admin.company.awards.create') }}">Create one</a></p>
    </div>
</div>
@endsection