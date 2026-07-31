@extends('public.layouts.base')
@section('title', $service->name ?? 'Service')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/service.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Capabilities</span>
    </div>
    <h2 class="breadcrumbs-custom__title">{{ $service->name ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">{{ $service->name ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="bgt-service-detail bgt-animate">
  <div class="container">
    <div class="bgt-service-detail__grid">

      {{-- Left: Images Carousel --}}
      <div class="bgt-service-detail__media">
        <style>
          .bgt-service-detail__media {
            min-width: 0;
            width: 100%;
            max-width: 100%;
          }
          .bgt-service-detail__main-image-carousel {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0, 0, 91, 0.12);
            width: 100%;
            max-width: 100%;
            min-width: 0;
            background-color: #f0f2f5;
          }
          .bgt-service-detail__main-image-carousel .owl-carousel {
            width: 100%;
            max-width: 100%;
          }
          .bgt-service-detail__main-image-carousel .item {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
            border-radius: 16px;
            position: relative;
          }
          .bgt-service-detail__main-image-carousel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 16px;
          }
          .bgt-service-detail__main-image-carousel .owl-dots {
            position: absolute;
            bottom: 16px;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 10;
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 0;
          }
          .bgt-service-detail__main-image-carousel .owl-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5) !important;
            border: 2px solid transparent !important;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            padding: 0 !important;
            outline: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
          }
          .bgt-service-detail__main-image-carousel .owl-dot.active {
            background-color: var(--bgt-orange, #ff6a00) !important;
            transform: scale(1.25);
            border-color: #ffffff !important;
          }
        </style>

        <div class="bgt-service-detail__main-image-carousel">
          <div class="owl-carousel" 
               data-autoplay="true" 
               data-items="1" 
               data-loop="true" 
               data-mouse-drag="true"
               data-owl='{"items": 1, "nav": false, "dots": true, "loop": true, "autoplay": true, "autoplayTimeout": 3500, "autoplayHoverPause": true, "mouseDrag": true, "touchDrag": true}'>
            <div class="item">
              <img src="{{ Storage::disk('r2')->url($service->image) }}" loading="lazy" alt="{{ $service->name ?? '' }}"/>
            </div>
            @if(isset($service_processes) && count($service_processes))
              @foreach($service_processes as $process)
                @if(isset($process->image) && $process->image)
                  <div class="item">
                    <img src="{{ Storage::disk('r2')->url($process->image) }}" loading="lazy" alt="{{ $process->first_name ?? '' }} {{ $process->last_name ?? '' }}"/>
                  </div>
                @endif
              @endforeach
            @endif
          </div>
        </div>
      </div>

      {{-- Right: Info --}}
      <div class="bgt-service-detail__info">
        <span class="bgt-service-detail__label">What We Offer</span>
        <h1 class="bgt-service-detail__title">{{ $service->name ?? '' }}</h1>

        <div class="bgt-service-detail__tabs">
          <button class="bgt-service-detail__tab active" data-tab="description" id="tab-description">Description</button>
          <button class="bgt-service-detail__tab" data-tab="details" id="tab-details">Process Details</button>
        </div>

        <div class="bgt-service-detail__tab-content active" id="tab-content-description">
          <p class="bgt-service-detail__text">{{ $service->description ?? '' }}</p>
        </div>

        <div class="bgt-service-detail__tab-content" id="tab-content-details">
          @if(isset($service_processes))
            @foreach($service_processes as $process)
            <div class="bgt-service-detail__process">
              <h4 class="bgt-service-detail__process-title">
                <i class="fa-solid fa-diamond"></i>
                {{ $process->first_name ?? '' }} {{ $process->last_name ?? '' }}
              </h4>
              <p class="bgt-service-detail__process-text">{{ $process->description ?? '' }}</p>
            </div>
            @endforeach
          @endif
        </div>

        <div class="bgt-service-detail__actions">
          <a class="bgt-btn bgt-btn--primary" href="{{ route('contact_us') }}">Let's Talk <i class="fa-solid fa-arrow-right"></i></a>
          <a class="bgt-btn bgt-btn--outline" href="{{ route('company') }}">Discover Our Story</a>
        </div>
      </div>

    </div>
  </div>
</section>

@if(isset($recognitions) && count($recognitions))
<section class="bgt-service-recognitions bgt-animate">
  <div class="container">
    <div class="bgt-service-recognitions__header">
      <span class="bgt-service-recognitions__label">Our Track Record</span>
      <h2 class="bgt-service-recognitions__title">
        <span class="bgt-service-recognitions__title--navy">Industry Awards</span>
        <span class="bgt-service-recognitions__title--orange"> &amp; Recognitions</span>
      </h2>
    </div>
    <div class="bgt-service-recognitions__grid">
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
  </div>
</section>
@endif

@if(isset($sites_visits) && count($sites_visits))
<section class="bgt-service-sites bgt-animate">
  <div class="container">
    <div class="bgt-service-sites__header">
      <span class="bgt-service-sites__label">In The Field</span>
      <h2 class="bgt-service-sites__title">
        <span class="bgt-service-sites__title--navy">Site Visits</span>
        <span class="bgt-service-sites__title--orange"> &amp; Field Operations</span>
      </h2>
    </div>
    <div class="bgt-service-sites__grid">
      @foreach($sites_visits as $site)
      <div class="bgt-service-sites__card">
        <img src="{{ Storage::disk('r2')->url($site->image) }}" loading="lazy" alt="{{ $site->name ?? '' }}"/>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

</div>

<script>
(function(){
  var tabs = document.querySelectorAll('.bgt-service-detail__tab');
  var contents = document.querySelectorAll('.bgt-service-detail__tab-content');
  tabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      tabs.forEach(function(t){ t.classList.remove('active'); });
      contents.forEach(function(c){ c.classList.remove('active'); });
      tab.classList.add('active');
      var target = document.getElementById('tab-content-' + tab.getAttribute('data-tab'));
      if(target) target.classList.add('active');
    });
  });
})();
</script>

@endsection
