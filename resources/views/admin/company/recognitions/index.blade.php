@extends('admin.layouts.app')

@section('title', 'Recognitions')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recognitions</h3>
        <a href="{{ route('admin.company.recognitions.create') }}" class="btn btn-primary float-end">Add New Recognition</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Recognition Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <img src="#" 
                                 width="50" height="50" 
                                 style="object-fit: cover; border-radius: 8px;">
                        </td>
                        <td>Sample Recognition Name</td>
                        <td>Sample description text goes here...</td>
                        <td>
                            <button class="btn btn-sm btn-info">Edit</button>
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Demo Pagination
        <div class="d-flex justify-content-end mt-3">
            <nav>
                <ul class="pagination">
                    <li class="page-item disabled">
                        <span class="page-link">Previous</span>
                    </li>
                    <li class="page-item active">
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div> -->
    </div>
</div>
@endsection