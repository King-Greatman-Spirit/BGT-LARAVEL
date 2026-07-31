@extends('public.layouts.base')
@section('title', 'Products & Services')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/service.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">What We Offer</span>
    </div>
    <h2 class="breadcrumbs-custom__title">Our Products &amp; Services</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">Products &amp; Services</li>
    </ul>
  </div>
</section>

<section class="bgt-products bgt-animate">
  <div class="container">
    <div class="bgt-products__header">
      <span class="bgt-products__label">What We Offer</span>
      <h1 class="bgt-products__title">
        <span class="bgt-products__title--navy">Our Products</span>
        <span class="bgt-products__title--orange"> &amp; Services</span>
      </h1>
      <p class="bgt-products__subtitle">Integrated engineering, procurement, and project management solutions across the upstream, midstream, and downstream oil &amp; gas sectors.</p>
    </div>

    <div class="bgt-products__grid">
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

    @if($services instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="bgt-products__pagination">
      {{ $services->links() }}
    </div>
    @endif
  </div>
</section>

</div>
@endsection
