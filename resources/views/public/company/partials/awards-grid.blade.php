@if($awards && $awards->count() > 0)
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
@include('public.includes.pagination', ['bgtPaginator' => $awards, 'bgtAjaxGallery' => 'awards'])
@endif
