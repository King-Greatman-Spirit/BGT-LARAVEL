@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')
<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Users</h3>

      
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($users->count())

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle table-datatable">

                    <thead class="table-light">
                        <tr>
                            <th width="70">Avatar</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th class="text-center">Admin</th>
                            <th class="text-center">Staff</th>
                            <th class="text-center">Status</th>
                            <th width="150" class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($users as $user)

                            <tr>

                                <td class="text-center">

                                    @if($user->image)
                                        <img src="{{ asset('storage/'.$user->image) }}"
                                            alt="{{ $user->first_name }}"
                                            width="50"
                                            height="50"
                                            class="rounded-circle border"
                                            style="object-fit:cover;">
                                    @else
                                        <img src="https://placehold.co/50x50?text=User"
                                            class="rounded-circle border"
                                            alt="No Image">
                                    @endif

                                </td>

                                <td>
                                    <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>
                                </td>

                                <td>{{ $user->username }}</td>

                                <td>{{ $user->email }}</td>

                                <td>{{ $user->phone_number ?? '-' }}</td>

                                <td class="text-center">
                                    @if($user->is_admin)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($user->is_staff)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($user->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this user?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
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

              <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add User
        </a>

        @else

            <div class="text-center py-5">

                <h5>No users found.</h5>

                <p class="text-muted">
                    Click the button below to create your first user.
                </p>

                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    Create User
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

