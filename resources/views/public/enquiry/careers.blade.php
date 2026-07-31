@extends('public.layouts.base')
@section('title', 'Careers')

@section('content')

<div class="page">

<section class="bgt-careers-hero" style="background-image: url('{{ asset('images/navbar/itcareer.jpg') }}');">
  <div class="container">
    <div class="bgt-careers-hero__content">
      <div class="breadcrumbs-custom__accent">
        <span class="breadcrumbs-custom__accent-line"></span>
        <span class="breadcrumbs-custom__accent-label">Join Our Team</span>
      </div>
      <h2 class="bgt-careers-hero__title">Careers</h2>
      <ul class="bgt-careers-hero__breadcrumbs">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li class="active">Careers</li>
      </ul>
    </div>
  </div>
</section>

<section class="bgt-careers-training bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-careers-training__grid">
      <div class="bgt-careers-training__content">
        <h4 class="bgt-careers-training__heading">Bridge the Gap Between Learning & Industry!</h4>
        <p class="bgt-careers-training__intro">
            At B.G. Technical Limited (BGT) , we are committed to empowering the next generation of professionals
            in the oil & gas, engineering, ICT, and software development industries. Our specialized training programs are
            designed to equip individuals—including IT (Industrial Training) students and aspiring professionals —with
            the skills, experience, and knowledge needed to excel in these fields. Explore Training Opportunities in These Fields:
        </p>

        <div class="bgt-careers-accordion" id="accordion1" role="tablist" aria-multiselectable="false">
          <div class="bgt-careers-accordion__card">
            <div class="bgt-careers-accordion__header" id="accordion1Heading1" role="tab">
              <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse1" aria-controls="accordion1Collapse1" aria-expanded="false" role="button">
                Engineering & Technical Services
                <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
              </a>
            </div>
            <div class="card-collapse collapse show" id="accordion1Collapse1" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading1">
              <div class="bgt-careers-accordion__body">
                <p>
                    At B.G. Technical Limited, we provide top-notch training in Engineering & Technical Services, teaching individuals
                    how to design, construct, and maintain pipeline infrastructure while gaining hands-on experience in pipeline inspection,
                    maintenance, and rehabilitation. Trainees work on real-world field operations and facility maintenance projects,
                    ensuring they develop practical expertise for industry applications.
                </p>
              </div>
            </div>
          </div>
          <div class="bgt-careers-accordion__card">
            <div class="bgt-careers-accordion__header" id="accordion1Heading2" role="tab">
              <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse2" aria-controls="accordion1Collapse2" aria-expanded="false" role="button">
                ICT & Software Development
                <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
              </a>
            </div>
            <div class="card-collapse collapse" id="accordion1Collapse2" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading2">
              <div class="bgt-careers-accordion__body">
                <p>
                    In the field of ICT & Software Development, participants receive in-depth training in software engineering,
                    cybersecurity, networking, and database management, equipping them with the technical skills needed to thrive
                    in today's digital landscape. Through hands-on projects, they develop expertise in programming, cloud computing,
                    and automation, learning how ICT solutions drive efficiency in oil & gas operations.
                </p>
              </div>
            </div>
          </div>
          <div class="bgt-careers-accordion__card">
            <div class="bgt-careers-accordion__header" id="accordion1Heading3" role="tab">
              <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse3" aria-controls="accordion1Collapse3" aria-expanded="false" role="button">
                Health, Safety & Environment (HSE)
                <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
              </a>
            </div>
            <div class="card-collapse collapse" id="accordion1Collapse3" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading3">
              <div class="bgt-careers-accordion__body">
                <p>
                    Our Health, Safety & Environment (HSE) training ensures participants understand industry safety regulations, risk assessment,
                    and hazard control, providing them with the necessary knowledge to implement environmental protection measures in industrial
                    operations. With certification in HSE best practices, trainees are well-prepared to meet safety standards in oil & gas
                    and other high-risk industries.
                </p>
              </div>
            </div>
          </div>
          <div class="bgt-careers-accordion__card">
            <div class="bgt-careers-accordion__header" id="accordion1Heading4" role="tab">
              <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse4" aria-controls="accordion1Collapse4" aria-expanded="false" role="button">
                Oil & Gas Field Operations
                <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
              </a>
            </div>
            <div class="card-collapse collapse" id="accordion1Collapse4" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading4">
              <div class="bgt-careers-accordion__body">
                <p>
                    In Oil & Gas Field Operations, we offer hands-on training in pipeline pigging, hydro-testing, well intervention, and wireline logging,
                    helping trainees gain practical expertise in pipeline commissioning, decommissioning, and process safety. Additionally, we provide
                    training on advanced leak detection, pressure monitoring, and pipeline integrity solutions, ensuring professionals stay
                    ahead with cutting-edge technology.
                </p>
              </div>
            </div>
          </div>
          <div class="bgt-careers-accordion__card">
            <div class="bgt-careers-accordion__header" id="accordion1Heading5" role="tab">
              <a class="bgt-careers-accordion__trigger collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse5" aria-controls="accordion1Collapse5" aria-expanded="false" role="button">
                Welding & Fabrication Services
                <span class="bgt-careers-accordion__arrow"><i class="fa-solid fa-chevron-down"></i></span>
              </a>
            </div>
            <div class="card-collapse collapse" id="accordion1Collapse5" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading5">
              <div class="bgt-careers-accordion__body">
                <p>
                    For those interested in Welding & Fabrication Services, we train individuals to fabricate and install high-quality pipeline components,
                    industrial structures, and equipment while also specializing in structural reinforcements, welding techniques, and industry safety standards.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="bgt-careers-training__media">
        <div class="bgt-careers-training__image-grid">
          <figure class="bgt-careers-training__image-wrap">
            <img src="{{ asset('images/career/dd.jpg') }}" alt="" width="598" height="384" loading="lazy"/>
          </figure>
          <figure class="bgt-careers-training__image-wrap">
            <img src="{{ asset('images/career/e.jpg') }}" alt="" width="598" height="384" loading="lazy"/>
          </figure>
          <figure class="bgt-careers-training__image-wrap">
            <img src="{{ asset('images/career/f.jpg') }}" alt="" width="598" height="384" loading="lazy"/>
          </figure>
          <figure class="bgt-careers-training__image-wrap">
            <img src="{{ asset('images/career/g.jpg') }}" alt="" width="598" height="384" loading="lazy"/>
          </figure>
        </div>
        <div class="bgt-careers-training__action">
          <a class="bgt-careers-training__btn" href="{{ route('contact_us') }}">Join Our Team Now <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bgt-careers-benefits bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-careers-benefits__header">
      <h3 class="bgt-careers-benefits__title">Why Train with B.<span>G.Technical Limited?</span></h3>
      <p class="bgt-careers-benefits__subtitle"><strong>Take the First Step Toward Your Future! Train with the Best. Build Your Future with B.G. Technical Limited!</strong></p>
    </div>
    <div class="bgt-careers-benefits__grid">
      <a class="bgt-careers-benefits__card" href="#">
        <h6 class="bgt-careers-benefits__card-title">Industry-focused training with real-world applications.</h6>
        <ul class="bgt-careers-benefits__card-meta">
          <li><i class="fa-solid fa-location-dot"></i> Port Harcourt</li>
          <li><i class="fa-solid fa-clock"></i> Full-Time / Part-Time</li>
        </ul>
      </a>
      <a class="bgt-careers-benefits__card" href="#">
        <h6 class="bgt-careers-benefits__card-title">Gain hands-on training with cutting-edge technology.</h6>
        <ul class="bgt-careers-benefits__card-meta">
          <li><i class="fa-solid fa-location-dot"></i> Port Harcourt</li>
          <li><i class="fa-solid fa-clock"></i> Full-Time / Part-Time</li>
        </ul>
      </a>
      <a class="bgt-careers-benefits__card" href="#">
        <h6 class="bgt-careers-benefits__card-title">Learn from experts in oil & gas and ICT</h6>
        <ul class="bgt-careers-benefits__card-meta">
          <li><i class="fa-solid fa-location-dot"></i> Port Harcourt</li>
          <li><i class="fa-solid fa-clock"></i> Full-Time / Part-Time</li>
        </ul>
      </a>
      <a class="bgt-careers-benefits__card" href="#">
        <h6 class="bgt-careers-benefits__card-title">Expand your network and career opportunities.</h6>
        <ul class="bgt-careers-benefits__card-meta">
          <li><i class="fa-solid fa-location-dot"></i> Port Harcourt</li>
          <li><i class="fa-solid fa-clock"></i> Full-Time / Part-Time</li>
        </ul>
      </a>
</div>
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
        <div class="bgt-map__interactive bgt-map__interactive--passive" id="bgtCareersMapInteractive">
          <div class="bgt-map__activate-hint"><i class="fa-solid fa-mouse-pointer"></i> Click to interact with map</div>
        </div>
      </div>

    </div>
  </div>
</section>

</div>

@endsection
