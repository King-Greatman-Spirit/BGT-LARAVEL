@extends('admin.layouts.app')

@section('title', 'Edit Manager')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Edit Manager: {{ $manager->first_name }} {{ $manager->last_name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('hr..managers.edit', $manager) }}" method="POST">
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

                <!-- YouTube Video URL -->
                <div class="col-md-6 mb-3">
                    <label for="youtube_url" class="form-label">YouTube Video URL</label>
                    <input type="url" 
                           name="youtube_url" 
                           id="youtube_url" 
                           class="form-control @error('youtube_url') is-invalid @enderror" 
                           value="{{ old('youtube_url', $manager->youtube_url) }}"
                           placeholder="https://www.youtube.com/watch?v=...">
                    <small class="text-muted">Optional: Add a video overview (e.g., introduction video)</small>
                    @error('youtube_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- YouTube Preview -->
                @if($manager->youtube_url)
                    @php
                        $videoId = extractYouTubeId($manager->youtube_url);
                    @endphp
                    @if($videoId)
                        <div class="col-12" id="youtubePreview" style="display: block;">
                            <div class="alert alert-info">
                                <p class="mb-2"><strong>Current Video Preview:</strong></p>
                                <div class="ratio ratio-16x9" style="max-width: 560px;">
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" frameborder="0" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif

                <!-- YouTube Preview (for changes) -->
                <div class="col-12" id="youtubePreviewNew" style="display: none;">
                    <div class="alert alert-info">
                        <p class="mb-2"><strong>New Video Preview:</strong></p>
                        <div class="ratio ratio-16x9" style="max-width: 560px;">
                            <iframe id="youtubeIframe" src="" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Manager</button>
                <a href="{{ route('hr..managers.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // YouTube URL preview functionality
    document.getElementById('youtube_url').addEventListener('input', function() {
        const url = this.value.trim();
        const previewDiv = document.getElementById('youtubePreviewNew');
        const iframe = document.getElementById('youtubeIframe');
        
        if (url) {
            // Extract video ID from YouTube URL
            const videoId = extractYouTubeId(url);
            
            if (videoId) {
                iframe.src = 'https://www.youtube.com/embed/' + videoId;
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
            /(?:youtube\.com\/watch\?v=)([^&]+)/,
            /(?:youtu\.be\/)([^?]+)/,
            /(?:youtube\.com\/embed\/)([^?]+)/,
            /(?:youtube\.com\/v\/)([^?]+)/
        ];
        
        for (const pattern of patterns) {
            const match = url.match(pattern);
            if (match) {
                return match[1];
            }
        }
        return null;
    }
</script>
@endpush