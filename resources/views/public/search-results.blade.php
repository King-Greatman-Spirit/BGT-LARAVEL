<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  <head>
    <title>Search results</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Roboto+Mono:300,400,500,700">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  </head>
  <body>
    <div class="preloader loaded" id="page-loader">
      <div class="page-loader-logo">
        <div class="brand">
          <div class="brand__name"><img src="{{ asset('images/logo-123x47.png') }}" alt="" width="123" height="47"/>
          </div>
        </div>
      </div>
      <div class="page-loader-body">
        <div id="loadingProgressG">
          <div class="loadingProgressG" id="loadingProgressG_1"></div>
        </div>
      </div>
    </div>
    <div class="page">
      <header class="page-header section">
        <div class="rd-navbar-wrap">
          <nav class="rd-navbar" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-xl-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static" data-sm-device-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-device-layout="rd-navbar-static" data-xl-device-layout="rd-navbar-static" data-xxl-device-layout="rd-navbar-static" data-lg-stick-up-offset="138px" data-xl-stick-up-offset="138px" data-xxl-stick-up-offset="138px" data-md-stick-up="true" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
            <div class="rd-navbar-aside-outer">
              <div class="rd-navbar-aside">
                <div class="rd-navbar-panel">
                  <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                  <div class="rd-navbar-brand"><a class="brand" href="{{ route('home') }}">
                      <div class="brand__name"><img src="{{ asset('images/logo-123x47.png') }}" alt="" width="123" height="47"/>
                      </div></a></div>
                </div>
                <div class="rd-navbar-content-outer">
                  <div class="rd-navbar-content__toggle rd-navbar-static--hidden" data-rd-navbar-toggle=".rd-navbar-content"><span></span></div>
                  <div class="rd-navbar-content">
                    <ul class="rd-navbar-items-list"> 
                      <li>
                        <div class="unit unit-spacing-sm flex-row align-items-center">
                          <div class="unit-left"><span class="icon icon-md icon-primary fl-bigmug-line-trophy55"></span></div>
                          <div class="unit-body">
                            <p>Number #1 <br> Supplier in Europe </p>
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="unit unit-spacing-sm flex-row align-items-center">
                          <div class="unit-left"><span class="icon icon-md icon-primary fl-bigmug-line-circular220"></span></div>
                          <div class="unit-body">
                            <p>Certified <br> ISO 9001:2008</p>
                          </div>
                        </div>
                      </li>
                    </ul>
                    <div class="rd-navbar-content__item"><a class="button button-xs button-lighter" href="{{ route('contact_us') }}">Get a quote</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="rd-navbar-main-outer">
              <div class="rd-navbar-main">
                <div class="rd-navbar-nav-wrap">
                  <div class="rd-navbar-search rd-navbar-search-toggled">
                    <button class="rd-navbar-search-toggle" data-rd-navbar-toggle=".rd-navbar-search"></button>
                    <form class="rd-search" action="{{ route('search-results') }}" data-search-live="rd-search-results-live" method="GET">
                      <div class="form-wrap">
                        <input class="form-input" id="rd-navbar-search-form-input" type="text" name="s" autocomplete="off">
                        <label class="form-label" for="rd-navbar-search-form-input">Search...</label>
                      </div>
                      <button class="rd-navbar-search-submit" type="submit"></button>
                      <div class="rd-search-results-live" id="rd-search-results-live"></div>
                    </form>
                  </div>
                  <ul class="rd-navbar-nav">
                    <li class="rd-nav-item"><a class="rd-nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="{{ route('company') }}">About Us</a>
                      <ul class="rd-menu rd-navbar-dropdown">
                        <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="#">Top management</a>
                        </li>
                        <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('testimonial') }}">Testimonials</a>
                        </li>
                      </ul>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="#">Production</a>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="#">Products</a>
                      <ul class="rd-menu rd-navbar-dropdown">
                        <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="#">Single product</a>
                        </li>
                      </ul>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="{{ route('blog') }}">News</a>
                      <ul class="rd-menu rd-navbar-dropdown">
                        <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="#">Single post</a>
                        </li>
                      </ul>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="{{ route('contact_us') }}">Contacts</a>
                    </li>
                    <li class="rd-nav-item active"><a class="rd-nav-link" href="#">Pages</a>
                      <ul class="rd-menu rd-navbar-megamenu">
                        <li class="rd-megamenu-item">
                          <h6 class="rd-megamenu-title"><a href="#">Pages 1</a></h6>
                          <ul class="rd-megamenu-list">
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="#">Careers</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="#">Top management</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="#">Invest</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="{{ route('testimonial') }}">Testimonials</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="{{ route('blog') }}">News</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="#">Single post</a></li>
                          </ul>
                        </li>
                        <li class="rd-megamenu-item">
                          <h6 class="rd-megamenu-title"><a href="#">Pages 2</a></h6>
                          <ul class="rd-megamenu-list">
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="{{ route('404-page') }}">404 page</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="{{ route('coming-soon') }}">Coming soon</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="#">Maintenance</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="#">Sitemap</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="{{ route('search-results') }}">Search results</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="{{ route('privacy_policy') }}">Privacy policy</a></li>
                          </ul>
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
      <section class="breadcrumbs-custom bg-image" style="background-image: url({{ asset('images/bg-image-5.jpg') }});">
        <div class="container">
          <h2 class="breadcrumbs-custom__title">Search results</h2>
          <ul class="breadcrumbs-custom__path">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="#">Pages</a></li>
            <li class="active">Search results</li>
          </ul>
        </div>
      </section>

      <section class="section section-lg bg-default">
        <div class="container">
          <form class="rd-search rd-search_md rd-search_classic" action="{{ route('search-results') }}" method="GET">
            <div class="form-wrap">
              <input class="form-input" id="search-results-search" type="text" name="s" autocomplete="off">
              <label class="form-label" for="search-results-search">Search...</label>
            </div>
            <button class="rd-search-submit" type="submit"></button>
          </form>
          <div class="rd-search-results"></div>
        </div>
      </section>

      <footer class="section footer-modern parallax-container bg-gray-3 parallax-container" data-parallax-img="{{ asset('images/bg-image-3.jpg') }}">
        <div class="parallax-content">
          <div class="footer-modern__inner">
            <div class="container">
              <div class="row justify-content-sm-center row-90">
                <div class="col-sm-10 col-md-6 col-lg-4">
                  <article class="box-decorated">
                    <h4 class="box-decorated__title">Call Us Now</h4>
                    <dl class="list-terms-inline">
                      <dt>Phone #1</dt>
                      <dd><a href="callto:#">+1 (409) 987–5874  </a></dd>
                    </dl>
                    <dl class="list-terms-inline">
                      <dt>Phone #2</dt>
                      <dd><a href="callto:#">+1 (409) 123–3434</a></dd>
                    </dl>
                  </article>
                </div>
                <div class="col-sm-10 col-md-6 col-lg-4">
                  <article class="box-decorated">
                    <h4 class="box-decorated__title">Send a Message</h4>
                    <dl class="list-terms-inline">
                      <dt>Sales department</dt>
                      <dd><a href="mailto:#">info@demolink.org </a></dd>
                    </dl>
                    <dl class="list-terms-inline">
                      <dt>Support</dt>
                      <dd><a href="mailto:#">infosupport@demolink.org</a></dd>
                    </dl>
                  </article>
                </div>
                <div class="col-sm-10 col-md-6 col-lg-4">
                  <article class="box-decorated">
                    <h4 class="box-decorated__title">Main Office</h4>
                    <p>6036 Richmond hwy., Alexandria, VA, 2230</p>
                    <ul class="list-inline-0">
                      <li>
                        <dl class="list-terms-inline">
                          <dt>Weekdays</dt>
                          <dd>8:00–20:00</dd>
                        </dl>
                      </li>
                      <li>
                        <dl class="list-terms-inline"> 
                          <dt>Weekends</dt>
                          <dd>Closed</dd>
                        </dl>
                      </li>
                    </ul>
                  </article>
                </div>
                <div class="col-sm-10 col-md-6 col-lg-4"><a class="brand" href="{{ route('home') }}">
                    <div class="brand__name"><img src="{{ asset('images/logo-inverse-123x47.png') }}" alt="" width="123" height="47"/>
                    </div></a>
                  <p class="text-small">Alfa Industries is a diversified global manufacturing company that brings technology and engineering together.</p>
                </div>
                <div class="col-sm-10 col-md-6 col-lg-4">
                  <h4 class="heading-decorated">Useful Links</h4>
                  <ul class="list-nav">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('company') }}">About us</a>
                    </li>
                    <li><a href="#">Invest</a>
                    </li>
                    <li><a href="#">Products</a>
                    </li>
                    <li><a href="#">Media</a></li>
                    <li><a href="#">Careers</a>
                    </li>
                  </ul>
                </div>
                <div class="col-sm-10 col-md-6 col-lg-4">
                  <h4 class="heading-decorated">Subscribe Now</h4>
                  <form class="rd-mailform rd-mailform_sm rd-mailform_inline" data-form-output="form-output-global" data-form-type="subscribe" method="post" action="#">
                    <div class="form-wrap">
                      <input class="form-input" id="footer-form-subscribe-email" type="email" name="email" data-constraints="@@Email @@Required">
                      <label class="form-label" for="footer-form-subscribe-email">Enter Your E-mail</label>
                    </div>
                    <button class="button button-secondary" type="submit">Send</button>
                  </form>
                </div>
              </div>
            </div>
            <div class="divider"></div>
            <div class="container text-center">
              <div class="row row-20">
                <div class="col-md-6 text-md-start">
                  <p class="rights"><span>Alfa Industries</span><span>&nbsp;&copy;&nbsp;</span><span class="copyright-year"></span>.&nbsp;<br class="d-sm-none"><a class="link-underline" href="{{ route('privacy_policy') }}">Privacy Policy</a></p>
                </div>
                <div class="col-md-6 text-md-end">
                  <ul class="list-inline-xxs">
                    <li>
                      <p>Follow Us</p>
                    </li>
                    <li><a class="icon icon-xs icon-style-modern fa fa-twitter" href="#"></a></li>
                    <li><a class="icon icon-xs icon-style-modern fa fa-facebook" href="#"></a></li>
                    <li><a class="icon icon-xs icon-style-modern fa fa-instagram" href="#"></a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </footer>
    </div>
    <div class="snackbars" id="form-output-global"></div>
    <script src="{{ asset('js/core.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
  </body>
</html>
