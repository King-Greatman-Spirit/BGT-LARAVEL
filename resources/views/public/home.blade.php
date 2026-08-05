@extends('public.layouts.base')
@section('title', 'Home')

@section('content')

@include('public.includes.hero')

<div class="page">

<section class="bgt-about">
  <div class="container">
    <div class="bgt-about__header">
      <h2 class="bgt-about__title">Who We Are</h2>
    </div>
    <div class="bgt-about__body">
      <div class="bgt-about__content bgt-animate">
        <h3 class="bgt-about__subtitle">Excellence in Oil & Gas Services Since 1988</h3>
        <p class="bgt-about__text">B.G. Technical Limited (BGT), founded in 1988, provides oilfield services focused on pipeline integrity, process optimization, and energy infrastructure. It began with Shell in Forcados (1995) and has since expanded industry-wide.</p>
        <h3 class="bgt-about__subtitle">Our Mission</h3>
        <p class="bgt-about__text">B.G. Technical Limited delivers Inline Inspection, Commissioning, Pigging, Chemical De-Waxing/De-Scaling, Pigging Barrel Solutions, Process Safety, Security Systems, and Well &amp; Wireline Services across onshore, swamp, and offshore sectors of Nigeria&rsquo;s oil and gas industry.</p>
        <a class="bgt-about__btn" href="{{ asset('documents/BGT-IMS-Manual.pdf') }}" target="_blank">View BGT IMS Manual &rarr;</a>
      </div>
      <div class="bgt-about__media bgt-animate">
        <div class="carousel-container" id="carousel">
          <div class="carousel-wrapper" id="carouselWrapper"></div>
          <button class="nav-arrow prev" id="prevBtn" type="button" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
          <button class="nav-arrow next" id="nextBtn" type="button" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          <div class="carousel-indicators"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bgt-services bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-services__header">
      <span class="bgt-services__label">What We Do</span>
      <h2 class="bgt-services__title">
        <span class="bgt-services__title--navy">Our Products</span>
        <span class="bgt-services__title--orange"> & Services</span>
      </h2>
      <p class="bgt-services__intro">Integrated engineering, procurement, and project management solutions across the upstream, midstream, and downstream oil & gas sectors.</p>
    </div>
    @if(isset($services))
      <div class="bgt-services__grid">
        @foreach($services as $index => $service)
        <a class="bgt-services__card" href="{{ route('service', $service->slug) }}">
          <img class="bgt-services__card-image" src="{{ Storage::disk('r2')->url($service->image) }}" loading="lazy" alt="{{ $service->name ?? '' }}"/>
          <div class="bgt-services__card-overlay">
            <span class="bgt-services__card-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <h3 class="bgt-services__card-title">{{ $service->name }}</h3>
            @if($service->description)
            <p class="bgt-services__card-desc">{{ Str::limit($service->description, 100) }}</p>
            @endif
            <span class="bgt-services__card-btn">Learn More <i class="fa-solid fa-arrow-right"></i></span>
          </div>
        </a>
        @endforeach
      </div>
    @endif
  </div>
</section>

<section class="bgt-transition bgt-animate" data-bgt-animate>
  <svg class="bgt-transition__svg" viewBox="0 0 1200 48" preserveAspectRatio="none" aria-hidden="true">
    <path class="bgt-transition__track" d="M 0,24 L 180,24 L 180,14 L 480,14 L 480,34 L 800,34 L 800,14 L 1080,14 L 1080,24 L 1200,24" />
    <path class="bgt-transition__line" d="M 0,24 L 180,24 L 180,14 L 480,14 L 480,34 L 800,34 L 800,14 L 1080,14 L 1080,24 L 1200,24" />
    <path class="bgt-transition__dot" d="M 0,24 L 180,24 L 180,14 L 480,14 L 480,34 L 800,34 L 800,14 L 1080,14 L 1080,24 L 1200,24" />
  </svg>
</section>

<section class="bgt-expertise">
  <div class="container">
    <div class="bgt-expertise__body">
      <div class="bgt-expertise__content bgt-animate">
        <div class="bgt-expertise__header">
          <h2 class="bgt-expertise__title">
            <span class="bgt-expertise__title--orange">Unmatched </span>
            <span class="bgt-expertise__title--navy">Expertise</span>
          </h2>
          <span class="bgt-expertise__since">Since <span>1988</span></span>
        </div>
        <p class="bgt-expertise__text">
          For over two decades, 
          <strong>BG Technical Limited</strong> 
          has been at the forefront of engineering excellence, providing 
          <strong>cutting-edge pipeline integrity solutions,</strong> 
           process optimization, and 
          <strong>energy infrastructure services.</strong>
          Our unwavering commitment to precision, safety, and innovation has earned us 
          <strong>industry-wide trust.</strong>
        </p>
        <div class="bgt-expertise__actions">
          <a class="bgt-expertise__btn" href="{{ asset('documents/BGT-corporate-profile.pdf') }}" target="_blank">
            View BGT Corporate Profile &rarr;
          </a>
          <a class="bgt-expertise__video" href="https://www.youtube.com/watch?v=af709HptT5c" data-lightgallery="item">
            <span class="link link-video"></span>
            <span class="bgt-expertise__video-label">
              B.G. Technical Limited <br> Watch <span>Our Story!</span>
            </span>
          </a>
        </div>
      </div>
      <div class="bgt-expertise__stats bgt-animate">
        <div class="bgt-expertise__stats-grid">
          <div class="bgt-expertise__stat-card">
            <div class="bgt-expertise__stat-icon"><i class="fa-solid fa-trophy"></i></div>
            <div class="bgt-expertise__stat-number">
              <span class="counter" data-count="25">0</span>
              <span class="bgt-expertise__stat-suffix">+</span>
            </div>
            <p class="bgt-expertise__stat-label">Years of Industry Leadership</p>
          </div>
          <div class="bgt-expertise__stat-card">
            <div class="bgt-expertise__stat-icon"><i class="fa-solid fa-globe"></i></div>
            <div class="bgt-expertise__stat-number">
              <span class="counter" data-count="50">0</span>
              <span class="bgt-expertise__stat-suffix">+</span>
            </div>
            <p class="bgt-expertise__stat-label">Global Strategic Partners</p>
          </div>
          <div class="bgt-expertise__stat-card bgt-expertise__stat-card--highlight">
            <div class="bgt-expertise__stat-icon"><i class="fa-solid fa-star"></i></div>
            <div class="bgt-expertise__stat-number">
              <span class="bgt-expertise__stat-prefix">#</span>
              <span class="bgt-expertise__stat-value">01</span>
            </div>
            <p class="bgt-expertise__stat-label">Leading Energy Solutions Provider</p>
          </div>
          <div class="bgt-expertise__stat-card">
            <div class="bgt-expertise__stat-icon"><i class="fa-solid fa-briefcase"></i></div>
            <div class="bgt-expertise__stat-number">
              <span class="counter" data-count="180">0</span>
              <span class="bgt-expertise__stat-suffix">+</span>
            </div>
            <p class="bgt-expertise__stat-label">Successful Projects Delivered</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bgt-awards bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-awards__header">
      <h2 class="bgt-awards__title">
        <span class="bgt-awards__title--navy">Celebrating O</span><span class="bgt-awards__title--orange">ur Excellence</span>
      </h2>
    </div>
    @if(isset($awards))
      <div class="bgt-awards__grid">
        @foreach($awards as $award)
        <a class="bgt-awards__card" href="{{ route('award.show', $award->id) }}">
          <div class="bgt-awards__card-image">
            <img src="{{ Storage::disk('r2')->url($award->image) }}" loading="lazy" alt="{{ $award->name ?? '' }}" width="481" height="383"/>
            <div class="bgt-awards__card-overlay">
              <h3 class="bgt-awards__card-title">{{ $award->name ?? '' }}</h3>
              <span class="bgt-awards__card-btn">View More <i class="fa-solid fa-arrow-right"></i></span>
            </div>
          </div>
        </a>
        @endforeach
      </div>
      <div class="bgt-awards__footer">
        <a class="bgt-awards__btn" href="{{ route('gallery') }}">See All Awards <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    @endif
  </div>
</section>

<section class="bgt-testimonials bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-testimonials__header">
      <h2 class="bgt-testimonials__title">
        <span class="bgt-testimonials__title--white">Happy Clients, Happy Stories</span>
        <span class="bgt-testimonials__title--orange"> (Testimonials)</span>
      </h2>
    </div>
    <div class="bgt-testimonials__trust">
      <p class="bgt-testimonials__trust-text">Trusted by leading organisations across <span>Nigeria&rsquo;s oil &amp; gas industry</span></p>
    </div>
    @if(isset($testimonials) && count($testimonials) > 0)
    <div class="bgt-testimonials__grid">
      @foreach($testimonials as $testimonial)
      <div class="bgt-testimonials__card">
        <div class="bgt-testimonials__card-header">
          <img class="bgt-testimonials__card-image"
               src="{{ Storage::disk('r2')->url($testimonial->image ?? '') }}"
               loading="lazy"
               alt="{{ $testimonial->name ?? '' }}"
                height="52"/>
          <div class="bgt-testimonials__card-meta">
            <span class="bgt-testimonials__card-name">{{ $testimonial->name ?? '' }}</span>
            @if($testimonial->position)
            <span class="bgt-testimonials__card-position">{{ $testimonial->position }}</span>
            @endif
          </div>
        </div>
        <div class="bgt-testimonials__icon"><i class="fa-solid fa-quote-right"></i></div>
        <p class="bgt-testimonials__quote">{{ $testimonial->content ?? '' }}</p>
      </div>
      @endforeach
    </div>
    <div class="bgt-testimonials__footer">
      <a class="bgt-testimonials__btn" href="{{ route('testimonial') }}">View All Testimonials <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @endif
  </div>
</section>

<section class="bgt-recognitions bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-recognitions__header">
      <h2 class="bgt-recognitions__title">
        <span class="bgt-recognitions__title--navy">Industry Awards</span>
        <span class="bgt-recognitions__title--orange"> & Recognitions</span>
      </h2>
      <p class="bgt-recognitions__subtitle">Celebrating decades of engineering excellence, innovation, safety, and industry leadership.</p>
    </div>
    <div class="bgt-recognitions__trust">
      <p class="bgt-recognitions__trust-text"><span>Honouring over three decades</span> of excellence in engineering and energy services.</p>
    </div>
    @if(isset($recognitions))
    <div class="bgt-recognitions__grid">
      @foreach($recognitions as $recognition)
      <a class="bgt-recognitions__card" href="{{ route('gallery') }}">
        <div class="bgt-recognitions__card-image">
          <img src="{{ Storage::disk('r2')->url($recognition->image) }}" loading="lazy" alt="{{ $recognition->name ?? '' }}" width="600"/>
          <div class="bgt-recognitions__card-overlay">
            @if($recognition->name)
            <span class="bgt-recognitions__card-title">{{ $recognition->name }}</span>
            @endif
            @if($recognition->description)
            <span class="bgt-recognitions__card-desc">{{ $recognition->description }}</span>
            @endif
            <span class="bgt-recognitions__card-btn">View Details <i class="fa-solid fa-arrow-right"></i></span>
          </div>
        </div>
        <div class="bgt-recognitions__card-body">
          @if($recognition->name)
          <span class="bgt-recognitions__card-name">{{ $recognition->name }}</span>
          @endif
          @if($recognition->description)
          <p class="bgt-recognitions__card-excerpt">{{ $recognition->description }}</p>
          @endif
        </div>
      </a>
      @endforeach
    </div>
    <div class="bgt-recognitions__footer">
      <a class="bgt-recognitions__btn" href="{{ route('gallery') }}">Explore All Awards <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @endif
  </div>
</section>

<section class="bgt-partners bgt-animate" data-bgt-animate>
    <div class="container">
        <div class="bgt-partners__header">
            <h2 class="bgt-partners__title">Our Valued Partners</h2>
            <p class="bgt-partners__subtitle">Trusted partnerships with leading organisations across the energy and engineering sector.</p>
        </div>
    </div>
    @if(isset($partners))
    @php
        $logos = $partners->map(function($p) {
            return [
                'url' => Storage::disk('r2')->url($p->logo),
                'name' => $p->name ?? 'Partner Logo',
                'link' => $p->link ?: '#'
            ];
        });
    @endphp
    <div class="bgt-partners__wall" data-partners-wall>
        <div class="bgt-partners__track" data-partners-track>
            @foreach($logos as $logo)
            <div class="bgt-partners__logo-item">
                <a href="{{ $logo['link'] }}" target="_blank" rel="noopener" aria-label="{{ $logo['name'] }}">
                    <img src="{{ $logo['url'] }}" loading="lazy" alt="{{ $logo['name'] }}" height="50">
                </a>
            </div>
            @endforeach
            @foreach($logos as $logo)
            <div class="bgt-partners__logo-item">
                <a href="{{ $logo['link'] }}" target="_blank" rel="noopener" aria-label="{{ $logo['name'] }}">
                    <img src="{{ $logo['url'] }}" loading="lazy" alt="{{ $logo['name'] }}" height="50">
                </a>
            </div>
            @endforeach
        </div>
    </div>
    <script>
    (function(){
        var wall = document.querySelector('[data-partners-wall]');
        if (!wall) return;
        var track = wall.querySelector('[data-partners-track]');
        if (!track) return;
        var pos = 0;
        var speed = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 0.4;
        var isPaused = false;
        var isHeld = false;
        var startX = 0;
        var dragStartPos = 0;
        var animId = null;

        function step() {
            if (!isPaused && !isHeld) {
                pos -= speed;
                var total = track.scrollWidth / 2;
                if (Math.abs(pos) >= total) {
                    pos += total;
                }
                track.style.transform = 'translateX(' + pos + 'px)';
            }
            animId = requestAnimationFrame(step);
        }

        wall.addEventListener('mouseenter', function(){ isPaused = true; });
        wall.addEventListener('mouseleave', function(){ isPaused = false; if(isHeld) isHeld = false; });

        wall.addEventListener('mousedown', function(e){
            isHeld = true;
            startX = e.clientX;
            dragStartPos = pos;
            wall.style.cursor = 'grabbing';
        });

        window.addEventListener('mousemove', function(e){
            if (!isHeld) return;
            var dx = e.clientX - startX;
            pos = dragStartPos + dx;
            track.style.transform = 'translateX(' + pos + 'px)';
        });

        window.addEventListener('mouseup', function(){
            if (isHeld) isHeld = false;
            wall.style.cursor = 'grab';
        });

        wall.addEventListener('touchstart', function(e){
            isHeld = true;
            startX = e.touches[0].clientX;
            dragStartPos = pos;
        }, { passive: true });

        wall.addEventListener('touchmove', function(e){
            if (!isHeld) return;
            var dx = e.touches[0].clientX - startX;
            pos = dragStartPos + dx;
            track.style.transform = 'translateX(' + pos + 'px)';
        }, { passive: true });

        wall.addEventListener('touchend', function(){
            isHeld = false;
        }, { passive: true });

        step();
    })();
    </script>
    @endif
</section>

@if(isset($caseStudies) && $caseStudies->count() > 0)
<section class="bgt-news bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-news__header">
      <h2 class="bgt-news__title">
        <span class="bgt-news__title--navy">Case </span>
        <span class="bgt-news__title--orange">Studies</span>
      </h2>
      <a class="bgt-news__link" href="{{ route('case-studies') }}">See All Case Studies</a>
    </div>

    <div class="bgt-case-studies__grid">
      @foreach($caseStudies as $caseStudy)
      <article class="bgt-case-studies__card">
        <a class="bgt-case-studies__card-image" href="{{ route('case-study', $caseStudy->slug) }}">
          <img src="{{ $caseStudy->cover_image ? Storage::disk('r2')->url($caseStudy->cover_image) : asset('images/banner/one.jpg') }}" loading="lazy" alt="{{ $caseStudy->title ?? '' }}" />
          @if($caseStudy->service)
          <span class="bgt-case-studies__card-tag">{{ $caseStudy->service->name ?? '' }}</span>
          @endif
        </a>
        <div class="bgt-case-studies__card-body">
          @if($caseStudy->outcome)
          <span class="bgt-case-studies__card-outcome"><i class="fa-solid fa-arrow-trend-up"></i> {{ $caseStudy->outcome }}</span>
          @endif
          <h3 class="bgt-case-studies__card-title">
            <a href="{{ route('case-study', $caseStudy->slug) }}">{{ $caseStudy->title ?? '' }}</a>
          </h3>
          @if($caseStudy->summary)
          <p class="bgt-case-studies__card-excerpt">{{ Str::limit($caseStudy->summary, 100) }}</p>
          @endif
          <a class="bgt-case-studies__card-btn" href="{{ route('case-study', $caseStudy->slug) }}">Learn More</a>
        </div>
      </article>
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="bgt-news bgt-animate" data-bgt-animate>
	<div class="container">
		<div class="bgt-news__header">
			<h2 class="bgt-news__title">
				<span class="bgt-news__title--navy">Latest </span>
				<span class="bgt-news__title--orange">News</span>
			</h2>
			<a class="bgt-news__link" href="{{ route('blog') }}">See All News</a>
		</div>

		<div class="row row-50">
      @if(isset($articles))
        @foreach($articles as $article)
			<div class="col-md-6 col-lg-4">
				<article class="bgt-news__card">
          <div class="bgt-news__card-image">
            <img src="{{ Storage::disk('r2')->url($article->image) }}" loading="lazy" alt="{{ $article->title ?? '' }}" width="365" height="205"/>
          </div>
          <div class="bgt-news__card-body">
            <time class="bgt-news__card-date" datetime="{{ $article->created_at ?? now() }}">{{ \Carbon\Carbon::parse($article->created_at ?? now())->format('F d, Y') }}</time>
            <h3 class="bgt-news__card-title">
              <a href="{{ route('article', $article->slug) }}">{{ $article->title ?? '' }}</a>
            </h3>
            <a class="bgt-news__card-btn" href="{{ route('article', $article->slug) }}">Read More</a>
          </div>
				</article>
			</div>
			@endforeach
      @endif
		</div>
	</div>
</section>

<section class="bgt-clients bgt-animate" data-bgt-animate>
    <div class="container">
        <div class="bgt-clients__header">
            <h2 class="bgt-clients__title">
                <span class="bgt-clients__title--white">Strategic </span>
                <span class="bgt-clients__title--orange">Clients</span>
            </h2>
            <p class="bgt-clients__subtitle">Trusted by leading organisations across Nigeria's oil and gas industry through long-term partnerships and proven project delivery.</p>
        </div>
        @if(isset($clients))
        <div class="owl-carousel owl-carousel_style-1 text-center" id="clients-carousel">
            @foreach($clients as $client)
            <div class="bgt-clients__item">
                <div class="bgt-clients__logo-wrap">
                    @if($client->link)
                    <a href="{{ $client->link }}" target="_blank" rel="noopener" aria-label="{{ $client->name }}">
                        <img src="{{ Storage::disk('r2')->url($client->logo) }}" loading="lazy" alt="{{ $client->name ?? '' }} Logo"/>
                    </a>
                    @else
                    <img src="{{ Storage::disk('r2')->url($client->logo) }}" loading="lazy" alt="{{ $client->name ?? '' }} Logo"/>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

<section id="bgt-map" class="bgt-map bgt-animate" data-bgt-animate>
  <div class="bgt-map__accent"></div>
  <div class="bgt-map__accent"></div>

  <div class="container">
    <div class="bgt-map__container">

      <div class="bgt-map__layout">
        <aside class="bgt-office-selector" role="tablist" aria-label="Select an office">
          <div class="bgt-office-selector__group">
            <span class="bgt-office-selector__label">Head Office</span>
            <button class="bgt-office-selector__item" data-office-id="port-harcourt-head-office" role="tab" aria-selected="true" type="button">
              <span class="bgt-office-selector__item-icon"><i class="fa-solid fa-building"></i></span>
              <span class="bgt-office-selector__item-meta">
                <span class="bgt-office-selector__item-name">Head Office</span>
                <span class="bgt-office-selector__item-addr">149 Trans Amadi Industrial Layout, Port Harcourt, Rivers State, Nigeria</span>
              </span>
            </button>
          </div>
          <div class="bgt-office-selector__group">
            <span class="bgt-office-selector__label">International Offices</span>
            <button class="bgt-office-selector__item" data-office-id="lagos-office" role="tab" aria-selected="false" type="button">
              <span class="bgt-office-selector__item-icon"><i class="fa-solid fa-globe"></i></span>
              <span class="bgt-office-selector__item-meta">
                <span class="bgt-office-selector__item-name">Lagos, Nigeria</span>
                <span class="bgt-office-selector__item-addr">1 Femi Sule Street, Victoria Island, Lagos</span>
              </span>
            </button>
            <button class="bgt-office-selector__item" data-office-id="usa-office" role="tab" aria-selected="false" type="button">
              <span class="bgt-office-selector__item-icon"><i class="fa-solid fa-globe"></i></span>
              <span class="bgt-office-selector__item-meta">
                <span class="bgt-office-selector__item-name">United States</span>
                <span class="bgt-office-selector__item-addr">12808 West Airport Blvd, Sugar Land, TX</span>
              </span>
            </button>
          </div>
        </aside>
        <div class="bgt-map__interactive bgt-map__interactive--passive" id="bgtMapInteractive">
          <div class="bgt-map__activate-hint"><i class="fa-solid fa-mouse-pointer"></i> Click to interact with map</div>
        </div>
      </div>

    </div>
  </div>
</section>

</div>

@endsection
