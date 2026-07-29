@extends('public.layouts.base')
@section('title', 'Home')

@section('content')

<section class="section swiper-slider_style-1">
	<div class="swiper-container swiper-slider swiper-slider_height-1"
		data-loop="true"
		data-autoplay="5000"
		data-simulate-touch="true"
		data-additional-slides="0"
		data-custom-prev="#swiper-prev"
		data-custom-next="#swiper-next"
		data-custom-slide-effect="interLeaveEffect">
    <div class="swiper-wrapper">
		<div class="swiper-slide  bg-gray-dark">
			<div class="slide-inner" style="background-image: url('{{ asset('images/banner/one.jpg') }}');">
				<div class="swiper-slide-caption">
					<div class="container">
					<h1 style="color: white;" data-caption-animate="fadeInUpSmall">Turning <br> Big Ideas</h1>
					<div class="object-decorated"><span class="object-decorated__divider" data-caption-animate="fadeInRightSmall" data-caption-delay="300"></span>
						<h4 data-caption-animate="fadeInRightSmall" data-caption-delay="550">into Great Products</h4>
					</div>
					</div>
				</div>
			</div>
		</div>
		<div class="swiper-slide bg-gray-dark">
			<div class="slide-inner" style="background-image: url('{{ asset('images/banner/two.jpg') }}');">
			<div class="swiper-slide-caption">
				<div class="container">
				<h1 style="color: white;" data-caption-animate="fadeInUpSmall">Resilience <br> Revolutionary </h1>
				<div class="object-decorated"><span class="object-decorated__divider" data-caption-animate="fadeInRightSmall" data-caption-delay="300"></span>
					<h4 data-caption-animate="fadeInRightSmall" data-caption-delay="550">Excellence in Energy Solutions</h4>
				</div>
				</div>
			</div>
			</div>
		</div>
		<div class="swiper-slide bg-gray-dark">
			<div class="slide-inner" style="background-image: url('{{ asset('images/banner/three.jpg') }}');">
			<div class="swiper-slide-caption">
				<div class="container">
				<h1 style="color: white;" data-caption-animate="fadeInUpSmall">Reliable <br> Solutions</h1>
				<div class="object-decorated"><span class="object-decorated__divider" data-caption-animate="fadeInRightSmall" data-caption-delay="300"></span>
					<h4 data-caption-animate="fadeInRightSmall" data-caption-delay="550">for Industrial Environment</h4>
				</div>
				</div>
			</div>
			</div>
		</div>
		<div class="swiper-slide bg-gray-dark">
			<div class="slide-inner" style="background-image: url('{{ asset('images/banner/six.jpg') }}');">
			<div class="swiper-slide-caption">
				<div class="container">
				<h1 data-caption-animate="fadeInUpSmall"><span style="color: white;">Zero <br> Compromise</span></h1>
				<div class="object-decorated"><span class="object-decorated__divider" data-caption-animate="fadeInRightSmall" data-caption-delay="300"></span>
					<h4 data-caption-animate="fadeInRightSmall" data-caption-delay="550"> Smart Engineering</h4>
				</div>
				</div>
			</div>
			</div>
		</div>
      </div>
      <div class="swiper-pagination"></div>
  </div>
  <div class="swiper-navigation swiper-navigation_modern">
      <div class="swiper-button-prev" id="swiper-prev"></div>
      <div class="swiper-button-next" id="swiper-next"></div>
  </div>
</section>

<div class="page">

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
  <div class="container container-wide wow fadeInUpSmall" data-wow-offset="150">
    <h2>
      <span style="color: #00005b;">Our Products</span>
      <span style="color: #f5a63f;"> & Services</span>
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
      @if(isset($services))
        @foreach($services as $service)
        <div class="item">
          <a class="thumb-corporate" href="{{ route('service', $service->slug) }}">
            <div class="thumb-corporate__inner">
              <img src="{{ Storage::disk('r2')->url($service->image) }}" loading="lazy" alt="{{ $service->name ?? '' }}" width="600" style="object-fit: cover; height: 400px;"/>
            </div>
            <p class="thumb-corporate__title" style="color: #f5a63f; font-size: 1.4rem;">
              {{$service->name}} <br> 
            </p>
          </a>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

<section class="section section-lg bg-gray-4">
    <div class="container">
        <div class="row row-50 justify-content-md-center flex-lg-row-reverse justify-content-lg-between align-items-lg-center">
            <div class="col-md-10 col-lg-6 col-xl-5 wow fadeInRight">
                <div class="block-wrap-1">
                    <h2><span style="color: #f5a63f;">Unmatched </span> <span style="color: #00005b;">Expertise</span>
                        <span class="object-decorated object-decorated_inline" style="max-width: 125px;">
                            <span class="object-decorated__divider hyphen" style="background-color: #00005b;"></span>
                            <span class="heading-5 bigyear" style="color: #00005b;">
															Since <span style="color: #f5a63f;">1988
														</span>
                        </span>
                    </h2>
                    <p style="color: black;">
                      For over two decades, 
                      <span style="color: #00005b; font-weight: bold;">BG Technical Limited</span> 
                      has been at the forefront of engineering excellence, providing 
                      <span style="color: #00005b; font-weight: bold;">cutting-edge pipeline integrity solutions,</span> 
                       process optimization, and 
                      <span style="color: #00005b; font-weight: bold;">energy infrastructure services.</span>
                      Our unwavering commitment to precision, safety, and innovation has earned us 
                      <span style="color: #00005b; font-weight: bold;">industry-wide trust.</span>
                    </p>
                    <div class="group-lg group-middle">
                        <a class="button button-dark-outline text-white" href="{{ asset('documents/BGT-corporate-profile.pdf') }}" target="_blank">
                          View BGT Corporate Profile →
                        </a>
                        <div>
                            <div class="unit flex-row align-items-center unit-spacing-xs">
                                <div class="unit-left" style="font-size: 0;">
                                    <a class="link link-video" href="https://www.youtube.com/watch?v=af709HptT5c" data-lightgallery="item"></a>
                                </div>
                                <div class="unit-body">
                                    <h5 style="font-weight: 700; color: #00005b;">
                                      B.G. Technical Limited <br> Watch <span style="color: #f5a63f;">Our Story!</span>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-10 col-lg-6 wow fadeInLeft">
                <div class="grid-layout-2x2">
                    <div class="grid-item">
                        <article class="box-counter-modern">
                            <div class="box-counter-modern__wrap">
                                <div class="counter" data-count="25" style="color: #f5a63f;">0</div>
                            </div>
                            <p class="box-counter-modern__title fw-bold" style="color: #00005b;">Years of Industry Leadership</p>
                        </article>
                    </div>
                    <div class="grid-item">
                        <article class="box-counter-modern">
                            <div class="box-counter-modern__wrap">
                                <div class="counter" data-count="50" style="color: #f5a63f;">0</div>
                            </div>
                            <p class="box-counter-modern__title fw-bold" style="color: #00005b;">Global Strategic Partners</p>
                        </article>
                    </div>
                    <div class="grid-item">
                        <article class="box-counter-modern">
                            <div class="box-counter-modern__wrap" style="color: #f5a63f;">
														<span class="bighash">#</span>
														<span class="big">01</span>
							</div>
                            <p class="box-counter-modern__title fw-bold" style="color: #00005b;">Leading Energy Solutions Provider</p>
                        </article>
                    </div>
                    <div class="grid-item">
                        <article class="box-counter-modern">
                            <div class="box-counter-modern__wrap">
                                <div class="counter" data-count="500" style="color: #f5a63f;">0</div>
                            </div>
                            <p class="box-counter-modern__title fw-bold" style="color: #00005b;">Successful Projects Delivered</p>
                        </article>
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

<section class="section section-lg bg-default text-center" style="background: #00005b;">
  <div class="container">
    <h2 class="breadcrumbs-custom__title" style="color: #ffffff;">
      Happy Clients, Happy Stories (Testimonials)
    </h2>

    <div class="testimonial-carousel-container" id="testimonialCarousel">
      <div class="testimonial-carousel-wrapper" id="testimonialWrapper">
        @if(isset($testimonials))
          @foreach($testimonials as $testimonial)
        <div class="carousel-testimonial-slide @if($loop->first) carousel-active @endif">
          <article class="carousel-testimonial-card">
            <div class="carousel-testimonial-header">
              <div class="carousel-testimonial-image-wrap">
                <img class="carousel-testimonial-image"
                     src="{{ Storage::disk('r2')->url($testimonial->image) }}" 
                     loading="lazy"
                     alt="{{ $testimonial->name ?? '' }} Picture"
                     width="120" height="120" />
              </div>
            </div>
            <div class="carousel-testimonial-main">
              <p class="carousel-testimonial-quote">
                {{ $testimonial->content ?? '' }}
              </p>
              <ul class="carousel-testimonial-meta">
                <li><span class="carousel-testimonial-name">{{ $testimonial->name ?? '' }}</span></li> ||
                <li><span class="carousel-testimonial-position">{{ $testimonial->location ?? 'Nigeria' }}</span></li>
              </ul>
            </div>
          </article>
        </div>
          @endforeach
        @endif
      </div>

      <button class="nav-arrow prev" style="background: #f5a63f;" id="prevBtn"><i class="fa-solid fa-chevron-left"></i></button>
      <button class="nav-arrow next" style="background: #f5a63f;" id="nextBtn"><i class="fa-solid fa-chevron-right"></i></button>

      <div class="pause-overlay">Paused</div>
    </div>
  </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container container-wide wow fadeInUpSmall" data-wow-offset="150">
    <h2 style="margin-top: 30px;">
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

@if(isset($projects) && count($projects) > 0)
<section class="section section-lg bg-default text-center">
  <div class="container-fullwidth">
		<h2> <span style="color: #00005b;">Latest </span> <span style="color: #f5a63f;">Projects </span> </h2>
		<div class="owl-carousel owl-carousel_style-2 wow fadeIn"
			data-items="1" data-md-items="2" data-lg-items="3"
			data-xl-items="4" data-loop="true" data-stage-padding="0"
			data-sm-stage-padding="20" data-md-stage-padding="0"
			data-sm-margin="15" data-lg-margin="0"
			data-owl='{"nav":true,"dots":true}'
		>
			@foreach($projects as $project)
				<div class="thumb-janez">
					<figure class="thumb-janez__image-wrap"><img src="{{ Storage::disk('r2')->url(($project->images->first()->image ?? '')) }}" loading="lazy" alt="{{ $project->title ?? '' }}" width="481" height="383"/></figure>
					<div class="thumb-janez__content bg-gray-dark">
						<div class="thumb-janez__content-inner">
							<h5>{{ $project->title ?? '' }}</h5>
							<p style="color: #f5a63f;">{{ Str::limit($project->description ?? '', 100) }}</p>
							<a class="button button-xs button-darker" href="{{ route('contact_us') }}">Get in Touch</a>
						</div>
					</div>
				</div>
			@endforeach
	  </div>
  </div>
</section>
@endif

<section class="section section-lg bg-default">
	<div class="container">
		<div class="section__header">
			<h2>
				<span style="color: #00005b;"> Latest</span>
				<span style="color: #f5a63f;"> News</span>
			</h2>
			<div class="section__header-element">
				<h4>
					<a class="link link-lg" href="{{ route('blog') }}">See All News </a>
				</h4>
			</div>
		</div>

		<div class="row row-50">
      @if(isset($articles))
        @foreach($articles as $article)
			<div class="col-md-6 col-lg-4 wow fadeInRightSmall">
				<article class="post-minimal">
          <img class="post-modern__image" src="{{ Storage::disk('r2')->url($article->image) }}" loading="lazy" alt="{{ $article->title ?? '' }}" width="365" height="215"/>
          <time class="post-minimal__time" datetime="2022">{{ \Carbon\Carbon::parse($article->created_at ?? now())->format('F d, Y') }}</time>
          <div class="post-minimal__divider"></div>
          <h6 class="post-minimal__title">
						<a href="{{ route('article', $article->slug) }}">{{ $article->title ?? '' }}</a>
					</h6>
          <a class="button button-xs buton" href="{{ route('article', $article->slug) }}">
						read more
					</a>
				</article>
			</div>
			@endforeach
      @endif
		</div>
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

</div>

@endsection
