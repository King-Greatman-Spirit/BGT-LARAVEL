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

      {{-- Left: Images --}}
      <div class="bgt-service-detail__media">
        <div class="bgt-service-detail__main-image">
          <img src="{{ Storage::disk('r2')->url($service->image) }}" loading="lazy" alt="{{ $service->name ?? '' }}"/>
        </div>
        @if(isset($service_processes) && count($service_processes))
        <div class="bgt-service-detail__thumbs">
          @foreach($service_processes as $process)
          @if(isset($process->image) && $process->image)
          <div class="bgt-service-detail__thumb">
            <img src="{{ Storage::disk('r2')->url($process->image) }}" loading="lazy" alt="{{ $process->first_name ?? '' }} {{ $process->last_name ?? '' }}"/>
          </div>
          @endif
          @endforeach
        </div>
        @endif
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
