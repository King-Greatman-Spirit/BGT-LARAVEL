@extends('public.layouts.base')
@section('title', 'About Us')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/about.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">About Us</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">About Us</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container">
		<h2 style="color: #f5a63f;">Who We Are</h2>
    <div class="row row-70 justify-content-md-center justify-content-xl-between">

      <div class="col-md-10 col-lg-6 col-xl-5" style="color: black;">
        <h4 style="color: #f5a63f;">Excellence in Oil & Gas Services Since 1988</h4>
        <p>B.G. Technical Limited (BGT), founded in 1988, provides oilfield services
					focused on pipeline integrity, process optimization, and energy
					infrastructure. It began with Shell in Forcados (1995) and has
					since expanded industry-wide.
        </p>
        <h4 style="color: #f5a63f;">Our Mission</h4>
        <p>
					B.G. Technical Limited delivers Inline Inspection, Commissioning, Pigging,
					Chemical De-Waxing/De-Scaling, Pigging Barrel Solutions, Process Safety,
					Security Systems, and Well & Wireline Services across onshore, swamp,
					and offshore sectors of Nigeria’s oil and gas industry.
        </p>
        <a class="button button-dark-outline text-white" href="{{ asset('documents/BGT-IMS-Manual.pdf') }}" target="_blank">
          View BGT IMS Manual →  
        </a>
      </div>

			<div class="col-md-10 col-lg-6">
        <div class="row grid-2">
            <div class="col-12">
                <div class="carousel-container" id="carousel">
                  <div class="carousel-wrapper" id="carouselWrapper">
                  </div>
                  <button class="nav-arrow prev" id="prevBtn"><i class="fa-solid fa-chevron-left"></i></button>
                  <button class="nav-arrow next" id="nextBtn"><i class="fa-solid fa-chevron-right"></i></button>
                  <div class="carousel-indicators"></div>
                </div>
            </div>
        </div>
    	</div>

    </div>
  </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container-fullwidth">
		<h2> 
      <span style="color: #00005b;">Celebrating O</span><span style="color: #f5a63f;">ur Excellence </span> 
    </h2>
		<div class="owl-carousel owl-carousel_style-2 wow fadeIn"
			data-items="1" 
      data-md-items="2" 
      data-lg-items="3"
			data-xl-items="4" 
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
        "autoplayTimeout": 2000,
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
			@if(isset($awards))
			  @foreach($awards as $award)
				<div class="thumb-janez">
					<figure class="thumb-janez__image-wrap">
            <img src="{{ Storage::disk('r2')->url($award->image) }}" loading="lazy" alt="{{ $award->name ?? '' }}" width="481" height="383"/>
          </figure>
					<div class="thumb-janez__content bg-gray-dark">
						<div class="thumb-janez__content-inner">
							<h3>{{ $award->name ?? '' }}</h3>
							<a class="button button-xs button-darker" href="{{ route('gallery') }}">View More</a>
						</div>
					</div>
				</div>
			  @endforeach
			@endif
	  </div>
  </div>
</section>

<section
  class="section parallax-container bg-gray-dark" data-parallax-img="{{ asset('images/parallax-2.jpg') }}"
  style="background-color: #fff; border: 7px solid #00005b; border-radius: 40px; color: black;margin-left: 9px;margin-right: 9px;">
  <div class="parallax-content">
    <div class="section-lg text-center">
      <div class="container">
        <h2 style="color: #f5a63f;">What We Stand For</h2>
        <div class="timeline">
          <div class="timeline__item-wrap">
            <article class="timeline__item">
              <div class="timeline__item-header">
                <h3 style="color: #f5a63f; font-weight: bold;">Our Vision</h3>
              </div>
              <div class="timeline__item-main pic"><img src="{{ asset('images/about/vision.jpg') }}" alt="" width="120" height="100"/>
                <p>{{ $company_overview->vision ?? '' }}</p>
              </div>
            </article>
          </div>
          <div class="timeline__item-wrap">
            <article class="timeline__item timeline__item-reverse">
              <div class="timeline__item-header">
                <h3 style="color: #f5a63f; font-weight: bold;">Our Mission</h3>
              </div>

              <div class="timeline__item-main pic" style="text-align: center;">
                <img src="{{ asset('images/about/miss.jpg') }}" alt="Mission Image" width="120" height="100" style="margin-bottom: 10px;" />
                <p>
                  B.G Technical Limited is a provider of Inline Inspection Services,...<br>
                  <em style="color: #00005b;">(Read full overview below)</em><br>
                  <a class="button button-dark-outline text-white" href="{{ asset('documents/BGT-corporate-profile.pdf') }}" target="_blank">
                    View BGT Corporate Profile →
                  </a>
                </p>
              </div>
            </article>

          </div>
          <div class="timeline__item-wrap">
            <article class="timeline__item">
              <div class="timeline__item-header">
                <h3 style="color: #f5a63f; font-weight: bold;">Our Core Values</h3>
              </div>
              <div class="timeline__item-main pic"><img src="{{ asset('images/about/corevalue.jpg') }}" alt="" width="120" height="100"/>
                <p>{{ $company_overview->core_values ?? '' }}</p>
              </div>
            </article>
          </div>
        </div>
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

<section class="section parallax-container bg-gray-dark" data-parallax-img="{{ asset('images/home/testimonial.jpg') }}">
    <div class="parallax-content">
        <div class="section-md owl-outer-navigation-wrap">
            <div class="container">
					    <h2 class="breadcrumbs-custom__title text-center pb-4" style="color: #f5a63f;">
					      <span style="color:#fff;">Our Va</span>lued Part<span style="color:#fff;">ners</span>
					    </h2>
                <div class="owl-carousel owl-carousel_style-1 text-center"
                     id="partners-carousel">
                    @if(isset($partners))
                      @foreach($partners as $partner)
                        <div class="item">
                            <a class="link-image">
                                <img src="{{ Storage::disk('r2')->url($partner->logo) }}" loading="lazy" alt="{{ $partner->name ?? '' }} Picture" width="156" height="80"/>
                            </a>
                        </div>
                      @endforeach
                    @endif
                </div>
                <div class="owl-carousel-nav owl-outer-navigation"></div>
            </div>
        </div>
    </div>
</section>

<section id="bgt-map" class="locations">
  <div class="map">
    <iframe
      src="https://www.google.com/maps/d/embed?mid=1znqvsi0MhWps_RUxKGEpkTI3kv9l0ds&ehbc=2E312F"
      width="100%"
      height="500"
      style="border:0; border-radius:12px;"
      allowfullscreen
      loading="lazy">
    </iframe>
  </div>
</section>

<section class="section parallax-container bg-gray-dark" data-parallax-img="{{ asset('images/home/client.png') }}">
    <div class="parallax-content">
        <div class="section-md owl-outer-navigation-wrap">
            <div class="container">
                <h2 class="breadcrumbs-custom__title text-center pb-4" style="color: #f5a63f;">
                    <span style="color:#fff;">Our Str</span>ategic Cli<span style="color:#fff;">ents</span>
                </h2>
                <div class="owl-carousel owl-carousel_style-1 text-center"
                     id="clients-carousel">
                    @if(isset($clients))
                      @foreach($clients as $client)
                        <div class="item">
                            <a class="link-image">
                                <img src="{{ Storage::disk('r2')->url($client->logo) }}" loading="lazy" alt="{{ $client->name ?? '' }} Picture" width="156" height="80"/>
                            </a>
                        </div>
                      @endforeach
                    @endif
                </div>
                <div class="owl-carousel-nav owl-outer-navigation"></div>
            </div>
        </div>
    </div>
</section>
</div>

@endsection
