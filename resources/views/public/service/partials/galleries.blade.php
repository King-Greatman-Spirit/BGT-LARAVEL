@php
    $bgtActive = $bgtActive ?? 'recognitions';
@endphp

@if($bgtActive === 'recognitions' && isset($recognitions) && $recognitions->count() > 0)
<div class="bgt-service-recognitions__grid" data-ajax-items>
  @foreach($recognitions as $recognition)
  <div class="bgt-service-recognitions__card">
    <div class="bgt-service-recognitions__card-image">
      <img src="{{ Storage::disk('r2')->url($recognition->image) }}" loading="lazy" alt="{{ $recognition->name ?? '' }}"/>
      <div class="bgt-service-recognitions__card-overlay">
        @if($recognition->name)
        <span class="bgt-service-recognitions__card-name">{{ $recognition->name }}</span>
        @endif
      </div>
    </div>
  </div>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $recognitions, 'bgtAjaxGallery' => 'service-recognitions'])
@endif

@if($bgtActive === 'sites' && isset($sites_visits) && $sites_visits->count() > 0)
<div class="bgt-service-sites__grid" data-ajax-items>
  @foreach($sites_visits as $site)
  <div class="bgt-service-sites__card">
    <img src="{{ Storage::disk('r2')->url($site->image) }}" loading="lazy" alt="{{ $site->name ?? '' }}"/>
  </div>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $sites_visits, 'bgtAjaxGallery' => 'service-sites'])
@endif
