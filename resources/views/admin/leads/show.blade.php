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
                                <td></td>
                            </tr>
                            <tr>
                                <th>Email Address:</th>
                                <td>
                                    <a href="mailto:"></a>
                                </td>
                            </tr>
                            <tr>
                                <th>Phone Number:</th>
                                <td>
                                    <a href="tel:"></a>
                                </td>
                            </tr>
                            <tr>
                                <th>Job Title:</th>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Company Name:</th>
                                <td></td>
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
                                <td>#</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge "></span>
                                </td>
                            </tr>
                            <tr>
                                <th>Service Interested:</th>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Channel:</th>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Submitted Date:</th>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Last Updated:</th>
                                <td></td>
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
                        <p></p>
                    </div>
                </div>
            </div>

            <!-- Additional Details -->

            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Additional Details</h5>
                    </div>
                    <div class="card-body">
                        <p></p>
                    </div>
                </div>
            </div>


            <!-- Action Buttons -->
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <div>
                        <a href="{{ route('admin.leads.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left">Back to List</i>
                        </a>
                    </div>
                    <div>
                        <form action="" method="POST" style="display: inline-block;">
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
