@extends('public.layouts.base')
@section('title', 'Careers')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/itcareer.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">Careers</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">Careers</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default">
  <div class="container">
    <div class="row justify-content-md-center justify-content-lg-start flex-lg-row-reverse align-items-lg-center row-50">
      <div class="col-md-10 col-lg-6">
        <div class="box-spacer-1">
          <h4 style="color: #f5a63f;">Bridge the Gap Between Learning & Industry!</h4>
          <p>
            At B.G. Technical Limited (BGT) , we are committed to empowering the next generation of professionals
            in the oil & gas, engineering, ICT, and software development industries. Our specialized training programs are
            designed to equip individuals—including IT (Industrial Training) students and aspiring professionals —with
            the skills, experience, and knowledge needed to excel in these fields. Explore Training Opportunities in These Fields:
          </p>

          <div class="card-group-custom card-group-corporate" id="accordion1" role="tablist" aria-multiselectable="false">
            <div class="card card-custom card-corporate">
              <div class="card-header" id="accordion1Heading1" role="tab">
                <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse1" aria-controls="accordion1Collapse1" aria-expanded="false" role="button" style="color: #f5a63f;">
                  Engineering & Technical Services
                    <div class="card-arrow"></div></a></div>
              </div>
              <div class="card-collapse collapse show" id="accordion1Collapse1" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading1">
                <div class="card-body">
                  <p>
                    At B.G. Technical Limited, we provide top-notch training in Engineering & Technical Services, teaching individuals
                    how to design, construct, and maintain pipeline infrastructure while gaining hands-on experience in pipeline inspection,
                    maintenance, and rehabilitation. Trainees work on real-world field operations and facility maintenance projects,
                    ensuring they develop practical expertise for industry applications.
                  </p>
                </div>
              </div>
            </div>
            <div class="card card-custom card-corporate">
              <div class="card-header" id="accordion1Heading2" role="tab">
                <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse2" aria-controls="accordion1Collapse2" aria-expanded="false" role="button" style="color: #f5a63f;">
                  ICT & Software Development
                    <div class="card-arrow"></div></a></div>
              </div>
              <div class="card-collapse collapse" id="accordion1Collapse2" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading2">
                <div class="card-body">
                  <p>
                    In the field of ICT & Software Development, participants receive in-depth training in software engineering,
                    cybersecurity, networking, and database management, equipping them with the technical skills needed to thrive
                    in today's digital landscape. Through hands-on projects, they develop expertise in programming, cloud computing,
                    and automation, learning how ICT solutions drive efficiency in oil & gas operations.
                  </p>
                </div>
              </div>
            </div>
            <div class="card card-custom card-corporate">
              <div class="card-header" id="accordion1Heading3" role="tab">
                <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse3" aria-controls="accordion1Collapse3" aria-expanded="false" role="button" style="color: #f5a63f;">
                  Health, Safety & Environment (HSE)
                    <div class="card-arrow"></div></a></div>
              </div>
              <div class="card-collapse collapse" id="accordion1Collapse3" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading3">
                <div class="card-body">
                  <p>
                    Our Health, Safety & Environment (HSE) training ensures participants understand industry safety regulations, risk assessment,
                    and hazard control, providing them with the necessary knowledge to implement environmental protection measures in industrial
                    operations. With certification in HSE best practices, trainees are well-prepared to meet safety standards in oil & gas
                    and other high-risk industries.
                  </p>
                </div>
              </div>
            </div>
            <div class="card card-custom card-corporate">
              <div class="card-header" id="accordion1Heading4" role="tab">
                <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse4" aria-controls="accordion1Collapse4" aria-expanded="false" role="button" style="color: #f5a63f;">
                  Oil & Gas Field Operations
                    <div class="card-arrow"></div></a></div>
              </div>
              <div class="card-collapse collapse" id="accordion1Collapse4" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading4">
                <div class="card-body">
                  <p>
                    In Oil & Gas Field Operations, we offer hands-on training in pipeline pigging, hydro-testing, well intervention, and wireline logging,
                    helping trainees gain practical expertise in pipeline commissioning, decommissioning, and process safety. Additionally, we provide
                    training on advanced leak detection, pressure monitoring, and pipeline integrity solutions, ensuring professionals stay
                    ahead with cutting-edge technology.
                  </p>
                </div>
              </div>
            </div>
            <div class="card card-custom card-corporate">
              <div class="card-header" id="accordion1Heading5" role="tab">
                <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion1" href="#accordion1Collapse5" aria-controls="accordion1Collapse5" aria-expanded="false" role="button" style="color: #f5a63f;">
                  Welding & Fabrication Services
                    <div class="card-arrow"></div></a></div>
              </div>
              <div class="card-collapse collapse" id="accordion1Collapse5" data-bs-parent="#accordion1" role="tabpanel" aria-labelledby="accordion1Heading5">
                <div class="card-body">
                  <p>
                    For those interested in Welding & Fabrication Services, we train individuals to fabricate and install high-quality pipeline components,
                    industrial structures, and equipment while also specializing in structural reinforcements, welding techniques, and industry safety standards.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-10 col-lg-6 text-center">
        <figure class="block-wrap-1 pic">
          <img src="{{ asset('images/career/dd.jpg') }}" alt="" width="598" height="384"/>
        </figure>
        <figure class="block-wrap-1 pic">
          <img src="{{ asset('images/career/e.jpg') }}" alt="" width="598" height="384"/>
        </figure>
        <figure class="block-wrap-1 pic">
          <img src="{{ asset('images/career/f.jpg') }}" alt="" width="598" height="384"/>
        </figure>
        <figure class="block-wrap-1 pic">
          <img src="{{ asset('images/career/g.jpg') }}" alt="" width="598" height="384"/>
        </figure>

        <div style="margin-top: 3rem;">
          <a class="button button-dark-outline" href="{{ route('contact_us') }}">join our team now</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-lg bg-gray-4 text-center">
  <div class="container">
    <h3 style="color: rgb(0, 0, 91);">Why Train with B.<span style="color: #f5a63f;">G.Technical Limited?</span></h3>
    <p style="color: black;">
      <strong>Take the First Step Toward Your Future! Train with the Best. Build Your Future with B.G. Technical Limited!</strong>
    </p>

    <div class="row justify-content-md-center justify-content-lg-start row-30">

      <div class="col-md-10 col-lg-6">
        <a class="block-vacancy" href="#">
          <h6 class="block-vacancy__title" style="color: #f5a63f;">Industry-focused training with real-world applications.</h6>
          <ul class="block-vacancy__meta">
            <li><span class="icon icon-primary material-icons-location_on"></span>
              <span style="color: black;">Port Harcourt</span>
            </li>
            <li><span class="icon icon-primary material-icons-av_timer"></span>
              <span style="color: black;">Full-Time / Part-Time</span>
            </li>
          </ul>
        </a>
      </div>

      <div class="col-md-10 col-lg-6">
        <a class="block-vacancy" href="#">
          <h6 class="block-vacancy__title" style="color: #f5a63f;">Gain hands-on training with cutting-edge technology.</h6>
          <ul class="block-vacancy__meta">
            <li><span class="icon icon-primary material-icons-location_on"></span>
              <span style="color: black;">Port Harcourt</span>
            </li>
            <li><span class="icon icon-primary material-icons-av_timer"></span>
              <span style="color: black;">Full-Time / Part-Time</span>
            </li>
          </ul>
        </a>
      </div>

      <div class="col-md-10 col-lg-6">
        <a class="block-vacancy" href="#">
          <h6 class="block-vacancy__title" style="color: #f5a63f;">Learn from experts in oil & gas and ICT</h6>
          <ul class="block-vacancy__meta">
            <li><span class="icon icon-primary material-icons-location_on"></span>
              <span style="color: black;">Port Harcourt</span>
            </li>
            <li><span class="icon icon-primary material-icons-av_timer"></span>
              <span style="color: black;">Full-Time / Part-Time</span>
            </li>
          </ul>
        </a>
      </div>

      <div class="col-md-10 col-lg-6">
        <a class="block-vacancy" href="#">
          <h6 class="block-vacancy__title" style="color: #f5a63f;">Expand your network and career opportunities.</h6>
          <ul class="block-vacancy__meta">
            <li><span class="icon icon-primary material-icons-location_on"></span>
              <span style="color: black;">Port Harcourt</span>
            </li>
            <li><span class="icon icon-primary material-icons-av_timer"></span>
              <span style="color: black;">Full-Time / Part-Time</span>
            </li>
          </ul>
        </a>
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
