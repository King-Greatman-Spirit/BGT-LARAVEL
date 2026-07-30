@extends('public.layouts.base')
@section('title', 'Testimonials')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/testimonial.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">Testimonials</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
        <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">Testimonials</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default text-center test-sec" style="background: #00005b;">
    <div class="container" style="margin-top: 2rem;">
      <h2 class="breadcrumbs-custom__title" style="color: #f5a63f;">
        Happy<span style="color:#fff;"> Clients,</span>
  			 Happy<span style="color:#fff;"> Stories (Testim</span>onials)
      </h2>
      <div class="row row-50">
        @if(isset($testimonials))
          @foreach($testimonials as $testimonial)
          <div class="col-md-6 col-lg-4 wow fadeInUpSmall">
              <article class="quote-creative">
                  <div class="quote-creative__header">
                      <div class="quote-creative__image-wrap">
                          <img class="quote-creative__image"
                            src="{{ Storage::disk('r2')->url($testimonial->image ?? '') }}" 
                            loading="lazy"
                            alt="{{ $testimonial->name ?? '' }}"
                            width="200" style="height: 60px;"
                      />

                      </div>
                  </div>
                  <div class="quote-creative__main" style="background: #fff;">
                      <p class="carousel-testimonial-quote">
                          "{{ $testimonial->content ?? '' }}"
                      </p>
                      <ul class="quote-creative__meta">
                          <li><span class="cite">{{ $testimonial->name ?? '' }}</span></li>|
                          <li><span class="small">{{ $testimonial->position ?? '' }}</span></li>
                      </ul>
                  </div>
              </article>
          </div>
          @endforeach
        @endif
      </div>

      @if(isset($testimonials) && $testimonials instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <ul class="pagination-custom">
          @if($testimonials->onFirstPage())
          <li class="pagination-control shadem"><a href="{{ $testimonials->previousPageUrl() }}">Prev</a></li>
          @endif

          @for($num = 1; $num <= $testimonials->lastPage(); $num++)
          @if($testimonials->currentPage() == $num)
              <li class="active shadem"><a href="{{ $testimonials->url($num) }}">{{ $num }}</a></li>
          @else
              <li class="shadem"><a href="{{ $testimonials->url($num) }}">{{ $num }}</a></li>
          @endif
          @endfor

          @if($testimonials->hasMorePages())
          <li class="pagination-control shadem"><a href="{{ $testimonials->nextPageUrl() }}">Next</a></li>
          @endif
      </ul>
      @endif
    </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container-fullwidth">
	<h2 style="margin-top: 30px;"> 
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
			@if(isset($awards))
			  @foreach($awards as $award)
				<div class="thumb-janez">
					<figure class="thumb-janez__image-wrap">
            <img src="{{ Storage::disk('r2')->url($award->image ?? '') }}" loading="lazy" alt="{{ $award->name ?? '' }}" width="481" height="383"/>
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
                                <img src="{{ Storage::disk('r2')->url($partner->logo ?? '') }}" loading="lazy" alt="{{ $partner->name ?? '' }}" width="156" height="80"/>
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
            <img src="{{ Storage::disk('r2')->url($recognition->image ?? '') }}" loading="lazy" alt="{{ $recognition->name ?? '' }}" width="600" style="object-fit: cover; height: 400px;"/>
          </div>
        </div>
        @endforeach
      @endif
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
                                <img src="{{ Storage::disk('r2')->url($client->logo ?? '') }}" loading="lazy" alt="{{ $client->name ?? '' }}" width="156" height="80"/>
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
