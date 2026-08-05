@extends('public.layouts.base')
@section('title', 'Testimonials')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/testimonial.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Client Stories</span>
    </div>
    <h2 class="breadcrumbs-custom__title">Testimonials</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">Testimonials</li>
    </ul>
  </div>
</section>

<section class="bgt-testimonials-page bgt-animate">
  <div class="container">
    <div class="bgt-testimonials-page__header">
      <span class="bgt-testimonials-page__label">Client Stories</span>
      <h1 class="bgt-testimonials-page__title">
        <span class="bgt-testimonials-page__title--navy">Happy Clients,</span>
        <span class="bgt-testimonials-page__title--orange"> Happy Stories</span>
      </h1>
      <p class="bgt-testimonials-page__subtitle">Trusted by leading organisations across Nigeria's oil &amp; gas industry.</p>
    </div>

    @if(isset($testimonials))
    <div data-ajax-gallery-container="testimonials-main">
      @include('public.testimonial.partials.galleries', ['bgtActive' => 'main', 'testimonials' => $testimonials])
    </div>
    @endif
  </div>
</section>

@if(isset($awards) && count($awards) > 0)
<section class="bgt-testimonials-awards bgt-animate">
  <div class="container">
    <div class="bgt-testimonials-awards__header">
      <span class="bgt-testimonials-awards__label">Recognition</span>
      <h2 class="bgt-testimonials-awards__title">
        <span class="bgt-testimonials-awards__title--navy">Celebrating</span>
        <span class="bgt-testimonials-awards__title--orange"> Our Excellence</span>
      </h2>
    </div>
    <div data-ajax-gallery-container="testimonials-awards">
      @include('public.testimonial.partials.galleries', ['bgtActive' => 'awards', 'awards' => $awards])
    </div>
  </div>
</section>
@endif

@if(isset($recognitions) && count($recognitions) > 0)
<section class="bgt-testimonials-recognitions bgt-animate">
  <div class="container">
    <div class="bgt-testimonials-recognitions__header">
      <span class="bgt-testimonials-recognitions__label">Track Record</span>
      <h2 class="bgt-testimonials-recognitions__title">
        <span class="bgt-testimonials-recognitions__title--navy">Industry Awards</span>
        <span class="bgt-testimonials-recognitions__title--orange"> &amp; Recognitions</span>
      </h2>
    </div>
    <div data-ajax-gallery-container="testimonials-recognitions">
      @include('public.testimonial.partials.galleries', ['bgtActive' => 'recognitions', 'recognitions' => $recognitions])
    </div>
  </div>
</section>
@endif

@if(isset($partners) && count($partners) > 0)
<section class="bgt-testimonials-partners bgt-animate">
  <div class="container">
    <div class="bgt-testimonials-partners__header">
      <span class="bgt-testimonials-partners__label">Our Network</span>
      <h2 class="bgt-testimonials-partners__title">
        <span class="bgt-testimonials-partners__title--navy">Our Valued</span>
        <span class="bgt-testimonials-partners__title--orange"> Partners</span>
      </h2>
    </div>
    <div class="bgt-partners__wall" data-partners-wall>
      <div class="bgt-partners__track" data-partners-track>
        @foreach($partners as $partner)
        <div class="bgt-partners__logo-item">
          <a href="{{ $partner->link ?: '#' }}" target="_blank" rel="noopener" aria-label="{{ $partner->name }}">
            <img src="{{ Storage::disk('r2')->url($partner->logo ?? '') }}" loading="lazy" alt="{{ $partner->name ?? 'Partner Logo' }}" height="50">
          </a>
        </div>
        @endforeach
        @foreach($partners as $partner)
        <div class="bgt-partners__logo-item">
          <a href="{{ $partner->link ?: '#' }}" target="_blank" rel="noopener" aria-label="{{ $partner->name }}">
            <img src="{{ Storage::disk('r2')->url($partner->logo ?? '') }}" loading="lazy" alt="{{ $partner->name ?? 'Partner Logo' }}" height="50">
          </a>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
@endif

@if(isset($clients) && count($clients) > 0)
<section class="bgt-clients bgt-animate bg-white" data-bgt-animate >
  <div class="container">
    <div class="bgt-clients__header">
      <h2 class="bgt-clients__title">
        <span class="">Strategic</span>
        <span class="bgt-clients__title--orange"> Clients</span>
      </h2>
      <p>Trusted by leading organisations across Nigeria's oil and gas industry.</p>
    </div>
    <div class="owl-carousel owl-carousel_style-1 text-center" id="clients-carousel">
      @foreach($clients as $client)
      <div class="bgt-clients__item">
        <div class="bgt-clients__logo-wrap">
          @if($client->link)
          <a href="{{ $client->link }}" target="_blank" rel="noopener" aria-label="{{ $client->name }}">
            <img src="{{ Storage::disk('r2')->url($client->logo ?? '') }}" loading="lazy" alt="{{ $client->name ?? '' }} Logo"/>
          </a>
          @else
          <img src="{{ Storage::disk('r2')->url($client->logo ?? '') }}" loading="lazy" alt="{{ $client->name ?? '' }} Logo"/>
          @endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

</div>
@endsection
