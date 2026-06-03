@extends('public.layouts.base')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/blog.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">News (Blogs)</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">News (Blogs)</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-gray-4 text-center">
  <div class="container">
    <div class="row row-30">

      @if(isset($articles) && count($articles) > 0)
        @foreach($articles as $article)
        <div class="col-md-6 col-lg-4">
          <article class="post-modern">
            <a class="post-modern__image-wrap" href="{{ $article->get_url ?? '#' }}" target="_blank" rel="noopener noreferrer">
              <img class="post-modern__image" src="{{ $article->thumbnail->url ?? '' }}" loading="lazy" alt="{{ $article->article_title ?? '' }}" width="365" height="215"/>
            </a>
            <div class="post-modern__main">
              <p class="post-modern__title">
                <a href="{{ $article->get_url ?? '#' }}" target="_blank" rel="noopener noreferrer" style="color: #f5a63f;">
                  {{ $article->article_title ?? '' }}
                </a>
              </p>

              <p class="post-modern__text">
                <br/>
                <div style="text-align: center;">
                  <a class="button button-primary"
                    href="{{ $article->get_url ?? '#' }}"
                    target="_blank" rel="noopener noreferrer"
                    style="padding: 10px 30px;"
                  >
                    Read more
                  </a>
                </div>
              </p>

              <ul class="post-modern__meta">
                <li>
                  <span class="icon mdi mdi-clock"></span>
                  <a href="{{ $article->get_url ?? '#' }}" target="_blank" rel="noopener noreferrer">
                    {{ \Carbon\Carbon::parse($article->created_date ?? '')->format('M') }} <span>{{ \Carbon\Carbon::parse($article->created_date ?? '')->format('d, Y') }}</span>
                  </a>
                </li>
                <li>
                  <span><i class="fa fa-user"></i>
                    By
                    @if(isset($article->article_author))
                      @foreach($article->article_author as $author)
                        @if(!$loop->first), @endif
                        {{ $author->full_name ?? '' }}
                      @endforeach
                    @endif
                  </span>
                </li>
              </ul>
            </div>
          </article>
        </div>
        @endforeach
      @else
        <div class="col-12">
          <div class="no-results" style="text-align: center; margin-top: 50px;">
            <h2 style="color: #e63946; font-weight: bold; font-size: 28px;">
              ❌ No keywords found matching your search!
            </h2>
            <p style="font-size: 22px; margin-top: 15px; color: #333;">
              😞 Oops! We couldn't find anything for your search.
            </p>
            <a href="{{ route('blog') }}"
               style="display: inline-block; margin-top: 25px; padding: 14px 30px;
                      background-color: #f5a63f; color: #fff; font-size: 22px; font-weight: bold;
                      border-radius: 12px; text-decoration: none; transition: 0.3s;">
              🔙 Go Back to Blog
            </a>
          </div>
        </div>
      @endif

    </div>

    @if(isset($articles) && $articles instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <ul class="pagination-custom">
      @if($articles->onFirstPage())
        <li class="pagination-control"><a href="{{ $articles->previousPageUrl() }}">Prev</a></li>
      @endif

      @for($num = 1; $num <= $articles->lastPage(); $num++)
        @if($articles->currentPage() == $num)
          <li class="active"><a href="{{ $articles->url($num) }}">{{ $num }}</a></li>
        @else
          <li><a href="{{ $articles->url($num) }}">{{ $num }}</a></li>
        @endif
      @endfor

      @if($articles->hasMorePages())
        <li class="pagination-control"><a href="{{ $articles->nextPageUrl() }}">Next</a></li>
      @endif
    </ul>
    @endif

  </div>
</section>

</div>

@endsection
