@extends('public.layouts.base')
@section('title', 'Contact Us')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/contact.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Get In Touch</span>
    </div>
    <h2 class="breadcrumbs-custom__title">Contact Us</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">Contact Us</li>
    </ul>
  </div>
</section>

<section class="bgt-contact bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-contact__grid">

      <div class="bgt-contact__main">
        <div class="bgt-contact__card">
          <div class="bgt-contact__header">
            <h2 class="bgt-contact__title">Get In Touch</h2>
            <p class="bgt-contact__desc">We value your inquiries and feedback! Please fill out the form below, and we will get back to you as soon as possible. We look forward to connecting with you!</p>
          </div>

          @include('public.includes.alerts')

          <form class="bgt-contact__form" action="{{ route('contact-us.store') }}" method="POST">
          @csrf
            <div class="row">
              <div class="col-md-12 bgt-contact__form-group">
                <input type="text" name="full_name" id="full_name" class="bgt-contact__input" placeholder="Full Name" value="{{ old('full_name') }}">
                @error('full_name')<small class="text-danger">{{ $message }}</small>@enderror
              </div>

              <div class="col-md-6 bgt-contact__form-group">
                <input type="email" name="email" id="email" class="bgt-contact__input" placeholder="Email Address" value="{{ old('email') }}">
                @error('email')<small class="text-danger">{{ $message }}</small>@enderror
              </div>

              <div class="col-md-6 bgt-contact__form-group">
                <input type="text" name="phone_number" id="phone_number" class="bgt-contact__input" placeholder="Phone Number" value="{{ old('phone_number') }}">
              </div>

              <div class="col-md-12 bgt-contact__form-group">
                <input type="text" name="company_name" id="company_name" class="bgt-contact__input" placeholder="Company Name" value="{{ old('company_name') }}">
              </div>

              <div class="col-md-6 bgt-contact__form-group">
                <input type="text" name="job_title" id="job_title" class="bgt-contact__input" placeholder="Job Title" value="{{ old('job_title') }}">
              </div>

              <div class="col-md-6 bgt-contact__form-group">
                <select name="service" id="service" class="bgt-contact__select">
                  <option value="" disabled selected>Select Service</option>
                  @if(isset($services))
                    @foreach($services as $service)
                      <option value="{{ $service->name }}" {{ old('service') == $service->name ? 'selected' : '' }}>{{ $service->name }}</option>
                    @endforeach
                  @endif
                </select>
              </div>

              <div class="col-md-6 bgt-contact__form-group">
                <select name="channel" id="channel" class="bgt-contact__select">
                  <option value="" disabled selected>Where did you hear about us?</option>
                  <option value="Google Search" {{ old('channel') == 'Google Search' ? 'selected' : '' }}>Google Search</option>
                  <option value="Social Media" {{ old('channel') == 'Social Media' ? 'selected' : '' }}>Social Media</option>
                  <option value="Referral" {{ old('channel') == 'Referral' ? 'selected' : '' }}>Referral</option>
                  <option value="Event/Conference" {{ old('channel') == 'Event/Conference' ? 'selected' : '' }}>Event/Conference</option>
                  <option value="Other" {{ old('channel') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
              </div>

              <div class="col-md-6 bgt-contact__form-group">
                <input type="text" name="others" id="others" class="bgt-contact__input" placeholder="Other Details" value="{{ old('others') }}">
              </div>

              <div class="col-md-12 bgt-contact__form-group">
                <textarea name="message" id="message" class="bgt-contact__textarea" placeholder="Your Message" rows="4">{{ old('message') }}</textarea>
                <span class="bgt-contact__hint"><strong>Hint:</strong> Please enter between 80 - 300 characters.</span>
              </div>

              <div class="col-md-12 bgt-contact__form-group" style="margin-bottom: 0;">
                <button class="bgt-contact__submit" type="submit">Send Message <i class="fa-solid fa-paper-plane"></i></button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <aside class="bgt-contact__aside">
        <div class="bgt-contact__info-card">
          <h3 class="bgt-contact__info-title"><i class="fa-solid fa-share-nodes"></i> Connect With Us</h3>
          <div class="bgt-contact__social">
            @php
              $socialLinks = [
                'x-twitter' => $company_links->twitter ?? '#',
                'facebook-f' => $company_links->facebook ?? '#',
                'instagram' => $company_links->instagram ?? '#',
                'linkedin-in' => $company_links->linkedin ?? '#',
                'youtube' => $company_links->youtube ?? '#',
                'whatsapp' => $company_links->whatsapp ?? '#',
              ];
              $socialIconMap = [
                'x-twitter' => 'x', 'facebook-f' => 'facebook', 'instagram' => 'instagram',
                'linkedin-in' => 'linkedin', 'youtube' => 'youtube', 'whatsapp' => 'whatsapp',
              ];
            @endphp
            @foreach($socialLinks as $icon => $url)
              <a class="bgt-contact__social-link bgt-contact__social-link--{{ $socialIconMap[$icon] ?? $icon }}" href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $icon }}">
                <i class="fa-brands fa-{{ $icon }}"></i>
              </a>
            @endforeach
          </div>
        </div>

        <div class="bgt-contact__info-card">
          <h3 class="bgt-contact__info-title"><i class="fa-solid fa-phone"></i> Reach Us</h3>
          <div class="bgt-contact__detail">
            <div class="bgt-contact__detail-icon"><i class="fa-solid fa-phone"></i></div>
            <div class="bgt-contact__detail-text">
              <a href="tel:{{ $company_links->phone_number ?? '' }}">{{ $company_links->phone_number ?? '' }}</a>
            </div>
          </div>
          <div class="bgt-contact__detail">
            <div class="bgt-contact__detail-icon"><i class="fa-solid fa-envelope"></i></div>
            <div class="bgt-contact__detail-text">
              <a href="mailto:{{ $company_links->email ?? '' }}">{{ $company_links->email ?? '' }}</a>
            </div>
          </div>
        </div>

        <div class="bgt-contact__info-card">
          <h3 class="bgt-contact__info-title"><i class="fa-solid fa-location-dot"></i> Our Presence</h3>
          @if(isset($company_locations) && $company_locations->count() > 0)
            @foreach($company_locations as $location)
              <div class="bgt-contact__location">
                <div class="bgt-contact__location-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div>
                  <span class="bgt-contact__location-name">{{ $location->name }}</span>
                  <span class="bgt-contact__location-address">{{ $location->address }}</span>
                </div>
              </div>
            @endforeach
          @else
            <div class="bgt-contact__location">
              <div class="bgt-contact__location-icon"><i class="fa-solid fa-location-dot"></i></div>
              <div>
                <span class="bgt-contact__location-name">Head Office</span>
                <span class="bgt-contact__location-address">{{ $company_links->address_line_1 ?? '' }}, {{ $company_links->city ?? '' }}, {{ $company_links->state ?? '' }}, {{ $company_links->country ?? '' }}.</span>
              </div>
            </div>
            <div class="bgt-contact__location">
              <div class="bgt-contact__location-icon"><i class="fa-solid fa-location-dot"></i></div>
              <div>
                <span class="bgt-contact__location-name">Lagos Office</span>
                <span class="bgt-contact__location-address">1 Femi Sule Street, Dideolu Estate, Behind Ark Towers, Off Ligali Ayorinde, Victoria Island, Lagos, Nigeria.</span>
              </div>
            </div>
            <div class="bgt-contact__location">
              <div class="bgt-contact__location-icon"><i class="fa-solid fa-location-dot"></i></div>
              <div>
                <span class="bgt-contact__location-name">USA Office</span>
                <span class="bgt-contact__location-address">12808 West Airport Blvd Suite 250, Sugar Land, TX 77478, USA.</span>
              </div>
            </div>
          @endif
        </div>
      </aside>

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
        <div class="bgt-map__interactive bgt-map__interactive--passive" id="bgtContactMapInteractive">
          <div class="bgt-map__activate-hint"><i class="fa-solid fa-mouse-pointer"></i> Click to interact with map</div>
        </div>
      </div>

    </div>
  </div>
</section>

@include('public.includes.faq', ['faqCategories' => $faqCategories])

</div>

@endsection
