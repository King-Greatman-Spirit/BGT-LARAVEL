@extends('admin.layouts.app')

@section('title', 'Partners')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Partners</h3>
        <a href="{{ route('admin.projects.partners.create') }}" class="btn btn-primary float-end">Add New Partner</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($partners->count())
            <div class="table-responsive">
                <table class="table table-bordered table-datatable">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Website</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partners as $partner)
                        <tr>
                            <td>
                                @if($partner->logo)
                                    <img src="{{ Storage::disk('r2')->url($partner->logo) }}"
                                         alt="{{ $partner->name }}"
                                         width="50" height="50"
                                         style="object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">No logo</span>
                                @endif
                            </td>
                            <td>{{ $partner->name }}</td>
                            <td>
                                @if($partner->link)
                                    <a href="{{ $partner->link }}" target="_blank">{{ $partner->link }}</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.partners.edit', $partner) }}"
                                   class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.projects.partners.destroy', $partner) }}"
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
            <p class="text-muted">No partners found. <a href="{{ route('admin.projects.partners.create') }}">Create one</a></p>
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
