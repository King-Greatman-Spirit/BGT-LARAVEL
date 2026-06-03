@extends('public.layouts.base')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/service.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">{{ $products->full_name ?? '' }} </h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">{{ $products->full_name ?? '' }} </li>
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
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 1">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-1-120x151.png') }}" alt="" width="120" height="151"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">Thread Faceplate</a></p>
                <p class="product__price">from $137</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 2">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-2-179x141.png') }}" alt="" width="179" height="141"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">Benchtop Drill Press</a></p>
                <p class="product__price">from $456</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 1">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-3-157x123.png') }}" alt="" width="157" height="123"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">Lathe Chuck</a></p>
                <p class="product__price">from $256</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 2">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-4-215x157.png') }}" alt="" width="215" height="157"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">Tool Sharpening System</a></p>
                <p class="product__price">from $590</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 1">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-5-121x168.png') }}" alt="" width="121" height="168"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">Fixed Base Router</a></p>
                <p class="product__price">from $344</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 2">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-6-202x148.png') }}" alt="" width="202" height="148"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">5-Speed Drill Press</a></p>
                <p class="product__price">from $457</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 1">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-7-219x98.png') }}" alt="" width="219" height="98"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">Planer Package</a></p>
                <p class="product__price">from $565</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
          <div class="col-6 col-md-4 col-lg-3 isotope-item" data-filter="Category 2">
            <article class="product"> <a class="product__image-wrap" href="#"><img class="product__image" src="{{ asset('images/product-8-165x148.png') }}" alt="" width="165" height="148"/></a>
              <div class="product__main">
                <p class="product__title"><a href="#">Circular Saw</a></p>
                <p class="product__price">from $678</p>
              </div>
              <div class="product__footer"><a class="button button-xs button-gray-2" href="#">details</a></div>
            </article>
          </div>
        </div>
      </div>
      <ul class="pagination-custom">
        <li class="pagination-control"><a href="#">Prev</a></li>
        <li><a href="#">1</a></li>
        <li><a href="#">2</a></li>
        <li class="active"><a href="#">3</a></li>
        <li><a href="#">4</a></li>
        <li class="pagination-control"><a href="#">Next</a></li>
      </ul>
    </div>
  </div>
</section>

</div>

@endsection
