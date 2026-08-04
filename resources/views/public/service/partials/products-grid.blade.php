@if($services && $services->count() > 0)
<div class="bgt-products__grid" data-ajax-items>
  @foreach($services as $service)
  <a class="bgt-products__card" href="{{ route('service', $service->slug) }}">
    <div class="bgt-products__card-image">
      <img src="{{ Storage::disk('r2')->url($service->image) }}" loading="lazy" alt="{{ $service->name }}"/>
    </div>
    <div class="bgt-products__card-body">
      <h3 class="bgt-products__card-title">{{ $service->name }}</h3>
      @if($service->description)
      <p class="bgt-products__card-desc">{{ Str::limit($service->description, 90) }}</p>
      @endif
      <span class="bgt-products__card-btn">View Details <i class="fa-solid fa-arrow-right"></i></span>
    </div>
  </a>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $services, 'bgtAjaxGallery' => 'products'])
@endif
