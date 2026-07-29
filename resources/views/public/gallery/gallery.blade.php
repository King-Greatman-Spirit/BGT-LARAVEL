@extends('public.layouts.base')
@section('title', 'Gallery')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/gallery.png') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">Media (gallery)</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
        <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">Media (gallery)</li>
    </ul>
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
      @if(isset($awards))
        @foreach($awards as $item)
        <div class="item">
          <div class="thumb-corporate__inner">
            <img src="{{ Storage::disk('r2')->url($item->image) }}" loading="lazy" alt="{{ $item->name ?? '' }}" style="width: 100%; height: 400px; object-fit: cover; aspect-ratio: 3/2;"/>
          </div>
        </div>
        @endforeach
      @endif
    </div>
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
        "responsiveClass": true,
        "responsive": {
          "0": {"items": 1},
          "576": {"items": 2},
          "992": {"items": 3},
          "1200": {"items": 3}
        }
      }'
    >
			@if(isset($our_excellence))
			  @foreach($our_excellence as $item)
				<div class="thumb-janez">
					<figure class="thumb-janez__image-wrap">
            <img src="{{ Storage::disk('r2')->url($item->image) }}" loading="lazy" alt="{{ $item->name ?? '' }}" style="width: 100%; height: 400px; object-fit: cover; aspect-ratio: 3/2;"/>
          </figure>
					<div class="thumb-janez__content bg-gray-dark">
						<div class="thumb-janez__content-inner">
							<h3>{{ $item->name ?? '' }}</h3>
						</div>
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
            <img src="{{ Storage::disk('r2')->url($site->image) }}" loading="lazy" alt="{{ $site->name ?? '' }}" style="width: 100%; height: 400px; object-fit: cover; aspect-ratio: 3/2;"/>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

<section class="section section-lg bg-default text-center">
  <div class="container-fullwidth">
	<h2 style="margin-top: 30px;">
    <span style="color:#f5a63f;">BGT Ex</span><span style="color:#00005b;">ecutives</span>
    <span style="color:#f5a63f;"> at Conf</span><span style="color:#00005b;">erences</span>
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
			@if(isset($conferences))
			  @foreach($conferences as $con)
				<div class="thumb-janez">
					<figure class="thumb-janez__image-wrap">
            <img src="{{ Storage::disk('r2')->url($con->image) }}" loading="lazy" alt="{{ $con->name ?? '' }}" style="width: 100%; height: 400px; object-fit: cover; aspect-ratio: 3/2;"/>
          </figure>
					<div class="thumb-janez__content bg-gray-dark">
						<div class="thumb-janez__content-inner">
							<h3>{{ $con->name ?? '' }}</h3>
						</div>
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
      <span style="color:#00005b;">BGT</span>
      <span style="color:#00005b;">Bas</span><span style="color:#f5a63f;">e Visit High</span><span style="color:#00005b;">lights</span>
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
      @if(isset($base_visits))
        @foreach($base_visits as $base)
        <div class="item">
          <div class="thumb-corporate__inner">
            <img src="{{ Storage::disk('r2')->url($base->image) }}" loading="lazy" alt="{{ $base->name ?? '' }}" style="width: 100%; height: 400px; object-fit: cover; aspect-ratio: 3/2;"/>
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
      <span style="color:#00005b;">Celebrating</span>
      <span style="color:#f5a63f;">Distinction</span>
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
      @if(isset($hand_shakes))
        @foreach($hand_shakes as $hand)
        <div class="item">
          <div class="thumb-corporate__inner">
            <img src="{{ Storage::disk('r2')->url($hand->image) }}" loading="lazy" alt="{{ $hand->name ?? '' }}" style="width: 100%; height: 400px; object-fit: cover; aspect-ratio: 3/2;"/>
          </div>
        </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

</div>

@endsection
