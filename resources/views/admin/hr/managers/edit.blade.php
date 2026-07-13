@extends('admin.layouts.app')

@section('title', 'Edit Manager')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Manager: {{ $manager->first_name }} {{ $manager->last_name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.hr.managers.edit', $manager) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label required">First Name</label>
                    <input type="text" 
                           name="first_name" 
                           id="first_name" 
                           class="form-control @error('first_name') is-invalid @enderror" 
                           value="{{ old('first_name', $manager->first_name) }}"
                           placeholder="Enter first name"
                           required>
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label required">Last Name</label>
                    <input type="text" 
                           name="last_name" 
                           id="last_name" 
                           class="form-control @error('last_name') is-invalid @enderror" 
                           value="{{ old('last_name', $manager->last_name) }}"
                           placeholder="Enter last name"
                           required>
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Position / Job Title -->
                <div class="col-md-6 mb-3">
                    <label for="position" class="form-label required">Position / Job Title</label>
                    <input type="text" 
                           name="position" 
                           id="position" 
                           class="form-control @error('position') is-invalid @enderror" 
                           value="{{ old('position', $manager->position) }}"
                           placeholder="e.g., Managing Director"
                           required>
                    @error('position')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            <!-- Form Buttons -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Manager</button>
                <a href="{{ route('admin.hr.managers.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection