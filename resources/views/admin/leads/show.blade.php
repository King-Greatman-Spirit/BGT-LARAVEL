@extends('admin.layouts.app')

@section('title', 'Lead Details')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Lead Details</h3>
        <div>
            <a href="{{ route('admin.leads.index') }}" class="btn btn-secondary float-end">
                <i class="fas fa-arrow-left"></i> Back to Leads
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <!-- Personal Information -->
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="35%">Full Name:</th>
                                <td>{{ $lead->full_name }}</td>
                            </tr>
                            <tr>
                                <th>Email Address:</th>
                                <td>
                                    <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                                </td>
                            </tr>
                            <tr>
                                <th>Phone Number:</th>
                                <td>
                                    @if ($lead->phone_number)
                                        <a href="tel:{{ $lead->phone_number }}">{{ $lead->phone_number }}</a>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Job Title:</th>
                                <td>{{ $lead->job_title ?? 'Not provided' }}</td>
                            </tr>
                            <tr>
                                <th>Company Name:</th>
                                <td>{{ $lead->company_name ?? 'Not provided' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Lead Information -->
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Lead Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="35%">Lead ID:</th>
                                <td>#{{ $lead->id }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @php
                                        $badgeClass = match($lead->status) {
                                            'New' => 'badge bg-primary',
                                            'Contacted' => 'badge bg-info',
                                            'Qualified' => 'badge bg-success',
                                            'Proposal Sent' => 'badge bg-warning',
                                            'Negotiation' => 'badge bg-secondary',
                                            'Won' => 'badge bg-success',
                                            'Lost' => 'badge bg-danger',
                                            default => 'badge bg-secondary',
                                        };
                                    @endphp
                                    <span class="{{ $badgeClass }}">{{ $lead->status }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Service Interested:</th>
                                <td>{{ $lead->service_requested ?? 'Not specified' }}</td>
                            </tr>
                            <tr>
                                <th>Channel:</th>
                                <td>{{ $lead->channel ?? 'Not specified' }}</td>
                            </tr>
                            <tr>
                                <th>Submitted Date:</th>
                                <td>{{ $lead->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated:</th>
                                <td>{{ $lead->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Message -->
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Message</h5>
                    </div>
                    <div class="card-body">
                        <p>{{ $lead->message }}</p>
                    </div>
                </div>
            </div>

            <!-- Additional Details -->
            @if ($lead->service_requested || $lead->channel)
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Additional Details</h5>
                    </div>
                    <div class="card-body">
                        <p>No additional details provided.</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <div>
                        <a href="{{ route('admin.leads.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                    <div>
                        <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this lead?')">
                                <i class="fas fa-trash"></i> Delete Lead
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
