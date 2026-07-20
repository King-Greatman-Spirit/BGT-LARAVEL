@extends('public.layouts.base')
@section('title', 'Products')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/service.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">Our Products & Services</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">Products & Services</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container">
    <div class="isotope-wrap isotope-modern-wrap">
      <div class="section__header">
        <h4>Our Products</h4>
        <div class="section__header-element">
          <div class="navigation-custom">
            <button class="button navigation-custom__toggle" data-custom-toggle=".navigation-custom__content" data-custom-toggle-hide-on-blur="true">Filter</button>
            <div class="navigation-custom__content">
              <div class="isotope-filters isotope-filters_modern">
                <ul class="inline-list">
                  <li><a class="active" data-isotope-filter="*" data-isotope-group="products" href="#">All products</a></li>
                  <li><a data-isotope-filter="Category 1" data-isotope-group="products" href="#">Tools</a></li>
                  <li><a data-isotope-filter="Category 2" data-isotope-group="products" href="#">accessories</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="isotope" data-isotope-layout="fitRows" data-isotope-group="products">
        <div class="row">
          @foreach($services as $service)
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 1">
            <article class="product"> <a class="product__image-wrap" href="{{ route('service', $service->slug) }}"><img class="product__image" src="{{ Storage::disk('r2')->url($service->image) }}" alt="{{ $service->name }}" width="120" style="object-fit: cover; height: 151px;"/></a>
              <div class="product__main">
                <p class="product__title"><a href="{{ route('service', $service->slug) }}">{{ $service->name }}</a></p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="{{ route('service', $service->slug) }}">details</a></div>
            </article>
          </div>
          @endforeach
        </div>
      </div>
      @if($services instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="pagination-custom-wrap text-center mt-5">
        {{ $services->links() }}
      </div>
      @endif
    </div>
  </div>
</section>

</div>

@endsection
