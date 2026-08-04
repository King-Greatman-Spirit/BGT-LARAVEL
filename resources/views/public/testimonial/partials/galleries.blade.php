@php
    $bgtActive = $bgtActive ?? 'main';
@endphp

@if($bgtActive === 'main' && isset($testimonials) && $testimonials->count() > 0)
<div class="bgt-testimonials-page__grid" data-ajax-items>
  @foreach($testimonials as $testimonial)
  <div class="bgt-testimonials-page__card">
    <div class="bgt-testimonials-page__card-quote"><i class="fa-solid fa-quote-left"></i></div>
    <p class="bgt-testimonials-page__card-text">"{{ $testimonial->content ?? '' }}"</p>
    <div class="bgt-testimonials-page__card-footer">
      <div class="bgt-testimonials-page__card-avatar">
        <img src="{{ Storage::disk('r2')->url($testimonial->image ?? '') }}" loading="lazy" alt="{{ $testimonial->name ?? '' }}" />
      </div>
      <div class="bgt-testimonials-page__card-meta">
        <span class="bgt-testimonials-page__card-name">{{ $testimonial->name ?? '' }}</span>
        @if($testimonial->position)
        <span class="bgt-testimonials-page__card-position">{{ $testimonial->position }}</span>
        @endif
      </div>
    </div>
  </div>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $testimonials, 'bgtAjaxGallery' => 'testimonials-main'])
@endif

@if($bgtActive === 'awards' && isset($awards) && $awards->count() > 0)
<div class="bgt-awards__grid" data-ajax-items>
  @foreach($awards as $award)
  <a class="bgt-awards__card" href="{{ route('award.show', $award->id) }}">
    <div class="bgt-awards__card-image">
      <img src="{{ Storage::disk('r2')->url($award->image ?? '') }}" loading="lazy" alt="{{ $award->name ?? '' }}" width="481" height="383"/>
      <div class="bgt-awards__card-overlay">
        <h3 class="bgt-awards__card-title">{{ $award->name ?? '' }}</h3>
        <span class="bgt-awards__card-btn">View More <i class="fa-solid fa-arrow-right"></i></span>
      </div>
    </div>
  </a>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $awards, 'bgtAjaxGallery' => 'testimonials-awards'])
@endif

@if($bgtActive === 'recognitions' && isset($recognitions) && $recognitions->count() > 0)
<div class="bgt-testimonials-recognitions__grid" data-ajax-items>
  @foreach($recognitions as $recognition)
  <div class="bgt-testimonials-recognitions__card">
    <div class="bgt-testimonials-recognitions__card-image">
      <img src="{{ Storage::disk('r2')->url($recognition->image ?? '') }}" loading="lazy" alt="{{ $recognition->name ?? '' }}"/>
      <div class="bgt-testimonials-recognitions__card-overlay">
        @if($recognition->name)
        <span class="bgt-testimonials-recognitions__card-name">{{ $recognition->name }}</span>
        @endif
      </div>
    </div>
  </div>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $recognitions, 'bgtAjaxGallery' => 'testimonials-recognitions'])
@endif
