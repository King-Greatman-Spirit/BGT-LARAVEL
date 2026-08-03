<div class="bgt-top-bar" id="bgt-top-bar">
    <div class="bgt-container">
        <div class="bgt-top-bar__inner">
            <span class="bgt-top-bar__item">
                <i class="fas fa-trophy"></i> Leading Oil & Gas Solutions Provider
            </span>
            <span class="bgt-top-bar__item">
                <i class="fas fa-certificate"></i> ISO-Certified Unmatched Excellence
            </span>
        </div>
    </div>
</div>

<header class="bgt-header" id="bgt-header">
    <div class="bgt-header__main">
        <div class="bgt-container">
            <div class="bgt-header__inner">
                <div class="bgt-header__logo">
                    <a href="{{ route('home') }}">
                        <img src="{{ $company_links->logo ?? asset('images/logo/logo.png') }}" alt="BGT Logo" width="160" height="60"/>
                    </a>
                </div>
                <nav class="bgt-nav" id="bgt-nav">
                    <ul class="bgt-nav__list">
                        <li class="bgt-nav__item {{ request()->is('/') ? 'active' : '' }}">
                            <a class="bgt-nav__link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="bgt-nav__item bgt-nav__item--dropdown">
                            <button class="bgt-nav__link bgt-nav__link--btn" type="button">
                                About <i class="fas fa-chevron-down bgt-nav__arrow"></i>
                            </button>
                            <ul class="bgt-dropdown">
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link" href="{{ route('company') }}">About Us</a></li>
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link" href="{{ route('testimonial') }}">Clients Testimonials</a></li>
                            </ul>
                        </li>
                        <li class="bgt-nav__item bgt-nav__item--dropdown">
                            <a class="bgt-nav__link" href="{{ route('products') }}">Products & Services <i class="fas fa-chevron-down bgt-nav__arrow"></i></a>
                            <ul class="bgt-dropdown">
                                @if(isset($service_links))
                                    @foreach($service_links as $service)
                                        <li class="bgt-dropdown__item"><a class="bgt-dropdown__link" href="{{ route('service', $service->slug) }}">{{ $service->name ?? '' }}</a></li>
                                    @endforeach
                                @endif
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link" href="{{ route('products') }}">View All Products</a></li>
                            </ul>
                        </li>
                        <li class="bgt-nav__item bgt-nav__item--dropdown">
                            <button class="bgt-nav__link bgt-nav__link--btn" type="button">
                                News & Media <i class="fas fa-chevron-down bgt-nav__arrow"></i>
                            </button>
                            <ul class="bgt-dropdown">
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link" href="{{ route('blog') }}">News (Blogs)</a></li>
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link" href="{{ route('gallery') }}">Media (gallery)</a></li>
                            </ul>
                        </li>
                        <li class="bgt-nav__item bgt-nav__item--dropdown">
                            <button class="bgt-nav__link bgt-nav__link--btn" type="button">
                                Industry Experience <i class="fas fa-chevron-down bgt-nav__arrow"></i>
                            </button>
                            <ul class="bgt-dropdown">
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link" href="{{ route('case-studies') }}">Case Studies</a></li>
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link {{ request()->is('career') ? 'active' : '' }}" href="{{ route('career') }}">Careers</a></li>
                                <li class="bgt-dropdown__item"><a class="bgt-dropdown__link {{ request()->is('contact-us') ? 'active' : '' }}" href="{{ route('contact_us') }}">Contact Us</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
                <div class="bgt-header__cta">
                    <a class="bgt-btn bgt-btn--primary" href="{{ route('contact_us') }}">Request a Quote</a>
                </div>
                <button class="bgt-mobile-toggle" id="bgt-mobile-toggle" type="button" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
    <div class="bgt-mobile-menu" id="bgt-mobile-menu">
        <div class="bgt-mobile-menu__inner">
            <ul class="bgt-mobile-nav__list">
                <li class="bgt-mobile-nav__item {{ request()->is('/') ? 'active' : '' }}">
                    <a class="bgt-mobile-nav__link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="bgt-mobile-nav__item bgt-mobile-nav__item--dropdown">
                    <div class="bgt-mobile-nav__link-wrapper">
                        <button class="bgt-mobile-nav__link bgt-mobile-nav__link--btn" type="button">About</button>
                        <button class="bgt-mobile-nav__arrow-btn" type="button" aria-label="Toggle submenu">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <ul class="bgt-mobile-dropdown">
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link" href="{{ route('company') }}">About Us</a></li>
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link" href="{{ route('testimonial') }}">Clients Testimonials</a></li>
                    </ul>
                </li>
                <li class="bgt-mobile-nav__item bgt-mobile-nav__item--dropdown">
                    <div class="bgt-mobile-nav__link-wrapper">
                        <a class="bgt-mobile-nav__link" href="{{ route('products') }}">Products & Services</a>
                        <button class="bgt-mobile-nav__arrow-btn" type="button" aria-label="Toggle submenu">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <ul class="bgt-mobile-dropdown">
                        @if(isset($service_links))
                            @foreach($service_links as $service)
                                <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link" href="{{ route('service', $service->slug) }}">{{ $service->name ?? '' }}</a></li>
                            @endforeach
                        @endif
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link" href="{{ route('products') }}">View All Products</a></li>
                    </ul>
                </li>
                <li class="bgt-mobile-nav__item bgt-mobile-nav__item--dropdown">
                    <div class="bgt-mobile-nav__link-wrapper">
                        <button class="bgt-mobile-nav__link bgt-mobile-nav__link--btn" type="button">News & Media</button>
                        <button class="bgt-mobile-nav__arrow-btn" type="button" aria-label="Toggle submenu">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <ul class="bgt-mobile-dropdown">
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link" href="{{ route('blog') }}">News (Blogs)</a></li>
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link" href="{{ route('gallery') }}">Media (gallery)</a></li>
                    </ul>
                </li>
                <li class="bgt-mobile-nav__item bgt-mobile-nav__item--dropdown">
                    <div class="bgt-mobile-nav__link-wrapper">
                        <button class="bgt-mobile-nav__link bgt-mobile-nav__link--btn" type="button">Industry Experience</button>
                        <button class="bgt-mobile-nav__arrow-btn" type="button" aria-label="Toggle submenu">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <ul class="bgt-mobile-dropdown">
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link" href="{{ route('case-studies') }}">Case Studies</a></li>
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link {{ request()->is('career') ? 'active' : '' }}" href="{{ route('career') }}">Careers</a></li>
                        <li class="bgt-mobile-dropdown__item"><a class="bgt-mobile-dropdown__link {{ request()->is('contact-us') ? 'active' : '' }}" href="{{ route('contact_us') }}">Contact Us</a></li>
                    </ul>
                </li>
            </ul>
            <div class="bgt-mobile-menu__cta">
                <a class="bgt-btn bgt-btn--primary bgt-btn--block" href="{{ route('contact_us') }}">Request a Quote</a>
            </div>
        </div>
    </div>
    <div class="bgt-overlay" id="bgt-overlay"></div>
</header>
