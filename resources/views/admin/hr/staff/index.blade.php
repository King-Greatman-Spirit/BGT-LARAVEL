@extends('admin.layouts.app')

@section('title', 'Staff')

@section('content')
<div class="card">

    <div class="card-header">
        <h3 class="card-title">Manage Staff</h3>

        <a href="{{ route('admin.hr.staff.create') }}"
           class="btn btn-primary float-end">
            Add New Staff
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($staff->count())

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle table-datatable">

                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th width="90">Photo</th>
                            <th>Full Name</th>
                            <th>Position</th>
                            <th>Management</th>
                            <th>Primary Contact</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($staff as $member)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($member->image)
                                        <img src="{{ Storage::disk('r2')->url($member->image) }}" alt="{{ $member->first_name }}" style=" width:70px; height:70px; object-fit:cover; border-radius:8px;">
                                    @else
                                        <span class="text-muted">
                                            No Image
                                        </span>
                                    @endif

                                </td>
                                <td>
                                    <strong>
                                        {{ $member->first_name }}
                                        {{ $member->last_name }}
                                    </strong>
                                </td>
                                <td>{{ $member->position }}</td>
                                <td>
                                    @if($member->is_management)
                                        <span class="badge bg-success">
                                            Yes
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            No
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($member->is_primary_contact)
                                        <span class="badge bg-primary">
                                            Yes
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            No
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.hr.staff.edit', $member) }}"
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.hr.staff.destroy', $member) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete {{ $member->first_name }} {{ $member->last_name }}?')">
                                            <i class="fas fa-trash"></i>
                                            Delete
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
            <div class="text-center py-5">
                <h5>No staff members found.</h5>
                <p class="text-muted">
                    Start by creating your first staff member.
                </p>
                <a href="{{ route('admin.hr.staff.create') }}"
                   class="btn btn-primary">
                    Add First Staff Member
                </a>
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