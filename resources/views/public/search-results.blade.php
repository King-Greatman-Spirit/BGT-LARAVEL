@extends('public.layouts.base')
@section('title', 'Search Results')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/contact.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Search</span>
    </div>
    <h2 class="breadcrumbs-custom__title">Search Results</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">Search Results</li>
    </ul>
  </div>
</section>

<section class="bgt-search bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-search__form">
      <form action="{{ route('search-results') }}" method="GET" role="search">
        <div class="bgt-search__bar">
          <input class="bgt-search__input" type="search" name="s" id="search-results-input" placeholder="Search articles, services, and more..." value="{{ $term }}" autocomplete="off" />
          <button class="bgt-search__submit" type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
      </form>
    </div>

    <div class="bgt-search__results">
      @if($term !== '')
      <div class="bgt-search__header">
        <p class="bgt-search__count">Showing {{ $articles->total() }} result{{ $articles->total() === 1 ? '' : 's' }} for "<strong>{{ $term }}</strong>"</p>
      </div>
      @endif

      <div data-ajax-gallery-container="search-results">
        @include('public.blog.partials.grid', [
            'articles' => $articles,
            'bgtAjaxGallery' => 'search-results',
            'bgtEmptyTitle' => 'No Blog Posts Found',
            'bgtEmptyText' => 'No blog posts found matching your search. Try using different keywords.',
            'bgtShowBackBtn' => false,
        ])
      </div>

      <div class="bgt-search__back">
        <a class="bgt-btn bgt-btn--outline" href="{{ route('blog') }}"><i class="fa-solid fa-arrow-left"></i> Back to Blog</a>
      </div>
    </div>
  </div>
</section>

</div>

@endsection
