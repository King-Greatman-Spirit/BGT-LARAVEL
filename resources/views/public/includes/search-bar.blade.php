@php
    $bgtSearchPlaceholder = $bgtSearchPlaceholder ?? 'Search in blog...';
    $bgtSearchValue = $bgtSearchValue ?? trim((string) request('s', request('keyword', '')));
@endphp

<form class="bgt-blog-listing__search" action="{{ route('search') }}" method="GET" role="search">
  <input class="bgt-blog-listing__search-input" type="search" name="s" placeholder="{{ $bgtSearchPlaceholder }}" value="{{ $bgtSearchValue }}" autocomplete="off" aria-label="{{ $bgtSearchPlaceholder }}" />
  <button class="bgt-blog-listing__search-btn" type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
</form>
