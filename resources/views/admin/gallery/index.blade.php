@extends('admin.layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Gallery</h3>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary float-end">Add New Image(s)</a>
    </div>
    <div class="card-body">
        
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Event Type</th>
                            <th>Event Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                
                                    <img src="#" width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                                
                                    <span class="text-muted">No Image</span>
                                
                            </td>
                            <td></td>
                            <td>
                                
                                    <!-- $badgeClass = match($gallery-event_type) {
                                        'Conference' => 'badge bg-primary',
                                        'Site Visit' => 'badge bg-info',
                                        'Base Visit' => 'badge bg-warning',
                                        'HandShakes' => 'badge bg-success',
                                        default => 'badge bg-secondary',
                                    }; -->
                                
                                <span class=""></span>    
                            </td>
                            <td></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">Edit</a>
                                <form action="#" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?')">Delete</button>
                                </form>
                            </td>  
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                
            </div>

            <div class="text-center py-4">
                <p class="text-muted mb-3">No gallery images found.</p>
                <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">Add New Image(s)</a>
            </div>
        
    </div>
</div>
@endsection
