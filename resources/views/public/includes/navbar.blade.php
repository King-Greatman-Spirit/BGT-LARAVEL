

<header class="page-header section">
  <div class="rd-navbar-wrap">
    <nav class="rd-navbar" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-xl-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static" data-sm-device-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-device-layout="rd-navbar-static" data-xl-device-layout="rd-navbar-static" data-xxl-device-layout="rd-navbar-static" data-lg-stick-up-offset="138px" data-xl-stick-up-offset="138px" data-xxl-stick-up-offset="138px" data-md-stick-up="true" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
      <div class="rd-navbar-aside-outer">
        <div class="rd-navbar-aside">
          <div class="rd-navbar-panel">
            <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
            <div class="rd-navbar-brand"><a class="brand" href="{{ route('home') }}">
                <div class="brand__name"><img src="{{ $company_links->logo ?? asset('images/logo-123x47.png') }}" alt="BGT Logo" width="123" height="47"/>
                </div></a></div>
          </div>
          <div class="rd-navbar-content-outer">
            <div class="rd-navbar-content__toggle rd-navbar-static--hidden" data-rd-navbar-toggle=".rd-navbar-content"><span></span></div>
            <div class="rd-navbar-content">
              <ul class="rd-navbar-items-list">
                <li>
                  <div class="unit unit-spacing-sm align-items-center" style="display: flex;">
                    <div class="unit-left"><span class="icon my-ico icon-md icon-primary fa-solid fa-trophy"></span></div>
                    <div class="unit-body">
                      <p class="p-ico">Leading Oil & Gas  <br> Solutions Provider</p>
                    </div>
                  </div>
                </li>
                <li>
                  <div class="unit unit-spacing-sm align-items-center" style="display: flex;">
                    <div class="unit-left"><span class="icon my-ico icon-md icon-primary fa-solid fa-certificate"></span></div>
                    <div class="unit-body">
                      <p class="p-ico">ISO-Certified <br>Unmatched  Excellence</p>
                    </div>
                  </div>
                </li>
              </ul>
              <div class="rd-navbar-content__item"><a class="button button-xs buton" href="{{ route('contact_us') }}">Request a Quote</a></div>
            </div>
          </div>
        </div>
      </div>
      <div class="rd-navbar-main-outer">
        <div class="rd-navbar-main">
          <div class="rd-navbar-nav-wrap">
            <ul class="rd-navbar-nav">
              <li class="rd-nav-item active"><a class="rd-nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
              </li>

              <li class="rd-nav-item"><a class="rd-nav-link">About</a>
                <ul class="rd-menu rd-navbar-dropdown">
                  <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('company') }}">About Us</a>
                  </li>
                  <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('testimonial') }}">Clients Testimonials</a>
                  </li>
                </ul>
              </li>

              <li class="rd-nav-item">
                <a class="rd-nav-link" href="{{ route('products') }}">Products & Services</a>
                <ul class="rd-menu rd-navbar-dropdown">
                  @if(isset($service_links))
                    @foreach($service_links as $service)
                      <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('service', $service->slug) }}">{{ $service->name ?? '' }}</a>
                      </li>
                    @endforeach
                  @endif
                  <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('products') }}">View All Products</a></li>
                </ul>
              </li>

              <li class="rd-nav-item"><a class="rd-nav-link">News & Media</a>
                <ul class="rd-menu rd-navbar-dropdown">
                  <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('blog') }}">News (Blogs)</a>
                  </li>
                  <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('gallery') }}">Media (gallery)</a>
                  </li>
                </ul>
              </li>

              <li class="rd-nav-item"><a class="rd-nav-link">Industry Experience</a>
                <ul class="rd-menu rd-navbar-dropdown">
                  <li class="rd-nav-item"><a class="rd-nav-link {{ request()->is('career') ? 'active' : '' }}" href="{{ route('career') }}">Careers</a>
                  </li>
                  <li class="rd-nav-item"><a class="rd-nav-link {{ request()->is('contact-us') ? 'active' : '' }}" href="{{ route('contact_us') }}">Contact Us</a>
                  </li>
                </ul>
              </li>

            </ul>
          </div>
        </div>
      </div>
    </nav>
  </div>
</header>
