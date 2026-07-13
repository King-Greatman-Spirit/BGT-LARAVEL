@extends('admin.layouts.app')

@section('title', 'Leads')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Leads</h3>
    </div>

    <div class="card-body">

        @if($leads->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Company</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($leads as $lead)
                            <tr>
                                <td>{{ $lead->id }}</td>
                                <td>{{ $lead->full_name }}</td>
                                <td>{{ $lead->email }}</td>
                                <td>{{ $lead->phone_number }}</td>
                                <td>{{ $lead->company_name ?? '-' }}</td>
                                <td>{{ $lead->service_requested ?? '-' }}</td>

                                <td>
                                    <form action="{{ route('admin.leads.status', $lead) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                class="form-select form-select-sm"
                                                onchange="this.form.submit()">

                                            <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New</option>

                                            <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>
                                                Contacted
                                            </option>

                                            <option value="qualified" {{ $lead->status == 'qualified' ? 'selected' : '' }}>
                                                Qualified
                                            </option>

                                            <option value="proposal" {{ $lead->status == 'proposal' ? 'selected' : '' }}>
                                                Proposal Sent
                                            </option>

                                            <option value="negotiation" {{ $lead->status == 'negotiation' ? 'selected' : '' }}>
                                                Negotiation
                                            </option>

                                            <option value="won" {{ $lead->status == 'won' ? 'selected' : '' }}>
                                                Won
                                            </option>

                                            <option value="lost" {{ $lead->status == 'lost' ? 'selected' : '' }}>
                                                Lost
                                            </option>

                                        </select>
                                    </form>
                                </td>

                                <td>{{ $lead->created_at->format('d M Y') }}</td>

                                <td>

                                    <a href="{{ route('admin.leads.show', $lead) }}"
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>

                                    <form action="{{ route('admin.leads.destroy', $lead) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this lead?')">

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
                {{ $leads->links() }}
            </div>

        @else

            <div class="text-center py-5">
                <h5 class="text-muted">No leads found.</h5>
            </div>

        @endif

    </div>
</div>

<!-- Delete Lead Form (Hidden) -->
 <form id="deleteLeadForm" action="" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
 </form>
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
                    // Show success message
                    toastr.success('Status updated successfully');
                } else {
                    // Revert select on error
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