@extends('public.layouts.base')
@section('title', 'About Us')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/about.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Who We Are</span>
    </div>
    <h2 class="breadcrumbs-custom__title">About Us</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">About Us</li>
    </ul>
  </div>
</section>

<section class="bgt-about-page bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-about-page__grid">

      <div class="bgt-about-page__content">
        <h3 class="bgt-about-page__subtitle">Excellence in Oil & Gas Services Since 1988</h3>
        <p class="bgt-about-page__text">B.G. Technical Limited (BGT), founded in 1988, provides oilfield services focused on pipeline integrity, process optimization, and energy infrastructure. It began with Shell in Forcados (1995) and has since expanded industry-wide.</p>
        <h3 class="bgt-about-page__subtitle">Our Mission</h3>
        <p class="bgt-about-page__text">B.G. Technical Limited delivers Inline Inspection, Commissioning, Pigging, Chemical De-Waxing/De-Scaling, Pigging Barrel Solutions, Process Safety, Security Systems, and Well &amp; Wireline Services across onshore, swamp, and offshore sectors of Nigeria&rsquo;s oil and gas industry.</p>
        <a class="bgt-about-page__btn" href="{{ asset('documents/BGT-IMS-Manual.pdf') }}" target="_blank">View BGT IMS Manual <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="bgt-about-page__media">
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

<section class="bgt-values bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-awards__header">
      <span class="bgt-values__eyebrow">The BGT Way</span>
      <h2 class="bgt-awards__title">
        <span class="bgt-awards__title--navy">What We </span><span class="bgt-awards__title--orange">Stand For</span>
      </h2>
      <p class="bgt-values__subtitle">The principles that guide our people, our work, and our commitment to excellence.</p>
    </div>

    @php $pdf = asset('documents/BGT-corporate-profile.pdf'); @endphp

    <div class="bgt-values__hierarchy">
      <div class="bgt-values__cards">

        <div class="bgt-values__card" data-node="0">
          <span class="bgt-values__card-index">01</span>
          <img class="bgt-values__card-image" src="{{ asset('images/about/vision.jpg') }}" alt="Vision" loading="lazy" />
          <h3 class="bgt-values__card-title">Our Vision</h3>
          <div class="bgt-values__preview">
            <p class="bgt-values__preview-text">To be Africa's most trusted partner in oil and gas pipeline integrity, process optimization, and energy infrastructure solutions — delivering unmatched value to every stakeholder.</p>
            <button class="bgt-values__read-more" type="button" data-expand>Read More <i class="fa-solid fa-chevron-down"></i></button>
          </div>
          <div class="bgt-values__full">
            <div class="bgt-values__full-text">
              <p>B.G. Technical Limited envisions a future where energy infrastructure across Africa and beyond is safer, smarter, and more sustainable. We strive to set the global benchmark for pipeline integrity, process safety, and engineering excellence.</p>
              <p>Our vision is built on a foundation of continuous innovation, environmental stewardship, and deep technical expertise — ensuring that every project we undertake leaves a lasting positive impact on the communities and industries we serve.</p>
            </div>
          </div>
        </div>

        <div class="bgt-values__card" data-node="1">
          <span class="bgt-values__card-index">02</span>
          <img class="bgt-values__card-image" src="{{ asset('images/about/miss.jpg') }}" alt="Mission" loading="lazy" />
          <h3 class="bgt-values__card-title">Our Mission</h3>
          <div class="bgt-values__preview">
            <p class="bgt-values__preview-text">B.G. Technical Limited delivers comprehensive inline inspection, commissioning, pigging, chemical de-waxing, and well &amp; wireline services across onshore, swamp, and offshore sectors.</p>
            <button class="bgt-values__read-more" type="button" data-expand>Read More <i class="fa-solid fa-chevron-down"></i></button>
          </div>
          <div class="bgt-values__full">
            <div class="bgt-values__full-text">
              <p>We are committed to providing end-to-end oilfield services that enhance production efficiency, ensure pipeline integrity, and optimize process safety. Our service portfolio includes:</p>
              <ul>
                <li>Inline Inspection &amp; Pipeline Integrity Management</li>
                <li>Pre-commissioning &amp; Commissioning Services</li>
                <li>Pigging &amp; Pipeline Cleaning Solutions</li>
                <li>Chemical De-Waxing, De-Scaling &amp; De-Sanding</li>
                <li>Pigging Barrel Engineering &amp; Fabrication</li>
                <li>Process Safety &amp; Security Systems</li>
                <li>Well &amp; Wireline Services</li>
              </ul>
              <p>Through strategic partnerships, ISO-certified processes, and a team of seasoned professionals, we deliver measurable results that exceed client expectations across Nigeria's oil and gas value chain.</p>
            </div>
          </div>
        </div>

        <div class="bgt-values__card" data-node="2">
          <span class="bgt-values__card-index">03</span>
          <img class="bgt-values__card-image" src="{{ asset('images/about/corevalue.jpg') }}" alt="Core Values" loading="lazy" />
          <h3 class="bgt-values__card-title">Our Core Values</h3>
          <div class="bgt-values__preview">
            <ul class="bgt-values__preview-text">
              <li>Honesty</li>
              <li>Reliability</li>
              <li>Team Spirit</li>
              <li>Obedience...</li>
            </ul>
            <button class="bgt-values__read-more" type="button" data-expand>+ More <i class="fa-solid fa-chevron-down"></i></button>
          </div>
          <div class="bgt-values__full">
            <div class="bgt-values__full-text">
              <ul>
                <li>Honesty — Conducting business with transparency and integrity at all levels.</li>
                <li>Reliability — Delivering on promises with consistency and accountability.</li>
                <li>Team Spirit — Fostering collaboration and mutual respect across every project.</li>
                <li>Obedience — Adhering strictly to safety protocols, regulations, and client requirements.</li>
                <li>Innovation — Continuously pursuing smarter, safer, and more efficient solutions.</li>
                <li>Excellence — Striving for the highest standards in everything we do.</li>
                <li>Safety First — Protecting our people, our assets, and the environment.</li>
                <li>Customer Focus — Building lasting partnerships through exceptional service.</li>
              </ul>
            </div>
          </div>
        </div>

      </div>

      <div class="bgt-values__cta">
        <a class="bgt-btn bgt-btn--primary" href="{{ $pdf }}" target="_blank">
          View Corporate Profile <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<script>
(function() {
  document.querySelectorAll('.bgt-values__card[data-node]').forEach(function(card) {
    var btn = card.querySelector('[data-expand]');
    if (!btn) return;
    var idx = card.getAttribute('data-node');
    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      card.classList.toggle('is-expanded');
      var isOpen = card.classList.contains('is-expanded');
      btn.innerHTML = isOpen
        ? 'Show Less <i class="fa-solid fa-chevron-up"></i>'
        : (idx === '2' ? '+ More <i class="fa-solid fa-chevron-down"></i>' : 'Read More <i class="fa-solid fa-chevron-down"></i>');
    });
  });
})();
</script>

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
    @endif
  </div>
</section>

<section class="bgt-testimonials bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-testimonials__header">
      <h2 class="bgt-testimonials__title">
        <span class="bgt-testimonials__title--white">Industry Awards</span>
        <span class="bgt-testimonials__title--orange"> & Recognitions</span>
      </h2>
    </div>
    @if(isset($recognitions))
    <div class="owl-carousel owl-carousel_style-2 wow fadeIn"
      data-items="1" data-md-items="2" data-lg-items="3"
      data-xl-items="3" data-loop="true" data-stage-padding="0"
      data-sm-stage-padding="20" data-md-stage-padding="0"
      data-sm-margin="15" data-lg-margin="0"
      data-owl='{"nav":true,"dots":true,"mouseDrag":true,"touchDrag":true,"loop":true,"autoplay":true,"autoplayTimeout":5000,"autoplayHoverPause":true,"responsiveClass":true,"responsive":{"0":{"items":1},"576":{"items":2},"992":{"items":3},"1200":{"items":3}}}'>
      @foreach($recognitions as $recognition)
      <div class="item">
        <div class="thumb-corporate__inner">
          <img src="{{ Storage::disk('r2')->url($recognition->image) }}" loading="lazy" alt="{{ $recognition->name ?? '' }}" width="600" style="object-fit: cover; height: 400px; border-radius: 12px;"/>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>

<section class="bgt-partners bgt-animate" data-bgt-animate style="padding: 64px 0;">
    <div class="container">
        <div class="bgt-partners__header">
            <h2 class="bgt-partners__title"><span style="color: var(--bgt-navy);">Our Valued</span> <span style="color: var(--bgt-navy);">Partners</span></h2>
        </div>
        @if(isset($partners))
        <div class="owl-carousel owl-carousel_style-1 text-center" id="partners-carousel">
            @foreach($partners as $partner)
              <div class="item">
                  <a class="link-image">
                      <img src="{{ Storage::disk('r2')->url($partner->logo) }}" loading="lazy" alt="{{ $partner->name ?? '' }} Picture" width="156" height="80"/>
                  </a>
              </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

<section class="bgt-clients bgt-animate" data-bgt-animate>
    <div class="container">
        <div class="bgt-clients__header">
            <h2 class="bgt-clients__title">
                <span class="bgt-clients__title--white">Our Strategic </span>
                <span class="bgt-clients__title--orange">Clients</span>
            </h2>
        </div>
        @if(isset($clients))
        <div class="owl-carousel owl-carousel_style-1 text-center" id="clients-carousel">
            @foreach($clients as $client)
              <div class="item">
                  <a class="link-image">
                      <img src="{{ Storage::disk('r2')->url($client->logo) }}" loading="lazy" alt="{{ $client->name ?? '' }} Picture" width="156" height="80"/>
                  </a>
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
        <div class="bgt-map__interactive bgt-map__interactive--passive" id="bgtAboutMapInteractive">
          <div class="bgt-map__activate-hint"><i class="fa-solid fa-mouse-pointer"></i> Click to interact with map</div>
        </div>
      </div>

    </div>
  </div>
</section>

</div>

@endsection
