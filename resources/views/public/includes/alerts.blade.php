@if(session('messages'))
    @foreach(session('messages') as $message)
    <div id="message" class="container">
        <div class="alert alert-{{ $message['tags'] ?? 'info' }} alert-dismissible fade show" role="alert">
            {{ $message['text'] ?? $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    @endforeach
@endif
