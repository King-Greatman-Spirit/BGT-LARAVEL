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
      <form class="rd-search rd-search_classic" action="{{ route('search-results') }}" method="GET" data-search-live="rd-search-results-live">
        <div class="bgt-search__bar">
          <input class="bgt-search__input form-input" type="text" name="s" id="search-results-input" placeholder="Search articles, services, and more..." autocomplete="off" />
          <button class="bgt-search__submit rd-search-submit" type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
        <div class="rd-search-results-live" id="rd-search-results-live"></div>
      </form>
    </div>

    <div class="bgt-search__results rd-search-results" id="rd-search-results">
      @if(request('s'))
      <div class="bgt-search__header">
        <p class="bgt-search__count">Searching for "<strong>{{ request('s') }}</strong>"...</p>
      </div>
      @endif
    </div>
  </div>
</section>

</div>

<style>
.rd-search-results-live {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  z-index: 100;
  background: #fff;
  border-radius: 0 0 14px 14px;
  box-shadow: 0 8px 40px rgba(0,0,0,0.1);
  max-height: 400px;
  overflow-y: auto;
  display: none;
}
.rd-search-results-live.active {
  display: block;
}
.rd-search-results-live .search-quick-result {
  padding: 12px 20px;
  border-bottom: 1px solid #f1f5f9;
  display: block;
  text-decoration: none;
  transition: background 0.2s;
}
.rd-search-results-live .search-quick-result:hover {
  background: #f8fafc;
}
.rd-search-results-live .search-quick-result h5 {
  font-size: 14px;
  font-weight: 600;
  color: #00005b;
  margin: 0 0 4px;
}
.rd-search-results-live .search-quick-result p {
  font-size: 13px;
  color: #64748b;
  margin: 0;
}
</style>

@endsection
