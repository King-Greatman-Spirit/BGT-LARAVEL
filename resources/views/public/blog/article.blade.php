@extends('public.layouts.base')
@section('title', $article->title ?? 'Article')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/article.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">News &amp; Media</span>
    </div>
    <h2 class="breadcrumbs-custom__title">{{ $article->title ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('blog') }}">News & Media</a></li>
      <li class="active">{{ $article->title ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="bgt-article bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-article__grid">

      <div class="bgt-article__main">
        <div class="bgt-article__card">
          <div class="bgt-article__image-wrap">
            <img src="{{ Storage::disk('r2')->url($article->image) }}" loading="lazy" alt="{{ $article->title ?? '' }}" />
          </div>
          <div class="bgt-article__body">
            <h1 class="bgt-article__title">{{ $article->title ?? '' }}</h1>
            @if($article->subtitle ?? '')
            <p class="bgt-article__subtitle">{{ $article->subtitle }}</p>
            @endif

            <div class="bgt-article__meta">
              <div class="bgt-article__meta-item">
                <i class="fa-regular fa-calendar"></i>
                <span>{{ \Carbon\Carbon::parse($article->created_at ?? '')->format('F d, Y') }}</span>
              </div>
              @if(isset($article->author))
              <div class="bgt-article__meta-item">
                <i class="fa-regular fa-user"></i>
                <span><strong>Posted by</strong> {{ $article->author->name ?? '' }}</span>
              </div>
              @endif
            </div>

            <div class="bgt-article__content">
              {!! $article->content ?? '' !!}
            </div>
          </div>
        </div>
      </div>

      <aside class="bgt-article__aside">
        <div class="bgt-article__widget">
          <h3 class="bgt-article__widget-title"><i class="fa-solid fa-search"></i> Search</h3>
          <form class="bgt-article__search-form" action="{{ route('search') }}" method="GET">
            <input class="bgt-article__search-input" type="text" name="keyword" placeholder="Search in blog..." autocomplete="off" required>
            <button class="bgt-article__search-btn" type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
          </form>
        </div>

        <div class="bgt-article__widget">
          <h3 class="bgt-article__widget-title"><i class="fa-solid fa-gear"></i> Our Services</h3>
          <ul class="bgt-article__services">
            @foreach(\App\Models\Service\Service::latest()->take(5)->get() as $service)
              <li><a href="{{ route('service', $service->slug) }}">{{ $service->name ?? '' }}</a></li>
            @endforeach
          </ul>
        </div>

        <div class="bgt-article__widget">
          <h3 class="bgt-article__widget-title"><i class="fa-solid fa-fire"></i> Popular Posts</h3>
          <div class="bgt-article__popular">
            @foreach(\App\Models\Cms\Article::where('id', '!=', $article->id)->latest()->take(3)->get() as $popular)
            <a class="bgt-article__popular-item" href="{{ route('article', $popular->slug) }}">
              <img class="bgt-article__popular-img" src="{{ Storage::disk('r2')->url($popular->image) }}" loading="lazy" alt="{{ $popular->title ?? '' }}" />
              <div class="bgt-article__popular-info">
                <h4 class="bgt-article__popular-title">{{ $popular->title ?? '' }}</h4>
                <span class="bgt-article__popular-date">{{ \Carbon\Carbon::parse($popular->created_at ?? '')->format('M d, Y') }}</span>
              </div>
            </a>
            @endforeach
          </div>
        </div>

        <div class="bgt-article__widget">
          <h3 class="bgt-article__widget-title"><i class="fa-solid fa-share-nodes"></i> Share This Post</h3>
          <div class="bgt-article__share">
            <a class="bgt-article__share-link bgt-article__share-link--facebook" href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a class="bgt-article__share-link bgt-article__share-link--linkedin" href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a class="bgt-article__share-link bgt-article__share-link--x" href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ $article->title ?? '' }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a class="bgt-article__share-link bgt-article__share-link--whatsapp" href="https://api.whatsapp.com/send?text={{ $article->title ?? '' }} - {{ url()->current() }}" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
            <a class="bgt-article__share-link bgt-article__share-link--telegram" href="https://t.me/share/url?url={{ url()->current() }}&text={{ $article->title ?? '' }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Telegram"><i class="fa-brands fa-telegram-plane"></i></a>
            <a class="bgt-article__share-link bgt-article__share-link--threads" href="https://www.threads.net/intent/post?text={{ $article->title ?? '' }} {{ url()->current() }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Threads"><i class="fa-brands fa-threads"></i></a>
          </div>
        </div>
      </aside>

    </div>
  </div>
</section>

</div>

@endsection
