@extends('admin.layouts.app')

@section('title', 'Leads')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Leads</h3>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @forelse ($leads as $lead)
            @if ($loop->first)
                <div class="table-responsive">
                    <table class="table table-bordered table-datatable" id="leadsTable">
                        <thead>
                            <tr>
                                <!-- <th>ID</th> -->
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Company</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
            @endif
                            <tr>
                                <!-- <td>#{{ $lead->id }}</td> -->
                                <td>{{ $lead->full_name }}</td>
                                <td>{{ $lead->email }}</td>
                                <td>{{ $lead->phone_number ?? '-' }}</td>
                                <td>{{ $lead->company_name ?? '-' }}</td>
                                <td>{{ $lead->service_requested ?? '-' }}</td>
                                <td>
                                    <select class="form-select form-select-sm status-update" data-id="{{ $lead->id }}" style="width: 140px;">
                                        <option value="New" {{ $lead->status == 'New' ? 'selected' : '' }}>New</option>
                                        <option value="Contacted" {{ $lead->status == 'Contacted' ? 'selected' : '' }}>Contacted</option>
                                        <option value="Qualified" {{ $lead->status == 'Qualified' ? 'selected' : '' }}>Qualified</option>
                                        <option value="Proposal Sent" {{ $lead->status == 'Proposal Sent' ? 'selected' : '' }}>Proposal Sent</option>
                                        <option value="Negotiation" {{ $lead->status == 'Negotiation' ? 'selected' : '' }}>Negotiation</option>
                                        <option value="Won" {{ $lead->status == 'Won' ? 'selected' : '' }}>Won</option>
                                        <option value="Lost" {{ $lead->status == 'Lost' ? 'selected' : '' }}>Lost</option>
                                    </select>
                                </td>
                                <td>{{ $lead->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.leads.show', $lead) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <button class="btn btn-sm btn-danger delete-lead" data-id="{{ $lead->id }}" data-name="{{ $lead->full_name }}">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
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
                <p class="text-muted mb-3">No leads found.</p>
            </div>
        @endforelse

    </div>
</div>

<!-- Delete Lead Form (Hidden) -->
 <form id="deleteLeadForm" action="" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
 </form>

@push('scripts')
<script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('.table-datatable')) {
            $('.table-datatable').DataTable({
                pageLength: 10,
                lengthMenu: [[3, 5, 10, 25, 50, 100], [3, 5, 10, 25, 50, 100]]
            });
        }
    });
</script>
@endpush
@endsection

@push('scripts')
<script>
    // Status update functionality
    $('.status-update').on('change', function() {
        const leadId = $(this).data('id');
        const newStatus = $(this).val();
        const selectElement = $(this);
        
        $.ajax({
            url: '/admin/leads/' + leadId + '/status',
            method: 'PATCH',
            data: {
                _token: '{{ csrf_token() }}',
                status: newStatus
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Status updated successfully');
                } else {
                    selectElement.val(selectElement.data('original-status'));
                    toastr.error('Failed to update status');
                }
            },
            error: function(xhr) {
                selectElement.val(selectElement.data('original-status'));
                toastr.error('An error occurred');
            }
        });
    });
    
    // Store original status on focus
    $('.status-update').on('focus', function() {
        $(this).data('original-status', $(this).val());
    });
    
    // Delete lead functionality
    $('.delete-lead').on('click', function() {
        const leadId = $(this).data('id');
        const leadName = $(this).data('name');
        
        if (confirm(`Are you sure you want to delete lead "${leadName}"? This action cannot be undone.`)) {
            $('#deleteLeadForm').attr('action', '/admin/leads/' + leadId);
            $('#deleteLeadForm').submit();
        }
    });
</script>

<style>
    .status-update {
        cursor: pointer;
        font-size: 12px;
        padding: 4px 8px;
    }
    .table td {
        vertical-align: middle;
    }
    .btn-sm {
        margin: 0 2px;
    }
</style>
@endpush
