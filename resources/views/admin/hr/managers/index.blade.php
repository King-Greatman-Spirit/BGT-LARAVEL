@extends('admin.layouts.app')

@section('title', 'Managers')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Managers</h3>
        <a href="{{ route('admin.hr.managers.create') }}" class="btn btn-primary float-end">Add New Manager</a>
    </div>
    <div class="card-body">
        @if($managers->count())
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Position</th>
                            <th>YouTube Video</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($managers as $manager)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $manager->first_name }} {{ $manager->last_name }}</td>
                            <td>{{ $manager->position }}</td>
                            <td>
                                @if($manager->youtube_url)
                                    <a href="{{ $manager->youtube_url }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-danger">
                                        <i class="fab fa-youtube"></i> Watch Video
                                    </a>
                                @else
                                    <span class="text-muted">No video</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.hr.managers.edit', $manager) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.hr.managers.destroy', $manager) }}" 
                                      method="POST" 
                                      style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete {{ $manager->first_name }} {{ $manager->last_name }}?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $managers->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <p class="text-muted mb-3">No managers found.</p>
                <a href="{{ route('admin.hr.managers.create') }}" class="btn btn-primary">Add First Manager</a>
            </div>
        @endif
    </div>
</div>
@endsection