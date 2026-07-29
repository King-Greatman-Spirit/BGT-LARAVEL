@extends('public.layouts.base')
@section('title', $service->name ?? 'Service')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/service.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">{{ $service->name ?? '' }} </h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">{{ $service->name ?? '' }} </li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default">
  <div class="container">
    <div class="layout-horizontal layout-horizontal_1">
      <div class="layout-horizontal__aside">
        <div class="slick-slider-vertical slick-slider-vertical_sm">
          <div class="slick-slider carousel-parent" id="parent-carousel" data-loop="true" data-dots="false" data-swipe="true" data-items="1" data-child="#child-carousel" data-for="#child-carousel">
            @if(isset($service_processes))
              @foreach($service_processes as $process)
              <div class="item">
                <div class="slick-image">
                  <div class="product-preview">
                    @if(isset($process->image) && $process->image)
                      <img src="{{ Storage::disk('r2')->url($process->image) }}" loading="lazy" alt="{{ $process->first_name ?? '' }} {{ $process->last_name ?? '' }}" width="226" height="284"/>
                    @else
                      <img src="{{ asset('images/default.jpg') }}" alt="No Image Available" width="226" height="284"/>
                    @endif
                  </div>
                </div>
              </div>
              @endforeach
            @endif
          </div>

          <div class="slick-slider carousel-child" id="child-carousel" data-for="#parent-carousel" data-arrows="true" data-loop="true" data-dots="false" data-swipe="true" data-items="3" data-xs-items="3" data-sm-items="3" data-md-items="3" data-lg-items="3" data-xl-items="3" data-slide-to-scroll="1" data-vertical="false" data-xs-vertical="false" data-sm-vertical="true" data-md-vertical="true" data-lg-vertical="true" data-center-mode="true">
            @if(isset($service_processes))
              @foreach($service_processes as $process)
              <div class="item">
                <div class="slick-image">
                  <div class="product-preview">
                    @if(isset($process->image) && $process->image)
                      <img src="{{ Storage::disk('r2')->url($process->image) }}" loading="lazy" alt="{{ $process->first_name ?? '' }} {{ $process->last_name ?? '' }}" width="226" height="284"/>
                    @else
                      <img src="{{ asset('images/default.jpg') }}" alt="No Image Available" width="226" height="284"/>
                    @endif
                  </div>
                </div>
              </div>
              @endforeach
            @endif
          </div>
        </div>

        <div class="slick-slider-vertical slick-slider-vertical_sm" style="margin-top: 40px;">
          <div class="slick-slider carousel-parent" id="parent-carousel" data-loop="true" data-dots="false" data-swipe="true" data-items="1" data-child="#child-carousel" data-for="#child-carousel">
            <div class="item">
              <div class="slick-image">
                <div class="product-preview"><img src="{{ Storage::disk('r2')->url($service->image) }}" loading="lazy" alt="{{ $service->name ?? '' }}" width="226" height="284"/>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="layout-horizontal__main">
        <article class="single-product">
          <div class="single-product__header">
            <h3 class="single-product__title" style="color: #f5a63f;">{{ $service->name ?? '' }}</h3>
          </div>
          <div class="single-product__main">
            <div class="tabs-custom tabs-horizontal tabs-line">
              <ul class="nav nav-tabs">
                <li class="active"><a href="#tabs-product-1" data-bs-toggle="tab">Description</a></li>
                <li><a href="#tabs-product-2" data-bs-toggle="tab">Details</a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane fade show active" id="tabs-product-1">
                  <p style="color: black;">{{ $service->description ?? '' }}.</p>
                </div>
                <div class="tab-pane fade" id="tabs-product-2">
                  @if(isset($service_processes))
                    @foreach($service_processes as $process)
                    <h5 style="color: #f5a63f;">◆ {{ $process->first_name ?? '' }} {{ $process->last_name ?? '' }}</h5>
                    <p style="color: black; margin-bottom: 20px;">{{ $process->description ?? '' }}</p>
                    @endforeach
                  @endif
                </div>
              </div>
            </div>
            <div class="group group-buttons group-middle">
              <a class="button button-darker" href="{{ route('contact_us') }}">Let's Talk</a>
              <p style="color: black;">or</p>
              <a class="button button-primary" href="{{ route('company') }}">Discover Our Story</a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container container-wide wow fadeInUpSmall" data-wow-offset="150">
    <h2>
      <span style="color:#00005b;">Industry</span>
      <span style="color:#f5a63f;">Awards</span>
      <span style="color:#00005b;">& Recog</span><span style="color:#f5a63f;">nitions</span>
    </h2>

    <div class="owl-carousel owl-carousel_style-2 wow fadeIn"
      data-items="1"
      data-md-items="2"
      data-lg-items="3"
      data-xl-items="3"
      data-loop="true"
      data-stage-padding="0"
      data-sm-stage-padding="20"
      data-md-stage-padding="0"
      data-sm-margin="15"
      data-lg-margin="0"
      data-owl='{
        "nav": true,
        "dots": true,
        "mouseDrag": true,
        "touchDrag": true,
        "loop": true,
        "autoplay": true,
        "autoplayTimeout": 1000,
        "autoplayHoverPause": true,
        "responsiveClass": true,
        "responsive": {
          "0": {"items": 1},
          "576": {"items": 2},
          "992": {"items": 3},
          "1200": {"items": 3}
        }
      }'
    >
      @if(isset($recognitions))
        @foreach($recognitions as $recognition)
        <div class="item">
          <div class="thumb-corporate__inner">
            <img src="{{ Storage::disk('r2')->url($recognition->image) }}" loading="lazy" alt="{{ $recognition->name ?? '' }}" width="600" style="object-fit: cover; height: 400px;"/>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container container-wide wow fadeInUpSmall" data-wow-offset="150">
    <h2>
      <span style="color:#00005b;">Site</span>
      <span style="color:#f5a63f;">Visits</span>
      <span style="color:#00005b;">& Field Op</span><span style="color:#f5a63f;">erations</span>
    </h2>

    <div class="owl-carousel owl-carousel_style-2 wow fadeIn"
      data-items="1"
      data-md-items="2"
      data-lg-items="3"
      data-xl-items="3"
      data-loop="true"
      data-stage-padding="0"
      data-sm-stage-padding="20"
      data-md-stage-padding="0"
      data-sm-margin="15"
      data-lg-margin="0"
      data-owl='{
        "nav": true,
        "dots": true,
        "mouseDrag": true,
        "touchDrag": true,
        "loop": true,
        "autoplay": true,
        "autoplayTimeout": 1000,
        "autoplayHoverPause": true,
        "rtl": true,
        "responsiveClass": true,
        "responsive": {
          "0": {"items": 1},
          "576": {"items": 2},
          "992": {"items": 3},
          "1200": {"items": 3}
        }
      }'
    >
      @if(isset($sites_visits))
        @foreach($sites_visits as $site)
        <div class="item">
          <div class="thumb-corporate__inner">
            <img src="{{ Storage::disk('r2')->url($site->image) }}" loading="lazy" alt="{{ $site->name ?? '' }}" width="600" style="object-fit: cover; height: 400px;"/>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

</div>

@endsection
