@extends('admin.layouts.app')

@section('title', 'Awards')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Awards</h3>
        <a href="{{ route('admin.company.awards.create') }}" class="btn btn-primary float-end">Add New Award</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($awards->count())
            <div class="table-responsive">
                <table class="table table-bordered table-datatable">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Award Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($awards as $award)
                        <tr>
                            <td>
                                @if($award->image)
                    <img src="{{ Storage::disk('r2')->url($award->image) }}"
                                         alt="{{ $award->name }}"
                                         width="50" height="50"
                                         style="object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $award->name }}</td>
                            <td>{{ Str::limit($award->description, 100) }}</td>
                            <td>
                                <a href="{{ route('admin.company.awards.edit', $award) }}"
                                   class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.company.awards.destroy', $award) }}"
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
            
        @else
            <p class="text-muted">No awards found. <a href="{{ route('admin.company.awards.create') }}">Create one</a></p>
        @endif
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
