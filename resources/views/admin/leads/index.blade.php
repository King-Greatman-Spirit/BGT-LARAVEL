@extends('admin.layouts.app')

@section('title', 'Leads')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Leads</h3>
    </div>
    <div class="card-body">
        
            <div class="table-responsive">
                <table class="table table-bordered" id="leadsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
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
                        
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <select class="form-select form-select-sm status-update" data-id="" style="width: 120px;">
                                    <option value="new">New</option>
                                    <option value="contacted">Contacted</option>
                                    <option value="qualified">Qualified</option>
                                    <option value="proposal">Proposal Sent</option>
                                    <option value="negotiation">Negotiation</option>
                                    <option value="won">Won</option>
                                    <option value="lost">Lost</option>
                                </select>
                            </td>
                            <td></td>
                            <td>
                                <a href="#" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <button class="btn btn-sm btn-danger delete-lead" data-id="" data-name="">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
            <div class="mt-3">

            </div>
        
            <div class="text-center py-4">
                <p class="text-muted mb-3">No leads found.</p>
            </div>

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