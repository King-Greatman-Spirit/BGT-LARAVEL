

<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  <head>
    <title>Coming soon</title>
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
      <div class="section section-single bg-gray-dark bg-image" style="background-image: url({{ asset('images/bg-image-11.jpg') }});">
        <div class="section-single__inner">
          <div class="section-single__header">
            <div class="container">
              <a class="brand" href="{{ route('home') }}">
                <div class="brand__name"> <img src="{{ asset('images/logo-inverse-123x47.png') }}" alt="" width="123" height="47"/>
                </div></a>
            </div>
          </div>
          <div class="section-single__main">
            <div class="container">
              <h3>We're getting ready to launch in</h3>
              <div class="divider-small"></div>
              <div class="countdown-container">
                <div class="countdown" data-countdown="data-countdown" data-to="2022-12-31">
                  <div class="countdown-block countdown-block-days">
                    <div class="countdown-block-inner">
                      <svg class="countdown-circle" x="0" y="0" width="170" height="170" viewbox="0 0 170 170" data-progress-days="">
                        <circle class="countdown-circle-bg" cx="85" cy="85" r="82"></circle>
                        <circle class="countdown-circle-fg clipped" cx="85" cy="85" r="82"></circle>
                      </svg>
                      <div class="countdown-wrap">
                        <div class="countdown-counter h2" data-counter-days="">00</div>
                      </div>
                    </div>
                    <div class="countdown-title">days</div>
                  </div>
                  <div class="countdown-block countdown-block-hours">
                    <div class="countdown-block-inner">
                      <svg class="countdown-circle" x="0" y="0" width="170" height="170" viewbox="0 0 170 170" data-progress-hours="">
                        <circle class="countdown-circle-bg" cx="85" cy="85" r="82"></circle>
                        <circle class="countdown-circle-fg clipped" cx="85" cy="85" r="82"></circle>
                      </svg>
                      <div class="countdown-wrap">
                        <div class="countdown-counter h2" data-counter-hours="">00</div>
                      </div>
                    </div>
                    <div class="countdown-title">hours</div>
                  </div>
                  <div class="countdown-block countdown-block-minutes">
                    <div class="countdown-block-inner">
                      <svg class="countdown-circle" x="0" y="0" width="170" height="170" viewbox="0 0 170 170" data-progress-minutes="">
                        <circle class="countdown-circle-bg" cx="85" cy="85" r="82"></circle>
                        <circle class="countdown-circle-fg clipped" cx="85" cy="85" r="82"></circle>
                      </svg>
                      <div class="countdown-wrap">
                        <div class="countdown-counter h2" data-counter-minutes="">00</div>
                      </div>
                    </div>
                    <div class="countdown-title">minutes</div>
                  </div>
                  <div class="countdown-block countdown-block-seconds">
                    <div class="countdown-block-inner">
                      <svg class="countdown-circle" x="0" y="0" width="170" height="170" viewbox="0 0 170 170" data-progress-seconds="">
                        <circle class="countdown-circle-bg" cx="85" cy="85" r="82"></circle>
                        <circle class="countdown-circle-fg clipped" cx="85" cy="85" r="82"></circle>
                      </svg>
                      <div class="countdown-wrap">
                        <div class="countdown-counter h2" data-counter-seconds="">00</div>
                      </div>
                    </div>
                    <div class="countdown-title">seconds</div>
                  </div>
                </div>
              </div>
              <p style="max-width: 450px;">Our website is under construction, we are working very hard to give you the best experience on our new web site.</p>
              <div class="rd-mailform-wrap">
                <form class="rd-mailform rd-mailform_inline rd-mailform_inline-centered" data-form-output="form-output-global" data-form-type="subscribe" method="post" action="#">
                  <div class="form-wrap">
                    <input class="form-input" id="subscribe-form-email" type="email" name="email" data-constraints="@@Email @@Required">
                    <label class="form-label" for="subscribe-form-email">E-mail</label>
                  </div>
                  <button class="button button-primary" type="submit">subscribe</button>
                </form>
              </div>
            </div>
          </div>
          <div class="section-single__footer">
            <div class="container">
              <p class="rights"><span>Alfa Industries</span> <span>&copy;</span> <span class="copyright-year"></span>.&nbsp;<br class="d-sm-none"><a class="link-underline" href="{{ route('privacy_policy') }}">Privacy Policy</a>
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
    <div class="snackbars" id="form-output-global"></div>
    <script src="{{ asset('js/core.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
  </body>
</html>
