@extends('public.layouts.base')
@section('title', 'Coming Soon')

@section('navbar')
@endsection

@section('footer')
@endsection

@section('content')

<section class="bgt-coming-soon bgt-animate" data-bgt-animate>
  <div class="bgt-coming-soon__accent"></div>
  <div class="bgt-coming-soon__accent"></div>

  <div class="container">
    <div class="bgt-coming-soon__panel">

      <div class="countdown" data-countdown="data-countdown" id="bgt-countdown">
        <div class="bgt-coming-soon__countdown" id="bgt-countdown-cards">
          <div class="bgt-coming-soon__countdown-card">
            <div class="bgt-coming-soon__countdown-number" data-counter-days="">00</div>
            <div class="bgt-coming-soon__countdown-label">Days</div>
          </div>
          <div class="bgt-coming-soon__countdown-card">
            <div class="bgt-coming-soon__countdown-number" data-counter-hours="">00</div>
            <div class="bgt-coming-soon__countdown-label">Hours</div>
          </div>
          <div class="bgt-coming-soon__countdown-card">
            <div class="bgt-coming-soon__countdown-number" data-counter-minutes="">00</div>
            <div class="bgt-coming-soon__countdown-label">Minutes</div>
          </div>
          <div class="bgt-coming-soon__countdown-card">
            <div class="bgt-coming-soon__countdown-number" data-counter-seconds="">00</div>
            <div class="bgt-coming-soon__countdown-label">Seconds</div>
          </div>
        </div>
        <div class="bgt-coming-soon__expired" id="bgt-countdown-expired" style="display: none;">
          <div class="bgt-coming-soon__expired-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </div>
          <h4 class="bgt-coming-soon__expired-title">We're now live!</h4>
          <p class="bgt-coming-soon__expired-text">Visit our website to explore our services.</p>
        </div>
      </div>

      <div class="bgt-coming-soon__divider"></div>

      <h3 class="bgt-coming-soon__title">We're getting ready to <span>launch in</span></h3>

      <p class="bgt-coming-soon__text">Our website is under construction, we are working very hard to give you the best experience on our new web site.</p>

      <form class="bgt-coming-soon__form rd-mailform" data-form-output="form-output-global" data-form-type="subscribe" method="post" action="#">
        <div class="form-wrap">
          <input class="form-input" id="subscribe-form-email" type="email" name="email" data-constraints="@@Email @@Required" placeholder="E-mail">
          <label class="form-label" for="subscribe-form-email">E-mail</label>
        </div>
        <button class="button-primary" type="submit">Subscribe</button>
      </form>

    </div>
  </div>
</section>

<script>
(function() {
  var LAUNCH_DATE = '2026-09-30';
  var countdownEl = document.getElementById('bgt-countdown');
  var cardsEl = document.getElementById('bgt-countdown-cards');
  var expiredEl = document.getElementById('bgt-countdown-expired');
  if (!countdownEl || !cardsEl || !expiredEl) return;

  countdownEl.setAttribute('data-to', LAUNCH_DATE);
  var target = new Date(LAUNCH_DATE);

  function checkExpiry() {
    if (Date.now() >= target.getTime()) {
      cardsEl.style.display = 'none';
      expiredEl.style.display = 'block';
      return true;
    }
    return false;
  }

  if (checkExpiry()) return;

  setInterval(checkExpiry, 1000);
})();
</script>

@endsection
