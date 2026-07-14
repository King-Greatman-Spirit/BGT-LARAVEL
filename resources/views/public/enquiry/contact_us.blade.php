@extends('public.layouts.base')
@section('title', 'Contact Us')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/contact.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">Contacts</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">Contacts</li>
    </ul>
  </div>
</section>
<div class="clearfix"></div>

<section class="section section-xl bg-default">
<div class="container">
  <div class="layout-bordered">
    <div class="layout-bordered__main text-center">
      <div class="layout-bordered__main-inner">
        <h3 style="color: #f5a63f;">Get In Touch</h3>
        <p style="text-align: justify;">
          We value your inquiries and feedback! Please fill out the contact form below, and we will get back to you as soon as possible.
           We look forward to connecting with you!
        </p>
        @include('public.includes.alerts')
        <form action="{{ route('contact-us.store') }}" method="POST">
        @csrf
          <div class="row align-items-md-end row-20">

            <div class="col-md-12">
              <label for="full_name" class="field prepend-icon form-input">
                <input type="text" name="full_name" id="full_name" class="form-control" placeholder="Full Name" value="{{ old('full_name') }}">
              </label>
                @error('full_name')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
              <label for="email" class="field prepend-icon form-input">
                <input type="email" name="email" id="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}">
              </label>
                @error('email')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
              <label class="field prepend-icon form-input">
                <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="Phone Number" value="{{ old('phone_number') }}">
              </label>
            </div>

            <div class="col-md-12">
              <label class="field prepend-icon form-input">
                <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company Name" value="{{ old('company_name') }}">
              </label>
            </div>

            <div class="col-md-6">
              <label class="field prepend-icon form-input">
                <input type="text" name="job_title" id="job_title" class="form-control" placeholder="Job Title" value="{{ old('job_title') }}">
              </label>
            </div>

            <div class="col-md-6">
              <label class="field select form-input">
                <select name="service" id="service" class="form-control">
                  <option value="" disabled selected>Select Service</option>
                  @if(isset($services))
                    @foreach($services as $service)
                      <option value="{{ $service->name }}" {{ old('service') == $service->name ? 'selected' : '' }} class="">{{ $service->name }}</option>
                    @endforeach
                  @endif
                </select>
              </label>
            </div>

            <div class="col-md-6">
              <label class="field select form-input">
                <select name="channel" id="channel" class="form-control">
                  <option value="" disabled selected>Where did you hear about us?</option>
                  <option value="Google Search" {{ old('channel') == 'Google Search' ? 'selected' : '' }}>Google Search</option>
                  <option value="Social Media" {{ old('channel') == 'Social Media' ? 'selected' : '' }}>Social Media</option>
                  <option value="Referral" {{ old('channel') == 'Referral' ? 'selected' : '' }}>Referral</option>
                  <option value="Event/Conference" {{ old('channel') == 'Event/Conference' ? 'selected' : '' }}>Event/Conference</option>
                  <option value="Other" {{ old('channel') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
              </label>
            </div>

            <div class="col-md-6">
              <label class="field prepend-icon form-input">
                <input type="text" name="others" id="others" class="form-control" placeholder="Other Details" value="{{ old('others') }}">
              </label>
            </div>

            <div class="col-md-12">
              <label class="field prepend-icon form-input">
                <textarea name="message" id="message" class="form-control" placeholder="Your Message" rows="4">{{ old('message') }}</textarea>
                <span class="field-icon"><i style="color:#00005b;" class="fa fa-comments"></i></span> <span class="input-hint"> <strong>Hint:</strong> Please enter between 80 - 300 characters.</span> </label>
            </div>

            <div class="col-md-12">
              <button class="button button-block button-primary" type="submit">Send Message</button>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="layout-bordered__aside">
      <div class="layout-bordered__aside-item">
        <p class="heading-9" style="color: #f5a63f;">Connect With Us </p>
        <ul class="custom-social-list">
                <li>
                    <a class="custom-social-icon custom-social-x"
                       href="{{ $company_links->twitter ?? '#' }}"
                       title="Follow us on X"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                </li>
                <li>
                    <a class="custom-social-icon custom-social-facebook"
                       href="{{ $company_links->facebook ?? '#' }}"
                       title="Like us on Facebook"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </li>
                <li>
                    <a class="custom-social-icon custom-social-instagram"
                       href="{{ $company_links->instagram ?? '#' }}"
                       title="Follow us on Instagram"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </li>
                <li>
                    <a class="custom-social-icon custom-social-linkedin"
                       href="{{ $company_links->linkedin ?? '#' }}"
                       title="Connect on LinkedIn"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                </li>
                <li>
                    <a class="custom-social-icon custom-social-youtube"
                       href="{{ $company_links->youtube ?? '#' }}"
                       title="Subscribe on YouTube"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </li>
                <li>
                    <a class="custom-social-icon custom-social-whatsapp"
                       href="{{ $company_links->whatsapp ?? '#' }}"
                       title="Chat on WhatsApp"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </li>
              </ul>
      </div>
      <div class="layout-bordered__aside-item">
        <p class="heading-9" style="color: #f5a63f;">Reach Us: </p>
        <div class="unit flex-row unit-spacing-xxs">
          <div class="unit-left"></div>
          <div class="unit-body">
            <span class="icon icon-md icon-primary fa-solid fa-phone"></span>
            <a href="callto:{{ $company_links->phone_number ?? '' }}">{{ $company_links->phone_number ?? '' }}</a>
          </div>
        </div>
      </div>
      <div class="layout-bordered__aside-item">
        <p class="heading-9" style="color: #f5a63f;">Drop a Mail: </p>
        <div class="unit flex-row unit-spacing-xxs">
          <div class="unit-left"></div>
          <div class="unit-body">
            <span class="icon icon-md icon-primary fa-solid fa-envelope"></span>
            <a href="mailto:{{ $company_links->email ?? '' }}">{{ $company_links->email ?? '' }}</a>
          </div>
        </div>
      </div>
      <div class="layout-bordered__aside-item">
        <p class="heading-9" style="color: #f5a63f; margin-bottom: 15px;">Our Presence: </p>
        <div class="unit flex-row unit-spacing-xxs">
          @if(isset($company_locations) && $company_locations->count() > 0)
            @foreach($company_locations as $location)
              <div class="unit-body" style="color: black; margin-bottom: 10px;">
                <span class="icon icon-md icon-primary fa-solid fa-location-dot"></span>
                <strong>{{ $location->name }}:</strong> {{ $location->address }}
              </div>
            @endforeach
          @else
            <div class="unit-body" style="color: black; margin-bottom: 10px;">
              <span class="icon icon-md icon-primary fa-solid fa-location-dot"></span>
              {{ $company_links->address_line_1 ?? '' }}, {{ $company_links->city ?? '' }}, {{ $company_links->state ?? '' }},
              {{ $company_links->country ?? '' }}.
            </div>
            <div class="unit-body" style="color: black; margin-bottom: 10px;">
              <span class="icon icon-md icon-primary fa-solid fa-location-dot"></span>
              1 Femi Sule Street, Dideolu Estate, Behind Ark Towers, Off Ligali Ayorinde, Victoria Island, Lagos, Nigeria.
            </div>
            <div class="unit-body" style="color: black; margin-bottom: 10px;">
              <span class="icon icon-md icon-primary fa-solid fa-location-dot"></span>
              12808 West Airport Blvd Suite 250, Sugar Land, TX 77478, USA.
            </div>
          @endif
        </div>
      </div>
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
