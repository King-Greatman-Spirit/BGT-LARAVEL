@extends('admin.layouts.app')

@section('title', 'Clients')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Clients</h3>
        <a href="{{ route('admin.projects.clients.create') }}" class="btn btn-primary float-end">Add New Client</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($clients->count())
            <div class="table-responsive">
                <table class="table table-bordered table-datatable">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Website Link</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td>
                                @if($client->logo)
                                    <img src="{{ Storage::disk('r2')->url($client->logo) }}"
                                         alt="{{ $client->name }}"
                                         width="50" height="50"
                                         style="object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">No logo</span>
                                @endif
                            </td>
                            <td>{{ $client->name }}</td>
                            <td>{{ $client->slug }}</td>
                            <td>
                                @if($client->link)
                                    <a href="{{ $client->link }}" target="_blank">{{ $client->link }}</a>
                                @else
                                    <span class="text-muted">No link</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.clients.edit', $client) }}"
                                   class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.projects.clients.destroy', $client) }}"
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
            <p class="text-muted">No clients found. <a href="{{ route('admin.projects.clients.create') }}">Create one</a></p>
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
