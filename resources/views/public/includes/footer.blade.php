<footer class="bgt-footer bgt-animate" data-bgt-animate>
  <div class="bgt-footer__main">
    <div class="container">
      <div class="bgt-footer__grid">

        {{-- Column 1: Company Overview --}}
        <div class="bgt-footer__column">
          <div class="bgt-footer__column-heading">About Us</div>
          <a class="bgt-footer__logo" href="{{ route('home') }}">
            <img src="{{ $company_links->logo ?? asset('images/logo/logo.png') }}" alt="B.G. Technical Limited" height="52"/>
          </a>
          <p class="bgt-footer__desc">{{ $company_links->company_name ?? 'B.G. Technical Limited' }} provides industry-leading oil & gas services with a commitment to quality and innovation.</p>

          <div class="bgt-footer__contact-heading">Contact</div>
          <div class="bgt-footer__detail">
            <i class="fa-regular fa-envelope"></i>
            <a href="mailto:{{ $company_links->email ?? '' }}">{{ $company_links->email ?? '' }}</a>
          </div>
          <div class="bgt-footer__detail">
            <i class="fa-solid fa-globe"></i>
            <a href="{{ $company_links->website_address ?? '#' }}" target="_blank" rel="noopener noreferrer">{{ $company_links->website_address ?? '' }}</a>
          </div>
        </div>

        {{-- Column 2: Head Office --}}
        <div class="bgt-footer__column">
          <div class="bgt-footer__column-heading">Head Office</div>
          @if(isset($company_locations) && $company_locations->count() > 0)
            @php $head = $company_locations->first(); @endphp
            @if(!empty($head->address))
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-location-dot"></i>
              <span>{{ $head->address }}</span>
            </div>
            @endif
            @if(!empty($head->phone))
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-phone"></i>
              <span>{{ $head->phone }}</span>
            </div>
            @endif
            @if(!empty($head->postal_code))
            <div class="bgt-footer__detail">
              <i class="fa-regular fa-map"></i>
              <span>{{ $head->postal_code }}</span>
            </div>
            @endif
          @else
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-location-dot"></i>
              <span>{{ $company_links->address_line_1 ?? '' }}, {{ $company_links->city ?? '' }}, {{ $company_links->state ?? '' }}, {{ $company_links->country ?? '' }}</span>
            </div>
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-phone"></i>
              <span>{{ $company_links->phone_number ?? '' }}, +234-803-316-7435, +234-803-548-0020, +234-807-701-7671, +234-903-900-0029, +234-803-548-0017, +234-916-998-9698, +234-806-250-2275, +234-707-701-7672</span>
            </div>
            <div class="bgt-footer__detail">
              <i class="fa-regular fa-map"></i>
              <span>{{ $company_links->postal_code ?? '' }}</span>
            </div>
          @endif
        </div>

        {{-- Column 3: International Offices --}}
        <div class="bgt-footer__column">
          <div class="bgt-footer__column-heading">International Offices</div>

          <div class="bgt-footer__office-group">
            <span class="bgt-footer__office-name">USA Office</span>
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-location-dot"></i>
              <span>12808 West Airport Blvd Suite 250, Sugar Land, TX 77478, USA.</span>
            </div>
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-phone"></i>
              <span>+1-281-240-1030</span>
            </div>
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-fax"></i>
              <span>+1-281-935-8849</span>
            </div>
          </div>

          <div class="bgt-footer__office-divider"></div>

          <div class="bgt-footer__office-group">
            <span class="bgt-footer__office-name">Lagos Office</span>
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-location-dot"></i>
              <span>1 Femi Sule Street, Dideolu Estate, Behind Ark Towers, Off Ligali Ayorinde, Victoria Island, Lagos.</span>
            </div>
            <div class="bgt-footer__detail">
              <i class="fa-solid fa-phone"></i>
              <span>+234-803-548-0012, +234-803-548-0025</span>
            </div>
          </div>
        </div>

        {{-- Column 4: Quick Links & Contact --}}
        <div class="bgt-footer__column">
          <div class="bgt-footer__column-heading">Quick Links</div>
          <ul class="bgt-footer__links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('company') }}">About Us</a></li>
            <li><a href="{{ route('blog') }}">Blog</a></li>
            <li><a href="{{ route('case-studies') }}">Case Studies</a></li>
            <li><a href="{{ route('career') }}">Careers</a></li>
            <li><a href="{{ route('testimonial') }}">Testimonials</a></li>
            <li><a href="{{ route('contact_us') }}">Contact</a></li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <hr class="bgt-footer__divider">

  <div class="bgt-footer__bottom">
    <div class="container">
      <div class="bgt-footer__bottom-inner">
        <p class="bgt-footer__copyright">Copyright &copy; {{ date('Y') }} <a href="{{ $company_links->website_address ?? '#' }}">B.G. TECHNICAL LIMITED</a>. All rights reserved.</p>
        <div class="bgt-footer__bottom-right">
          <div class="bgt-footer__social">
            @php
              $platforms = [
                'x-twitter' => $company_links->twitter ?? '#',
                'facebook-f' => $company_links->facebook ?? '#',
                'instagram' => $company_links->instagram ?? '#',
                'linkedin-in' => $company_links->linkedin ?? '#',
                'youtube' => $company_links->youtube ?? '#',
                'whatsapp' => $company_links->whatsapp ?? '#',
              ];
            @endphp
            @foreach($platforms as $icon => $url)
              @if($url && $url !== '#')
              <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $icon }}">
                <i class="fa-brands fa-{{ $icon }}"></i>
              </a>
              @endif
            @endforeach
          </div>
          <p class="bgt-footer__credit">Powered By <a href="{{ $company_links->website_address ?? '#' }}">B.G. TECHNICAL LIMITED</a></p>
        </div>
      </div>
    </div>
  </div>
</footer>
