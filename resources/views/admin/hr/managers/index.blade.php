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
                <table class="table table-bordered table-datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Position</th>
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
                
            </div>
        @else
            <div class="text-center py-4">
                <p class="text-muted mb-3">No managers found.</p>
                <a href="{{ route('admin.hr.managers.create') }}" class="btn btn-primary">Add First Manager</a>
            </div>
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