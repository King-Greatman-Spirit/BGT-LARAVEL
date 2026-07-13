@extends('admin.layouts.app')

@section('title', 'Add Manager')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Create Manager</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.hr.managers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label required">First Name</label>
                    <input type="text" id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" placeholder="Enter first name" required>
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label required">Last Name</label>
                    <input type="text" id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" placeholder="Enter last name" required>
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Position / Job Title -->
                <div class="col-md-6 mb-3">
                    <label for="position" class="form-label required">Position / Job Title</label>
                    <input type="text" id="position" name="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position') }}" placeholder="Enter position/job title" required>
                    @error('position')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- YouTube Video URL -->
                <div class="col-md-6 mb-3">
                    <label for="youtube_url" class="form-label">YouTube Video URL</label>
                    <input type="url" id="youtube_url" name="youtube_url" class="form-control @error('youtube_url') is-invalid @enderror" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=...">
                    <small class="text-muted">
                        Optional: Add a video overview (e.g., an introduction video).
                    </small>
                    @error('youtube_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <!-- Form Buttons -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create Manager</button>
                <a href="{{ route('admin.hr.managers.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // YOUTUBE URL preview functionality
    document.getElementById('youtube_url').addEventListener('input', function() {
        const url = this.value.trim();
        const previewDiv = document.getElementById('youtubePreview');
        const iframe = document.getElementById('youtubeIframe');

        if (url) {
            // Extract the video ID from YouTube URL
            const videoID = extractYouTubeId(url);

            if (videoID) {
                iframe.src = 'https://www.youtube.com/embed/' + videoID;
                previewDiv.style.display = 'block';
            } else {
                previewDiv.style.display = 'none';
            }
        } else {
            previewDiv.style.display = 'none';
            iframe.src = '';
        }
    });

    // Function to extract YouTube video ID from various URL formats
    function extractYouTubeId(url) {
        const patterns = [
            /(?:youtube\.com\/watch\?v=)([^&]+)/,  // Matches standard YouTube URL
            /(?:youtu\.be\/)([^?]+)/,             // Matches shortened YouTube URL
            /(?:youtube\.com\/embed\/)([^?]+)/,    // Matches embedded YouTube URL
            /(?:youtube\.com\/v\/)([^?]+)/
        ];

        for (const pattern of patterns) {
            const match = url.match(pattern);
            if (match) {
                return match[1];
            }
        }
        return null; // Return null if no match is found
    }
</script>
@endpush
