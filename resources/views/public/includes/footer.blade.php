<footer class="section footer-modern parallax-container bg-gray-dark" data-parallax-img="{{ asset('images/footer/third.jpg') }}">
  <div class="parallax-content">
    <div class="footer-modern__inner">
    <div class="container">
      <div class="row justify-content-sm-center row-90">
      <div class="col-sm-10 col-md-6 col-lg-4">
        <article class="box-decorated">
        <h3 class="box-decorated__title feet">Head Office</h3>
        <dl class="list-terms-inline">
          <dt style="font-weight: bolder;">Address </dt>
          <dd>{{ $company_links->address_line_1 ?? '' }}, {{ $company_links->city ?? '' }}, {{ $company_links->state ?? '' }}, {{ $company_links->country ?? '' }}</dd>
        </dl>
        <dl class="list-terms-inline">
          <dt style="font-weight: bolder;">Phone </dt>
          <dd>{{ $company_links->phone_number ?? '' }}, +234-803-316-7435,
            +234-803-548-0020, +234-807-701-7671, +234-903-900-0029,
            +234-803-548-0017, +234-916-998-9698, +234-806-250-2275,
            +234-707-701-7672.
          </dd>
        </dl>
        <dl class="list-terms-inline">
          <dt style="font-weight: bolder;">Postal Code </dt>
          <dd>{{ $company_links->postal_code ?? '' }}</dd>
        </dl>
        </article>
      </div>

      <div class="col-sm-10 col-md-6 col-lg-4">
        <article class="box-decorated">
          <h3 class="box-decorated__title feet">USA Office</h3>
          <dl class="list-terms-inline">
            <dt style="font-weight: bolder;">Address </dt>
            <dd>12808 West Airport Blvd Suite 250, Sugar Land, TX 77478, USA.</dd>
          </dl>
          <dl class="list-terms-inline">
            <dt style="font-weight: bolder;">Phone </dt>
            <dd>+1-281-240-1030 </dd>
          </dl>
          <dl class="list-terms-inline">
            <dt style="font-weight: bolder;">Fax </dt>
            <dd>+1-281-935-8849</dd>
          </dl>
        </article>
      </div>

      <div class="col-sm-10 col-md-6 col-lg-4">
        <article class="box-decorated">
        <h3 class="box-decorated__title feet">Lagos Office</h3>
        <dl class="list-terms-inline">
          <dt style="font-weight: bolder;">Address </dt>
          <dd>1 Femi Sule Street, Dideolu Estate, Behind Ark Towers, Off Ligali Ayorinde, Victoria Island, Lagos.</dd>
        </dl>
        <dl class="list-terms-inline">
          <dt style="font-weight: bolder;">Phone </dt>
          <dd>+234-803-548-0012, +234-803-548-0025. </dd>
        </dl>
        </article>
      </div>

      <div class="col-sm-10 col-md-6 col-lg-4">
        <a class="brand" href="{{ route('home') }}">
          <div class="brand__name">
            <img src="{{ $company_links->logo ?? asset('images/logo-123x47.png') }}" alt="BGT Logo" width="350" height="100"/>
          </div>
        </a>
        <p class="text-small text-white">{{ $company_links->company_name ?? 'B.G. Technical Limited' }}
          provides industry-leading oil & gas services with a commitment to quality and innovation.
        </p>
      </div>

      <div class="col-sm-10 col-md-6 col-lg-4">
        <article class="box-decorated">
        <h3 class="box-decorated__title feet">Send a Message</h3>
        <dl class="list-terms-inline">
          <dt style="font-weight: bolder;">Sales department</dt>
          <dd><a href="mailto:{{ $company_links->email ?? '' }}">{{ $company_links->email ?? '' }} </a></dd>
        </dl>
        <dl class="list-terms-inline">
          <dt style="font-weight: bolder;">Website</dt>
          <dd>
            <a href="{{ $company_links->website_address ?? '#' }}" target="_blank" rel="noopener noreferrer">
              {{ $company_links->website_address ?? '' }}
            </a>
          </dd>
        </dl>
        </article>
      </div>

      <div class="col-sm-10 col-md-6 col-lg-4">
        <article class="box-decorated">
        <h3 class="feet">Useful Links</h3>
        <ul class="list-nav" style="font-size: 1.2rem">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('blog') }}">Blog</a>
        </li>
        <li><a href="{{ route('career') }}">Careers</a></li>
        <li><a href="{{ route('company') }}">About us</a>
        </li>
        <li><a href="{{ route('contact_us') }}">Contact Us</a>
        </li>
        <li><a href="{{ route('testimonial') }}">Testimonials</a>
        </li>
        </ul>
      </article>
      </div>

      </div>
    </div>
    <div class="divider"></div>
    <div class="container text-center">
      <div class="row row-20">
        <div class="col-md-8 text-md-start">
          <p class="rights text-center"><span>Copyright © 2025 Powered By
            <a href="{{ $company_links->website_address ?? '#' }}" style="color: #ffffff; font-weight: bold;">
              B.G. TECHNICAL LIMITED
              </a>
              | All rights reserved.
            </p>
        </div>
        <div class="col-md-4 text-md-center">
          <div class="custom-social-container">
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
        </div>
      </div>
    </div>
    </div>
  </div>
  </footer>
