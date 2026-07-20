@extends('public.layouts.base')
@section('title', $article->title ?? 'Article')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/article.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">{{ $article->title ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li><a href="{{ route('blog') }}" style="color: #f5a63f;">News & Media</a></li>
      <li class="active">{{ $article->title ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default">
  <div class="container blog">
    <div class="row row-90">

      <div class="col-lg-8 col-xl-9 blog__main">
        <article class="post-single">
            <img class="post-single__image" src="{{ Storage::disk('r2')->url($article->image) }}" loading="lazy" alt="{{ $article->title ?? '' }}" width="870" height="412"/>

            <h3 class="post-single__title" style="color: #00005b;">{{ $article->title ?? '' }}</h3>
            <h5 class="post-single__subtitle" style="color: #f5a63f; margin-top: 10px;">{{ $article->subtitle ?? '' }}</h5>

            <ul class="post-single__meta">
                <li>
                    <dl>
                        <dt style="color: #f5a63f;">Date</dt>
                        <dd>
                            <time datetime="{{ $article->created_at ?? '' }}">{{ \Carbon\Carbon::parse($article->created_at ?? '')->format('F') }} <span>{{ \Carbon\Carbon::parse($article->created_at ?? '')->format('d, Y') }}</span> </time>
                        </dd>
                    </dl>
                </li>
                <li style="text-align: right;">
                    <dl>
                        <dt style="color: #f5a63f;">Posted by</dt>
                        <dd>
                            @if(isset($article->author))
                              {{ $article->author->name ?? '' }}
                            @endif
                        </dd>
                    </dl>
                </li>
            </ul>

            <div class="post-single__main" style="margin-top: 30px;">
                {!! $article->content ?? '' !!}
            </div>
        </article>
      </div>

      <div class="col-lg-4 col-xl-3 blog__aside">
        <div class="blog-aside__column">
          <div class="blog__aside-item">
            <p class="heading-8 blog-title">Search</p>
            <form class="rd-search rd-search_classic" action="{{ route('search') }}" method="GET">
              <div class="form-wrap">
                <input class="form-input" id="page-aside-search" type="text"
                       name="keyword" autocomplete="off" required>
                <label class="form-label" for="page-aside-search">Search in blog...</label>
              </div>
              <button class="rd-search-submit" type="submit">🔍</button>
            </form>
          </div>
          <div class="blog__aside-item">
            <p class="heading-8 blog-title">Check out our Services </p>
            <ul class="list-marked-bordered">
                @foreach(\App\Models\Service\Service::latest()->take(5)->get() as $service)
                  <li><a href="{{ route('service', $service->slug) }}"><span>{{ $service->name ?? '' }} </span></a></li>
                @endforeach
            </ul>
          </div>

          <div class="blog__aside-item">
            <p class="heading-8 blog-title">Popular posts</p>
              @foreach(\App\Models\Cms\Article::where('id', '!=', $article->id)->latest()->take(3)->get() as $popular)
              <div class="post-inline-wrap">
                <article class="post-inline">
                  <div class="post-inline__main">
                    <img class="post-modern__image" src="{{ Storage::disk('r2')->url($popular->image) }}" loading="lazy" alt="{{ $popular->title ?? '' }}" width="200" height="200"/>
                    <p class="post-inline__title"><a href="{{ route('article', $popular->slug) }}">{{ $popular->title ?? '' }}</a></p>
                  </div>
                  <div class="post-inline__footer">
                    <p class="post-inline__time">{{ \Carbon\Carbon::parse($popular->created_at ?? '')->format('d') }} <span>{{ \Carbon\Carbon::parse($popular->created_at ?? '')->format('F Y') }}</span></p>
                  </div>
                </article>
              </div>
              @endforeach
          </div>

          <div class="blog__aside-item">
            <p class="heading-8 blog-title">
                <span>Share this Post</span>
            </p>
            <ul class="custom-social-list">

              <li>
                <a class="custom-social-icon custom-social-facebook"
                   href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}"
                   title="Share on Facebook"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-linkedin"
                   href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}"
                   title="Share on LinkedIn"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-x"
                   href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ $article->title ?? '' }}"
                   title="Share on X"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-whatsapp"
                   href="https://api.whatsapp.com/send?text={{ $article->title ?? '' }} - {{ url()->current() }}"
                   title="Share on WhatsApp"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-telegram"
                   href="https://t.me/share/url?url={{ url()->current() }}&text={{ $article->title ?? '' }}"
                   title="Share on Telegram"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-telegram-plane"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-threads"
                   href="https://www.threads.net/intent/post?text={{ $article->title ?? '' }} {{ url()->current() }}"
                   title="Share on Threads"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-threads"></i>
                </a>
              </li>
            </ul>
          </div>
      </div>
    </div>
  </div>
</section>

</div>

@endsection
