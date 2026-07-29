@extends('admin.layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Gallery</h3>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary float-end">Add New Image</a>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @forelse ($items as $item)
            @if ($loop->first)
                <div class="table-responsive">
                    <table class="table table-bordered table-datatable">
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
            @endif
                            <tr>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ Storage::disk('r2')->url($item->image) }}" alt="{{ $item->title }}" width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $item->title }}</td>
                                <td>
                                    @php
                                        $badgeClass = match($item->event_type) {
                                            'Industry Awards & Recognitions' => 'badge bg-primary',
                                            'Celebrating Our Excellence' => 'badge bg-success',
                                            'Site Visits & Field Operations' => 'badge bg-info',
                                            'BGT Executives at Conferences' => 'badge bg-warning',
                                            'BGT Base Visit Highlights' => 'badge bg-danger',
                                            'Celebrating Distinction' => 'badge bg-dark',
                                            default => 'badge bg-secondary',
                                        };
                                    @endphp
                                    <span class="{{ $badgeClass }}">{{ $item->event_type }}</span>
                                </td>
                                <td>{{ $item->date->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-sm btn-info">Edit</a>
                                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
            @if ($loop->last)
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    
                </div>
            @endif
        @empty
            <div class="text-center py-4">
                <p class="text-muted mb-3">No gallery images found.</p>
                <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">Add New Image</a>
            </div>
        @endforelse
    </div>
</div>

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
