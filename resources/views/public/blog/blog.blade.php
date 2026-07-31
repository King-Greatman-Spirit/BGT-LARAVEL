@extends('public.layouts.base')
@section('title', 'Blog')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/blog.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Insights</span>
    </div>
    <h2 class="breadcrumbs-custom__title">News (Blogs)</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">News (Blogs)</li>
    </ul>
  </div>
</section>

<section class="bgt-blog-listing bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-blog-listing__header">
      <h2 class="bgt-blog-listing__title">
        <span class="bgt-blog-listing__title--navy">Latest </span>
        <span class="bgt-blog-listing__title--orange">News</span>
      </h2>
    </div>

    @if(isset($articles) && count($articles) > 0)
      <div class="bgt-blog-listing__grid">
        @foreach($articles as $article)
        <article class="bgt-blog-listing__card">
          <a class="bgt-blog-listing__card-image" href="{{ route('article', $article->slug) }}">
            <img src="{{ Storage::disk('r2')->url($article->image) }}" loading="lazy" alt="{{ $article->title ?? '' }}" />
          </a>
          <div class="bgt-blog-listing__card-body">
            <time class="bgt-blog-listing__card-date" datetime="{{ $article->created_at ?? '' }}">{{ \Carbon\Carbon::parse($article->created_at ?? '')->format('F d, Y') }}</time>
            <h3 class="bgt-blog-listing__card-title">
              <a href="{{ route('article', $article->slug) }}">{{ $article->title ?? '' }}</a>
            </h3>
            <div class="bgt-blog-listing__card-meta">
              @if(isset($article->author))
              <span class="bgt-blog-listing__card-author">
                <i class="fa-regular fa-user"></i> {{ $article->author->name ?? '' }}
              </span>
              @endif
            </div>
            <a class="bgt-blog-listing__card-btn" href="{{ route('article', $article->slug) }}">Read More</a>
          </div>
        </article>
        @endforeach
      </div>

      @if(isset($articles) && $articles instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="bgt-blog-listing__pagination">
        @if($articles->onFirstPage())
          <span class="bgt-blog-listing__page bgt-blog-listing__page--prev bgt-blog-listing__page--disabled"><i class="fa-solid fa-chevron-left"></i> Prev</span>
        @else
          <a class="bgt-blog-listing__page bgt-blog-listing__page--prev" href="{{ $articles->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i> Prev</a>
        @endif

        @for($num = 1; $num <= $articles->lastPage(); $num++)
          @if($articles->currentPage() == $num)
            <span class="bgt-blog-listing__page bgt-blog-listing__page--active">{{ $num }}</span>
          @else
            <a class="bgt-blog-listing__page" href="{{ $articles->url($num) }}">{{ $num }}</a>
          @endif
        @endfor

        @if($articles->hasMorePages())
          <a class="bgt-blog-listing__page bgt-blog-listing__page--next" href="{{ $articles->nextPageUrl() }}">Next <i class="fa-solid fa-chevron-right"></i></a>
        @else
          <span class="bgt-blog-listing__page bgt-blog-listing__page--next bgt-blog-listing__page--disabled">Next <i class="fa-solid fa-chevron-right"></i></span>
        @endif
      </div>
      @endif

    @else
      <div class="bgt-blog-listing__empty">
        <div class="bgt-blog-listing__empty-icon"><i class="fa-regular fa-newspaper"></i></div>
        <h2 class="bgt-blog-listing__empty-title">No Articles Found</h2>
        <p class="bgt-blog-listing__empty-text">There are no blog posts available at this time. Please check back later.</p>
        <a class="bgt-btn bgt-btn--primary" href="{{ route('home') }}">Back to Home</a>
      </div>
    @endif

  </div>
</section>

</div>

@endsection
