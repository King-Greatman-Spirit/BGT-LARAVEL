@extends('public.layouts.base')
@section('title', 'Careers & Professional Training')

@section('content')

<div class="bgt-careers-page">

  <!-- HERO SECTION -->
  <section class="bgt-careers-hero">
    <div class="bgt-careers-hero__bg-mesh"></div>
    <div class="container">
      <div class="bgt-careers-hero__grid">
        
        <!-- Left Hero Content -->
        <div class="bgt-careers-hero__content">
          <div class="bgt-careers-badge">
            <span class="bgt-careers-badge__dot"></span>
            <span class="bgt-careers-badge__text">Join Our Elite Team • Technical & Engineering Excellence</span>
          </div>

          <h1 class="bgt-careers-hero__title">
            Empowering the Next Generation of <span class="bgt-careers-hero__title-gradient">Industry Leaders</span>
          </h1>

          <p class="bgt-careers-hero__description">
            At B.G. Technical Limited (BGT), we are committed to empowering professionals in oil & gas engineering, ICT, software development, and industrial field operations. Gain high-impact practical experience, master cutting-edge technologies, and build your career with industry pioneers.
          </p>

          <div class="bgt-careers-hero__actions">
            <a href="#specialization-tracks" class="bgt-btn bgt-btn--primary">
              <span>Explore Programs</span>
              <i class="fa-solid fa-arrow-down"></i>
            </a>
            <a href="{{ route('contact_us') }}" class="bgt-btn bgt-btn--outline">
              <span>Apply / Contact Us</span>
              <i class="fa-solid fa-paper-plane"></i>
            </a>
          </div>

          <!-- Quick Stats -->
          <div class="bgt-careers-hero__stats">
            <div class="bgt-stat-item">
              <span class="bgt-stat-item__num">5+</span>
              <span class="bgt-stat-item__label">Specialization Tracks</span>
            </div>
            <div class="bgt-stat-divider"></div>
            <div class="bgt-stat-item">
              <span class="bgt-stat-item__num">100%</span>
              <span class="bgt-stat-item__label">Practical Field Training</span>
            </div>
            <div class="bgt-stat-divider"></div>
            <div class="bgt-stat-item">
              <span class="bgt-stat-item__num">Global</span>
              <span class="bgt-stat-item__label">Industry Standards</span>
            </div>
          </div>
        </div>

        <!-- Right Hero Spotlight Visual (Using image 1.jpeg) -->
        <div class="bgt-careers-hero__visual">
          <div class="bgt-hero-card">
            <div class="bgt-hero-card__image-container">
              <img src="{{ asset('images/career/1.jpeg') }}" alt="BGT Professional Technical Field & Engineering Training" class="bgt-hero-card__img" />
              <div class="bgt-hero-card__overlay"></div>
            </div>
            <div class="bgt-hero-card__floating-badge bgt-hero-card__floating-badge--top">
              <div class="bgt-icon-circle"><i class="fa-solid fa-award"></i></div>
              <div>
                <strong>Industry Certified</strong>
                <span>Hands-on Mastery</span>
              </div>
            </div>
            <div class="bgt-hero-card__floating-badge bgt-hero-card__floating-badge--bottom">
              <div class="bgt-icon-circle bgt-icon-circle--accent"><i class="fa-solid fa-bolt"></i></div>
              <div>
                <strong>Real Field Experience</strong>
                <span>Oil, Gas & Technology</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- FEATURED IMAGE GALLERY SPOTLIGHT (Using 1.jpeg, 2.jpeg, and 3.jpeg ONLY) -->
  <section class="bgt-careers-gallery bgt-animate" data-bgt-animate>
    <div class="container">
      
      <div class="bgt-section-header text-center">
        <span class="bgt-section-header__tag">TRAINING IN ACTION</span>
        <h2 class="bgt-section-header__title">Practical Learning & Environment</h2>
        <p class="bgt-section-header__subtitle">
          Experience our state-of-the-art training operations, field work, and software engineering laboratories.
        </p>
      </div>

      <div class="bgt-careers-gallery__grid">
        
        <!-- Showcase Card 1 (1.jpeg) -->
        <div class="bgt-gallery-card bgt-gallery-card--featured">
          <div class="bgt-gallery-card__img-wrap">
            <img src="{{ asset('images/career/1.jpeg') }}" alt="Engineering & Technical Field Operations" loading="lazy" />
            <div class="bgt-gallery-card__glass-tag">Track 01 • Technical Field Ops</div>
          </div>
          <div class="bgt-gallery-card__content">
            <span class="bgt-gallery-card__category"><i class="fa-solid fa-gears"></i> Engineering Services</span>
            <h3 class="bgt-gallery-card__title">Engineering & Pipeline Field Operations</h3>
            <p class="bgt-gallery-card__text">
              Direct involvement in pipeline construction, inspection, facility maintenance, and structural rehabilitation.
            </p>
          </div>
        </div>

        <!-- Showcase Card 2 (2.jpeg) -->
        <div class="bgt-gallery-card">
          <div class="bgt-gallery-card__img-wrap">
            <img src="{{ asset('images/career/2.jpeg') }}" alt="ICT & Software Development Training" loading="lazy" />
            <div class="bgt-gallery-card__glass-tag">Track 02 • 
Oil & Gas Field Operations</div>
          </div>
          <div class="bgt-gallery-card__content">
            <span class="bgt-gallery-card__category"><i class="fa-solid fa-rig"></i>Field Operations</span>
            <h3 class="bgt-gallery-card__title">Oil & Gas Field Operations</h3>
            <p class="bgt-gallery-card__text">
             In Oil & Gas Field Operations, we offer hands-on training in pipeline pigging, hydro-testing, well intervention, and wireline logging.
            </p>
          </div>
        </div>

        <!-- Showcase Card 3 (3.jpeg) -->
        <div class="bgt-gallery-card">
          <div class="bgt-gallery-card__img-wrap">
            <img src="{{ asset('images/career/3.jpeg') }}" alt="HSE & Field Safety Standards" loading="lazy" />
            <div class="bgt-gallery-card__glass-tag">Track 03 • HSE & Safety</div>
          </div>
          <div class="bgt-gallery-card__content">
            <span class="bgt-gallery-card__category"><i class="fa-solid fa-shield-halved"></i> Safety & HSE</span>
            <h3 class="bgt-gallery-card__title">HSE Standards & Hazard Control</h3>
            <p class="bgt-gallery-card__text">
              Comprehensive industry safety regulations, risk management, hazard control, and environmental protection.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- SPECIALIZATION TRACKS SECTION -->
  <section id="specialization-tracks" class="bgt-careers-training bgt-animate" data-bgt-animate>
    <div class="container">
      
      <div class="bgt-careers-training__header text-center">
        <span class="bgt-section-header__tag">EXPLORE PROGRAMS</span>
        <h2 class="bgt-section-header__title">Training Specialization Tracks</h2>
        <p class="bgt-section-header__subtitle">
          Bridge the gap between academic learning and real industry operations with our targeted training programs.
        </p>
      </div>

      <div class="bgt-careers-accordion" id="accordion1" role="tablist" aria-multiselectable="false">
        
        <!-- Track 1 -->
        <div class="bgt-careers-accordion__card">
          <div class="bgt-careers-accordion__header" id="accordion1Heading1" role="tab">
            <a class="bgt-careers-accordion__trigger" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse1" aria-controls="accordion1Collapse1" aria-expanded="true" role="button">
              <span class="bgt-careers-accordion__icon"><i class="fa-solid fa-gears"></i></span>
              <span class="bgt-careers-accordion__title-text">Engineering & Technical Services</span>
              <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </a>
          </div>
          <div class="card-collapse collapse show" id="accordion1Collapse1" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading1">
            <div class="bgt-careers-accordion__body">
              <p>
                At B.G. Technical Limited, we provide top-notch training in Engineering & Technical Services, teaching individuals how to design, construct, and maintain pipeline infrastructure while gaining hands-on experience in pipeline inspection, maintenance, and rehabilitation. Trainees work on real-world field operations and facility maintenance projects, ensuring they develop practical expertise for industry applications.
              </p>
              <div class="bgt-accordion-tags">
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Pipeline Inspection</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Facility Rehabilitation</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Field Operations</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Track 2 -->
        <div class="bgt-careers-accordion__card">
          <div class="bgt-careers-accordion__header" id="accordion1Heading2" role="tab">
            <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse2" aria-controls="accordion1Collapse2" aria-expanded="false" role="button">
              <span class="bgt-careers-accordion__icon"><i class="fa-solid fa-laptop-code"></i></span>
              <span class="bgt-careers-accordion__title-text">ICT & Software Development</span>
              <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </a>
          </div>
          <div class="card-collapse collapse" id="accordion1Collapse2" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading2">
            <div class="bgt-careers-accordion__body">
              <p>
                In the field of ICT & Software Development, participants receive in-depth training in software engineering, cybersecurity, networking, and database management, equipping them with the technical skills needed to thrive in today's digital landscape. Through hands-on projects, they develop expertise in programming, cloud computing, and automation, learning how ICT solutions drive efficiency in oil & gas operations.
              </p>
              <div class="bgt-accordion-tags">
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Software Engineering</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Cybersecurity & Networks</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Industrial Automation</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Track 3 -->
        <div class="bgt-careers-accordion__card">
          <div class="bgt-careers-accordion__header" id="accordion1Heading3" role="tab">
            <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse3" aria-controls="accordion1Collapse3" aria-expanded="false" role="button">
              <span class="bgt-careers-accordion__icon"><i class="fa-solid fa-shield-halved"></i></span>
              <span class="bgt-careers-accordion__title-text">Health, Safety & Environment (HSE)</span>
              <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </a>
          </div>
          <div class="card-collapse collapse" id="accordion1Collapse3" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading3">
            <div class="bgt-careers-accordion__body">
              <p>
                Our Health, Safety & Environment (HSE) training ensures participants understand industry safety regulations, risk assessment, and hazard control, providing them with the necessary knowledge to implement environmental protection measures in industrial operations. With certification in HSE best practices, trainees are well-prepared to meet safety standards in oil & gas and other high-risk industries.
              </p>
              <div class="bgt-accordion-tags">
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Hazard Risk Assessment</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Environmental Protection</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Safety Best Practices</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Track 4 -->
        <div class="bgt-careers-accordion__card">
          <div class="bgt-careers-accordion__header" id="accordion1Heading4" role="tab">
            <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse4" aria-controls="accordion1Collapse4" aria-expanded="false" role="button">
              <span class="bgt-careers-accordion__icon"><i class="fa-solid fa-oil-well"></i></span>
              <span class="bgt-careers-accordion__title-text">Oil & Gas Field Operations</span>
              <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </a>
          </div>
          <div class="card-collapse collapse" id="accordion1Collapse4" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading4">
            <div class="bgt-careers-accordion__body">
              <p>
                In Oil & Gas Field Operations, we offer hands-on training in pipeline pigging, hydro-testing, well intervention, and wireline logging, helping trainees gain practical expertise in pipeline commissioning, decommissioning, and process safety. Additionally, we provide training on advanced leak detection, pressure monitoring, and pipeline integrity solutions, ensuring professionals stay ahead with cutting-edge technology.
              </p>
              <div class="bgt-accordion-tags">
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Pipeline Pigging & Testing</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Wireline Logging</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Leak Detection Tech</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Track 5 -->
        <div class="bgt-careers-accordion__card">
          <div class="bgt-careers-accordion__header" id="accordion1Heading5" role="tab">
            <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse5" aria-controls="accordion1Collapse5" aria-expanded="false" role="button">
              <span class="bgt-careers-accordion__icon"><i class="fa-solid fa-fire-burner"></i></span>
              <span class="bgt-careers-accordion__title-text">Welding & Fabrication Services</span>
              <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
            </a>
          </div>
          <div class="card-collapse collapse" id="accordion1Collapse5" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading5">
            <div class="bgt-careers-accordion__body">
              <p>
                For those interested in Welding & Fabrication Services, we train individuals to fabricate and install high-quality pipeline components, industrial structures, and equipment while also specializing in structural reinforcements, welding techniques, and industry safety standards.
              </p>
              <div class="bgt-accordion-tags">
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Structural Fabrication</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Advanced Welding</span>
                <span class="bgt-pill-tag"><i class="fa-solid fa-check"></i> Quality Control</span>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- BENEFITS & ADVANTAGES SECTION -->
  <section class="bgt-careers-benefits bgt-animate" data-bgt-animate>
    <div class="container">
      
      <div class="bgt-careers-benefits__header text-center">
        <span class="bgt-section-header__tag bgt-section-header__tag--light">WHY CHOOSE BGT</span>
        <h2 class="bgt-careers-benefits__title">Why Train with B.G. Technical Limited?</h2>
        <p class="bgt-careers-benefits__subtitle">
          Take the first step toward your future! Train with top industry experts and build your career with state-of-the-art infrastructure.
        </p>
      </div>

      <div class="bgt-careers-benefits__grid">
        
        <div class="bgt-benefit-card">
          <div class="bgt-benefit-card__icon"><i class="fa-solid fa-briefcase"></i></div>
          <h3 class="bgt-benefit-card__title">Real-World Application</h3>
          <p class="bgt-benefit-card__desc">
            Industry-focused training with hands-on, real-world project applications rather than theoretical classroom lectures.
          </p>
          <ul class="bgt-benefit-card__meta">
            <li><i class="fa-solid fa-location-dot"></i> Port Harcourt</li>
            <li><i class="fa-solid fa-clock"></i> Full-Time / Part-Time</li>
          </ul>
        </div>

        <div class="bgt-benefit-card">
          <div class="bgt-benefit-card__icon"><i class="fa-solid fa-microchip"></i></div>
          <h3 class="bgt-benefit-card__title">Cutting-Edge Technology</h3>
          <p class="bgt-benefit-card__desc">
            Gain practical experience using modern pipeline pigging equipment, software tools, and advanced field instruments.
          </p>
          <ul class="bgt-benefit-card__meta">
            <li><i class="fa-solid fa-location-dot"></i> Port Harcourt</li>
            <li><i class="fa-solid fa-clock"></i> Interactive Workshops</li>
          </ul>
        </div>

        <div class="bgt-benefit-card">
          <div class="bgt-benefit-card__icon"><i class="fa-solid fa-user-tie"></i></div>
          <h3 class="bgt-benefit-card__title">Expert Mentorship</h3>
          <p class="bgt-benefit-card__desc">
            Learn directly from seasoned veterans and specialists in oil & gas engineering, software development, and HSE.
          </p>
          <ul class="bgt-benefit-card__meta">
            <li><i class="fa-solid fa-location-dot"></i> Global Guidance</li>
            <li><i class="fa-solid fa-certificate"></i> Certified Instructors</li>
          </ul>
        </div>

        <div class="bgt-benefit-card">
          <div class="bgt-benefit-card__icon"><i class="fa-solid fa-network-wired"></i></div>
          <h3 class="bgt-benefit-card__title">Career Growth & Network</h3>
          <p class="bgt-benefit-card__desc">
            Expand your professional network, build long-term relationships, and unlock career opportunities in top energy firms.
          </p>
          <ul class="bgt-benefit-card__meta">
            <li><i class="fa-solid fa-location-dot"></i> Energy Sector</li>
            <li><i class="fa-solid fa-rocket"></i> Career Support</li>
          </ul>
        </div>

      </div>

    </div>
  </section>

  <!-- APPLICATION ROADMAP STEPS -->
  <section class="bgt-careers-roadmap bgt-animate" data-bgt-animate>
    <div class="container">
      
      <div class="bgt-section-header text-center">
        <span class="bgt-section-header__tag">YOUR JOURNEY</span>
        <h2 class="bgt-section-header__title">How to Get Started</h2>
        <p class="bgt-section-header__subtitle">A clear 4-step process from application to career launch.</p>
      </div>

      <div class="bgt-roadmap-grid">
        
        <div class="bgt-roadmap-step">
          <div class="bgt-roadmap-step__num">01</div>
          <h3 class="bgt-roadmap-step__title">Choose a Track</h3>
          <p class="bgt-roadmap-step__desc">Select your preferred training track in Engineering, ICT, HSE, Field Ops, or Welding.</p>
        </div>

        <div class="bgt-roadmap-step">
          <div class="bgt-roadmap-step__num">02</div>
          <h3 class="bgt-roadmap-step__title">Submit Application</h3>
          <p class="bgt-roadmap-step__desc">Reach out to our admissions & recruitment team with your academic or IT details.</p>
        </div>

        <div class="bgt-roadmap-step">
          <div class="bgt-roadmap-step__num">03</div>
          <h3 class="bgt-roadmap-step__title">Practical Training</h3>
          <p class="bgt-roadmap-step__desc">Participate in intensive practical field work, software labs, and safety drills.</p>
        </div>

        <div class="bgt-roadmap-step">
          <div class="bgt-roadmap-step__num">04</div>
          <h3 class="bgt-roadmap-step__title">Career Launch</h3>
          <p class="bgt-roadmap-step__desc">Earn industry certifications and connect with leading energy & tech employers.</p>
        </div>

      </div>

    </div>
  </section>

  <!-- MAP & OFFICE LOCATIONS SECTION -->
  <section id="bgt-map" class="bgt-map bgt-animate" data-bgt-animate>
    <div class="bgt-map__accent"></div>
    <div class="bgt-map__accent"></div>

    <div class="container">
      <div class="bgt-map__container">

        <div class="bgt-map__layout">
          <aside class="bgt-office-selector" role="tablist" aria-label="Select an office">
            <div class="bgt-office-selector__group">
              <span class="bgt-office-selector__label">Headquarters</span>
              <button class="bgt-office-selector__item" data-office-id="port-harcourt-head-office" role="tab" aria-selected="true" type="button">
                <span class="bgt-office-selector__item-icon"><i class="fa-solid fa-building"></i></span>
                <span class="bgt-office-selector__item-meta">
                  <span class="bgt-office-selector__item-name">Port Harcourt, Nigeria</span>
                  <span class="bgt-office-selector__item-addr">149 Trans Amadi Industrial Layout, Port Harcourt, Rivers State</span>
                </span>
              </button>
            </div>
            <div class="bgt-office-selector__group">
              <span class="bgt-office-selector__label">Regional & Global Offices</span>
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

          <div class="bgt-map__interactive bgt-map__interactive--passive" id="bgtCareersMapInteractive">
            <div class="bgt-map__activate-hint"><i class="fa-solid fa-mouse-pointer"></i> Click to interact with map</div>
          </div>
        </div>

      </div>
    </div>
  </section>

@include('public.includes.faq', ['faqCategories' => $faqCategories, 'faqTitleNavy' => 'Careers', 'faqTitleOrange' => 'FAQ', 'faqLabel' => 'Working With Us'])

  <!-- CTA BANNER SECTION -->
  <section class="bgt-careers-cta bgt-animate" data-bgt-animate>
    <div class="container">
      <div class="bgt-careers-cta__card">
        <div class="bgt-careers-cta__content">
          <h2 class="bgt-careers-cta__title">Ready to Take the Next Step in Your Technical Career?</h2>
          <p class="bgt-careers-cta__text">
            Join B.G. Technical Limited today and gain hands-on expertise with industry-leading professionals.
          </p>
        </div>
        <div class="bgt-careers-cta__action">
          <a class="bgt-btn bgt-btn--cta" href="{{ route('contact_us') }}">
            <span>Apply / Contact Us Today</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

</div>

@endsection
