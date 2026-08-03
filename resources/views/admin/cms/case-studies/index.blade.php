@extends('admin.layouts.app')

@section('title', 'Case Studies')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Case Studies</h3>
        <a href="{{ route('admin.cms.case-studies.create') }}" class="btn btn-primary float-end">Add New Case Study</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($caseStudies->count())
            <div class="table-responsive">
                <table class="table table-bordered table-datatable">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Project / Client</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($caseStudies as $caseStudy)
                        <tr>
                            <td>
                                @if($caseStudy->cover_image)
                                    <img src="{{ Storage::disk('r2')->url($caseStudy->cover_image) }}"
                                         alt="{{ $caseStudy->title }}"
                                         width="50" height="50"
                                         style="object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">No cover</span>
                                @endif
                            </td>
                            <td>{{ $caseStudy->title }}</td>
                            <td>
                                {{ $caseStudy->project?->title ?? '—' }}
                                @if($caseStudy->project?->client?->name)
                                    <div class="text-muted small">{{ $caseStudy->project->client->name }}</div>
                                @endif
                            </td>
                            <td>{{ $caseStudy->service?->name ?? '—' }}</td>
                            <td>
                                @if($caseStudy->is_published)
                                    <span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i>Published</span>
                                @else
                                    <span class="badge text-bg-secondary"><i class="bi bi-x-circle me-1"></i>Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.cms.case-studies.edit', $caseStudy) }}"
                                   class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.cms.case-studies.destroy', $caseStudy) }}"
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
            <p class="text-muted">No case studies found. <a href="{{ route('admin.cms.case-studies.create') }}">Create one</a></p>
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
