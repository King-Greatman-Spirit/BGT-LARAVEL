@php
    $bgtItems = $bgtItems ?? collect();
    $bgtPaginator = $bgtPaginator ?? null;
    $bgtCategory = $bgtCategory ?? null;
@endphp

@if($bgtItems && $bgtItems->count() > 0)
<div class="bgt-gallery-grid__items" data-ajax-items>
  @foreach($bgtItems as $bgtItem)
  <a class="bgt-gallery-grid__card" href="{{ Storage::disk('r2')->url($bgtItem->image) }}" data-lightgallery="item" data-sub-html="{{ $bgtItem->name ?? '' }}">
    <img src="{{ Storage::disk('r2')->url($bgtItem->image) }}" loading="lazy" alt="{{ $bgtItem->name ?? '' }}"/>
    <div class="bgt-gallery-grid__overlay">
      <span class="bgt-gallery-grid__icon"><i class="fa-solid fa-expand"></i></span>
    </div>
    @if($bgtItem->name)
    <div class="bgt-gallery-grid__label">
      <p class="bgt-gallery-grid__label-text">{{ $bgtItem->name }}</p>
    </div>
    @endif
  </a>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $bgtPaginator, 'bgtAjaxGallery' => $bgtCategory])
@endif
