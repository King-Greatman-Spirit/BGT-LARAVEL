@php
    $bgtAjaxGallery = $bgtAjaxGallery ?? 'blog';
    $bgtEmptyTitle = $bgtEmptyTitle ?? 'No Articles Found';
    $bgtEmptyText = $bgtEmptyText ?? 'There are no blog posts available at this time. Please check back later.';
    $bgtShowBackBtn = $bgtShowBackBtn ?? true;
@endphp

@if(isset($articles) && $articles->count() > 0)
  <div class="bgt-blog-listing__grid" data-ajax-items>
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

  @include('public.includes.pagination', ['bgtPaginator' => $articles, 'bgtAjaxGallery' => $bgtAjaxGallery])
@else
  <div class="bgt-blog-listing__empty">
    <div class="bgt-blog-listing__empty-icon"><i class="fa-regular fa-newspaper"></i></div>
    <h2 class="bgt-blog-listing__empty-title">{{ $bgtEmptyTitle }}</h2>
    <p class="bgt-blog-listing__empty-text">{{ $bgtEmptyText }}</p>
    @if($bgtShowBackBtn)
    <a class="bgt-btn bgt-btn--primary" href="{{ route('blog') }}">Back to Blog</a>
    @endif
  </div>
@endif
