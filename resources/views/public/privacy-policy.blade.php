<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  <head>
    <title>Privacy policy</title>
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
    <div class="preloader" id="page-loader">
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
                    <form class="rd-search" action="{{ route('search') }}" data-search-live="rd-search-results-live" method="GET">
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
          <h2 class="breadcrumbs-custom__title">Privacy policy</h2>
          <ul class="breadcrumbs-custom__path">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="#">Pages</a></li>
            <li class="active">Privacy policy</li>
          </ul>
        </div>
      </section>

      <section class="section section-xl bg-gray-1">
        <div class="container">
          <div class="row justify-content-lg-center">
            <div class="col-lg-10 col-xl-7">
              <div class="card-group-custom card-group-corporate" id="accordionOne" role="tablist" aria-multiselectable="false">
                <div class="card card-custom card-corporate">
                  <div class="card-header" id="accordionOneHeading1" role="tab">
                    <div class="card-title"><a data-bs-toggle="collapse" data-bs-parent="#accordionOne" href="#accordionOneCollapse1" aria-controls="accordionOneCollapse1" aria-expanded="true" role="button">General information
                        <div class="card-arrow"></div></a></div>
                  </div>
                  <div class="card-collapse collapse show" id="accordionOneCollapse1" data-bs-parent="#accordionOne" role="tabpanel" aria-labelledby="accordionOneHeading1">
                    <div class="card-body">
                      <p>Welcome to our Privacy Policy page! When you use our web site services, you trust us with your information.This Privacy Policy is meant to help you understand what data we collect, why we it, and what we do with it. When you share information with us, we can make our services even better for you. For instance, we can show you more relevant search results and ads, help you connect with people or to make sharing with others quicker and easier. As you use our services, we want you to be clear how we're using information and the ways in which you can  your privacy. This is important; we hope you will take time to read it carefully. Remember, you can find controls to manage your information and protect your privacy and security. We've tried to keep it as simple as possible.</p>
                    </div>
                  </div>
                </div>
                <div class="card card-custom card-corporate">
                  <div class="card-header" id="accordionOneHeading2" role="tab">
                    <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordionOne" href="#accordionOneCollapse2" aria-controls="accordionOneCollapse2" aria-expanded="false" role="button">Right to access, correct and delete data and to object to data processing
                        <div class="card-arrow"></div></a></div>
                  </div>
                  <div class="card-collapse collapse" id="accordionOneCollapse2" data-bs-parent="#accordionOne" role="tabpanel" aria-labelledby="accordionOneHeading2">
                    <div class="card-body">
                      <p>Our customers have the right to access, correct and delete personal data relating to them, and to object to the processing of such data, by addressing a written request, at any time. The Company makes every effort to put in place suitable precautions to safeguard the security and privacy of personal data, and to prevent it from being altered, corrupted, destroyed or accessed by unauthorized third parties. However, the Company does not control each and every risk related to the use of the Internet, and therefore warns the Site users of the potential risks involved in the functioning and use of the Internet. The Site may include links to other web sites or other internet sources. As the Company cannot control these web sites and external sources, the Company cannot be held responsible for the provision or display of these web sites and external sources, and may not be held liable for the content, advertising, products, services or any other material available on or from these web sites or external sources.</p>
                    </div>
                  </div>
                </div>
                <div class="card card-custom card-corporate">
                  <div class="card-header" id="accordionOneHeading3" role="tab">
                    <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordionOne" href="#accordionOneCollapse3" aria-controls="accordionOneCollapse3" aria-expanded="false" role="button">Management of personal data
                        <div class="card-arrow"></div></a></div>
                  </div>
                  <div class="card-collapse collapse" id="accordionOneCollapse3" data-bs-parent="#accordionOne" role="tabpanel" aria-labelledby="accordionOneHeading3">
                    <div class="card-body">
                      <p>You can view or edit your personal data online for many of our services. You can also make choices about our collection and use of your data. How you can access or control your personal data will depend on which services you use. You can choose whether you wish to receive promotional communications from our web site by email, SMS, physical mail, and telephone. If you receive promotional email or SMS messages from us and would like to opt out, you can do so by following the directions in that message. You can also make choices about the receipt of promotional email, telephone calls, and postal mail by visiting and signing into Company Promotional Communications Manager, which allows you to update contact information, manage contact preferences, opt out of email subscriptions, and choose whether to share your contact information with our partners. These choices do not apply to mandatory service communications that are part of certain web site services.</p>
                    </div>
                  </div>
                </div>
                <div class="card card-custom card-corporate">
                  <div class="card-header" id="accordionOneHeading4" role="tab">
                    <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordionOne" href="#accordionOneCollapse4" aria-controls="accordionOneCollapse4" aria-expanded="false" role="button">Information We Collect
                        <div class="card-arrow"></div></a></div>
                  </div>
                  <div class="card-collapse collapse" id="accordionOneCollapse4" data-bs-parent="#accordionOne" role="tabpanel" aria-labelledby="accordionOneHeading4">
                    <div class="card-body">
                      <p>Our store collects data to operate effectively and provide you the best experiences with our services. You provide some of this data directly, such as when you create a personal account. We get some of it by recording how you interact with our services by, for example, using technologies like cookies, and receiving error reports or usage data from software running on your device. We also obtain data from third parties (including other companies). For example, we supplement the data we collect by purchasing demographic data from other companies. We also use services from other companies to help us determine a location based on your IP address in order to customize certain services to your location. The data we collect depends on the services and features you use.</p>
                    </div>
                  </div>
                </div>
                <div class="card card-custom card-corporate">
                  <div class="card-header" id="accordionOneHeading5" role="tab">
                    <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordionOne" href="#accordionOneCollapse5" aria-controls="accordionOneCollapse5" aria-expanded="false" role="button">How We Use Your Information
                        <div class="card-arrow"></div></a></div>
                  </div>
                  <div class="card-collapse collapse" id="accordionOneCollapse5" data-bs-parent="#accordionOne" role="tabpanel" aria-labelledby="accordionOneHeading5">
                    <div class="card-body">
                      <p>Our web site uses the data we collect for three basic purposes: to operate our business and provide (including improving and personalizing) the services we offer, to send communications, including promotional communications, and to display advertising. In carrying out these purposes, we combine data we collect through the various web site services you use to give you a more seamless, consistent and personalized experience. However, to enhance privacy, we have built in technological and procedural safeguards designed to prevent certain data combinations. For example, we store data we collect from you when you are unauthenticated (not signed in) separately from any account information that directly identifies you, such as your name, email address or phone number.</p>
                    </div>
                  </div>
                </div>
                <div class="card card-custom card-corporate">
                  <div class="card-header" id="accordionOneHeading6" role="tab">
                    <div class="card-title"><a class="collapsed" data-bs-toggle="collapse" data-bs-parent="#accordionOne" href="#accordionOneCollapse6" aria-controls="accordionOneCollapse6" aria-expanded="false" role="button">Sharing Your Information
                        <div class="card-arrow"></div></a></div>
                  </div>
                  <div class="card-collapse collapse" id="accordionOneCollapse6" data-bs-parent="#accordionOne" role="tabpanel" aria-labelledby="accordionOneHeading6">
                    <div class="card-body">
                      <p>We share your personal data with your consent or as necessary to complete any transaction or provide any service you have requested or authorized. For example, we share your content with third parties when you tell us to do so. When you provide payment data to make a purchase, we will share payment data with banks and other entities that process payment transactions or provide other financial services, and for fraud prevention and credit risk reduction. In addition, we share personal data among our controlled affiliates and subsidiaries. We also share personal data with vendors or agents working on our behalf for the purposes described in this statement. For example, companies we've hired to provide customer service support or assist in protecting and securing our systems and services may need access to personal data in order to provide those functions. In such cases, these companies must abide by our data privacy and security requirements and are not allowed to use personal data they receive from us for any other purpose. We may also disclose personal data as part of a corporate transaction such as a merger or sale of assets.</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="privacy-link"><a href="mailto:#">privacy@demolink.org</a></div>
            </div>
          </div>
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
