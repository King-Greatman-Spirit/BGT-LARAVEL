@php
    $bgtPaginator = $bgtPaginator ?? null;
    $bgtAjaxGallery = $bgtAjaxGallery ?? null;
@endphp

@if($bgtPaginator && $bgtPaginator instanceof \Illuminate\Pagination\LengthAwarePaginator && $bgtPaginator->hasPages())
<div class="bgt-pagination" role="navigation" aria-label="Pagination"@if($bgtAjaxGallery) data-ajax-gallery="{{ $bgtAjaxGallery }}"@endif>
  @if($bgtPaginator->onFirstPage())
    <span class="bgt-pagination__page bgt-pagination__page--prev bgt-pagination__page--disabled"><i class="fa-solid fa-chevron-left"></i> Prev</span>
  @else
    <a class="bgt-pagination__page bgt-pagination__page--prev" href="{{ $bgtPaginator->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i> Prev</a>
  @endif

  @for($num = 1; $num <= $bgtPaginator->lastPage(); $num++)
    @if($bgtPaginator->currentPage() == $num)
      <span class="bgt-pagination__page bgt-pagination__page--active" aria-current="page">{{ $num }}</span>
    @else
      <a class="bgt-pagination__page" href="{{ $bgtPaginator->url($num) }}">{{ $num }}</a>
    @endif
  @endfor

  @if($bgtPaginator->hasMorePages())
    <a class="bgt-pagination__page bgt-pagination__page--next" href="{{ $bgtPaginator->nextPageUrl() }}">Next <i class="fa-solid fa-chevron-right"></i></a>
  @else
    <span class="bgt-pagination__page bgt-pagination__page--next bgt-pagination__page--disabled">Next <i class="fa-solid fa-chevron-right"></i></span>
  @endif
</div>
@endif
