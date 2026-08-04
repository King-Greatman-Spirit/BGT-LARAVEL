<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
<head>
<title>BGT | @yield('title', 'Energy Infrastructure Services')</title>
<meta name="keywords" content="pipeline services, well services, pipeline construction, inline inspection, upstream chemical cleaning, pigs manufacture, production enhancement, wireline services, wellhead protection, oil and gas services, pipeline pigging, pipeline cleaning, profile survey, pipeline hydro testing, nitrogen generation, leak detection, cased hole logging, open hole logging, perforations, pipe recovery, cement evaluation, gravel packing, frack packing, well stimulation, well kill, high pressure pumping, oilfield chemicals, production treating chemicals, gas treating chemicals, chemical de-waxing, chemical de-scaling, chemical de-sanding, tank cleaning, anti-tamper locks, remote monitoring, interlocks" />
<meta name="author" content="King Greatman Spirit" />
<meta name="robots" content="index, follow" />
<meta name="description" content="B.G. Technical Limited (BGT) is a leading oil services company offering comprehensive pipeline and well services, including pipeline construction, inline inspection, upstream chemical cleaning, pigs manufacture, production enhancement, wireline services, and wellhead protection. Established in 1988, BGT has grown to serve major exploration and production companies in Nigeria and beyond, providing safety, quality, and value to clients in the oil and gas industry." />
<meta name="format-detection" content="telephone=no">
<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta charset="utf-8">

<link rel="icon" href="{{ asset('images/logo/favicon.ico') }}" type="image/x-icon">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Roboto+Mono:300,400,500,700">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
<link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
<link rel="stylesheet" href="{{ asset('css/hero.css') }}">
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
<link rel="stylesheet" href="{{ asset('css/services.css') }}">
<link rel="stylesheet" href="{{ asset('css/expertise.css') }}">
<link rel="stylesheet" href="{{ asset('css/awards.css') }}">
<link rel="stylesheet" href="{{ asset('css/testimonials.css') }}">
<link rel="stylesheet" href="{{ asset('css/recognitions.css') }}">
<link rel="stylesheet" href="{{ asset('css/partners.css') }}">
<link rel="stylesheet" href="{{ asset('css/news.css') }}">
<link rel="stylesheet" href="{{ asset('css/transition.css') }}">
<link rel="stylesheet" href="{{ asset('css/clients.css') }}">
<link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
<link rel="stylesheet" href="{{ asset('css/careers.css') }}">
<link rel="stylesheet" href="{{ asset('css/coming-soon.css') }}">
<link rel="stylesheet" href="{{ asset('css/404.css') }}">
<link rel="stylesheet" href="{{ asset('css/map.css') }}">
<link rel="stylesheet" href="{{ asset('css/footer.css') }}">
<link rel="stylesheet" href="{{ asset('css/bgt-btn.css') }}">
<link rel="stylesheet" href="{{ asset('css/service-detail.css') }}">
<link rel="stylesheet" href="{{ asset('css/products.css') }}">
<link rel="stylesheet" href="{{ asset('css/award-show.css') }}">
<link rel="stylesheet" href="{{ asset('css/testimonials-page.css') }}">
<link rel="stylesheet" href="{{ asset('css/project-detail.css') }}">
<link rel="stylesheet" href="{{ asset('css/privacy.css') }}">
<link rel="stylesheet" href="{{ asset('css/blog-listing.css') }}">
<link rel="stylesheet" href="{{ asset('css/blog-article.css') }}">
<link rel="stylesheet" href="{{ asset('css/case-studies.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
<link rel="stylesheet" href="{{ asset('css/faq.css') }}">
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
<link rel="stylesheet" href="{{ asset('css/about-page.css') }}">
<link rel="stylesheet" href="{{ asset('css/search.css') }}">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">

<style>
  .owl-carousel {
    position: relative;
  }
  .owl-carousel .owl-nav button.owl-prev,
  .owl-carousel .owl-nav button.owl-next {
    position: absolute;
    top: 40%;
    transform: translateY(-40%);
    z-index: 10;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background-color: rgba(0, 0, 91, 0.8);
    color: #fff;
    border: none;
    font-size: 0px !important; /* Hide default text */
    cursor: pointer;
    transition: background-color 1s ease;
  }
  .owl-carousel .owl-nav button.owl-prev {
    left: -25px;
  }
  .owl-carousel .owl-nav button.owl-next {
    right: -25px;
  }
  .owl-carousel .owl-nav button.owl-prev:hover,
  .owl-carousel .owl-nav button.owl-next:hover {
    background-color: #f5a63f;
  }
  .owl-carousel .owl-nav button.owl-prev:focus,
  .owl-carousel .owl-nav button.owl-next:focus {
    outline: none;
  }

  .owl-prev::before,
  .owl-next::before,
  .swiper-button-prev::after,
  .swiper-button-next::after {
    font-family: "Font Awesome 6 Free" !important;
    font-weight: 900 !important;
    font-size: 24px !important;
  }
  .owl-prev::before,
  .swiper-button-prev::after {
    content: "\f053" !important; /* fa-chevron-left */
  }
  .owl-next::before,
  .swiper-button-next::after {
    content: "\f054" !important; /* fa-chevron-right */
  }
  
  /* Hide the text added by navText in JS */
  .owl-arrow {
    display: none !important;
  }

  .owl-outer-navigation .owl-prev::before,
  .owl-outer-navigation .owl-next::before {
    display: inline-block;
  }

  /* Fix breadcrumbs icon */
  .breadcrumbs-custom li:after {
    font-family: "Font Awesome 6 Free" !important;
    font-weight: 900 !important;
    content: "\f105" !important; /* fa-angle-right */
  }

  .carousel-container {
    position: relative;
    width: 100%;
    height: 550px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    background: white;
  }
  .carousel-wrapper {
    display: flex;
    height: 100%;
    transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }
  .carousel-slide {
    width: 100%;
    height: 100%;
    position: relative;
    flex-shrink: 0;
  }
  .carousel-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .nav-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: var(--bgt-navy);
    color: white;
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 28px;
    z-index: 10;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .nav-arrow:hover {
    background: #f5a63f;
    transform: translateY(-50%) scale(1.1);
  }
  .nav-arrow.prev {
    left: 15px;
  }
  .nav-arrow.next {
    right: 15px;
  }
  .carousel-indicators {
    position: absolute;
    bottom: 20px;
    left: 35%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
  }
  .indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s ease;
  }
  .indicator.active {
    background: rgba(255, 255, 255, 1);
    transform: scale(1.2);
  }
  .carousel-container:hover .carousel-wrapper {
    animation-play-state: paused;
  }
  .pause-overlay {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    font-weight: bold;
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 12px;
    z-index: 10;
    opacity: 0;
    transition: opacity 0.3s ease;
  }
  .carousel-container:hover .pause-overlay {
    opacity: 1;
  }
</style>

</head>

<body>
<div class="site_wrapper">

  @section('navbar')
    @include('public.includes.navbar')
  @show

  @yield('content')

  @section('footer')
    @include('public.includes.footer')
  @show

</div>

<div class="snackbars" id="form-output-global"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
  $(document).ready(function(){
    if ($.fn.owlCarousel) {
      var owl = $("#partners-carousel").owlCarousel({
          items: 4,
          loop: true,
          margin: 30,
          autoplay: true,
          autoplayTimeout: 5000,
          autoplayHoverPause: true,
          nav: true,
          dots: true,
          dotsEach: true,
          responsive: {
              0: { items: 1 },
              576: { items: 2 },
              768: { items: 3 },
              992: { items: 4 }
          },
          navText: [
              '<span class="owl-arrow owl-arrow-prev">&#10094;</span>',
              '<span class="owl-arrow owl-arrow-next">&#10095;</span>'
          ]
      });
      $(".owl-outer-navigation").append($(".owl-nav"));
    } else {
        console.error("Owl Carousel script is missing or not loaded properly.");
    }
  });
</script>

<script>
  $(document).ready(function(){
    if ($.fn.owlCarousel) {
      var owl = $("#clients-carousel").owlCarousel({
          items: 4,
          loop: true,
          margin: 30,
          autoplay: true,
          autoplayTimeout: 5000,
          autoplayHoverPause: true,
          nav: true,
          dots: true,
          dotsEach: true,
          responsive: {
              0: { items: 1 },
              576: { items: 2 },
              768: { items: 3 },
              992: { items: 4 }
          },
          navText: [
              '<span class="owl-arrow owl-arrow-prev">&#10094;</span>',
              '<span class="owl-arrow owl-arrow-next">&#10095;</span>'
          ]
      });
      $(".owl-outer-navigation").append($(".owl-nav"));
    } else {
        console.error("Owl Carousel script is missing or not loaded properly.");
    }
  });
</script>

<script>
  $(document).ready(function(){
    if ($.fn.owlCarousel) {
      $('.owl-carousel').each(function() {
        var $carousel = $(this);
        var options = $carousel.data('owl') || {};
        $carousel.owlCarousel(options);
      });
    } else {
      console.error("Owl Carousel script is missing or not loaded properly.");
    }
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
      const updateCounter = () => {
        const target = +counter.getAttribute('data-count');
        const current = +counter.innerText;
        const increment = target / 100;
        if (current < target) {
          counter.innerText = Math.ceil(current + increment);
          setTimeout(updateCounter, 1);
        } else {
          counter.innerText = target + '+';
        }
      };
      updateCounter();
    });
  });
</script>

<script>
  const images = [
    { src: "{{ asset('images/home/abt0.jpeg') }}", alt: "B.G. Technical Limited Image 1" },
    { src: "{{ asset('images/home/abt1.jpeg') }}", alt: "B.G. Technical Limited Image 1" },
    { src: "{{ asset('images/home/abt2.jpg') }}", alt: "B.G. Technical Limited Image 2" },
    { src: "{{ asset('images/home/abt3.jpg') }}", alt: "B.G. Technical Limited Image 3" },
    { src: "{{ asset('images/home/abt4.jpeg') }}", alt: "B.G. Technical Limited Image 4" },
    { src: "{{ asset('images/home/abt5.jpeg') }}", alt: "B.G. Technical Limited Image 5" },
    { src: "{{ asset('images/home/abt6.jpeg') }}", alt: "B.G. Technical Limited Image 6" },
    { src: "{{ asset('images/home/abt7.jpeg') }}", alt: "B.G. Technical Limited Image 7" }
  ];

  document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('carouselWrapper');
    const indicatorsContainer = document.querySelector('.carousel-indicators');
    wrapper.innerHTML = '';
    indicatorsContainer.innerHTML = '';

    images.forEach((img, idx) => {
      const slide = document.createElement('div');
      slide.className = 'carousel-slide';
      const image = document.createElement('img');
      image.src = img.src + "?v=" + new Date().getTime();
      image.alt = img.alt;
      slide.appendChild(image);
      wrapper.appendChild(slide);

      const indicator = document.createElement('div');
      indicator.className = 'indicator';
      if (idx === 0) indicator.classList.add('active');
      indicator.dataset.slide = idx;
      indicatorsContainer.appendChild(indicator);
    });

    let currentSlide = 0, interval;
    const slides = wrapper.querySelectorAll('.carousel-slide');
    const indicators = indicatorsContainer.querySelectorAll('.indicator');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    function showSlide(index) {
      currentSlide = (index + slides.length) % slides.length;
      wrapper.style.transform = `translateX(-${currentSlide * 100}%)`;
      indicators.forEach((dot, i) => dot.classList.toggle('active', i === currentSlide));
    }

    function nextSlide() { showSlide(currentSlide + 1); }
    function prevSlide() { showSlide(currentSlide - 1); }

    nextBtn.onclick = nextSlide;
    prevBtn.onclick = prevSlide;
    indicators.forEach((dot, i) => dot.onclick = () => showSlide(i));
    wrapper.parentElement.onmouseenter = () => clearInterval(interval);
    wrapper.parentElement.onmouseleave = () => interval = setInterval(nextSlide, 3000);

    showSlide(0);
    interval = setInterval(nextSlide, 3000);
  });
</script>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="{{ asset('js/map.js') }}"></script>
<script src="{{ asset('js/core.min.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/pagination.js') }}"></script>
<script>
(function() {
    'use strict';

    var header = document.getElementById('bgt-header');
    var mobileToggle = document.getElementById('bgt-mobile-toggle');
    var mobileMenu = document.getElementById('bgt-mobile-menu');
    var overlay = document.getElementById('bgt-overlay');

    if (!header) return;

    function isMobile() {
        return window.innerWidth <= 900;
    }

    function toggleMobileMenu(open) {
        if (!mobileMenu || !mobileToggle || !overlay) return;
        var isOpen = arguments.length ? open : !mobileMenu.classList.contains('is-open');
        mobileMenu.classList.toggle('is-open', isOpen);
        mobileToggle.classList.toggle('is-active', isOpen);
        overlay.classList.toggle('is-visible', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    function closeMobileMenu() {
        toggleMobileMenu(false);
    }

    function handleScroll() {
        var rect = header.getBoundingClientRect();
        if (rect.top <= 0) {
            header.classList.add('is-sticky');
        } else {
            header.classList.remove('is-sticky');
        }
    }

    function onScroll() {
        handleScroll();
    }

    function init() {
        handleScroll();

        if (mobileToggle) {
            mobileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                toggleMobileMenu();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', closeMobileMenu);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mobileMenu && mobileMenu.classList.contains('is-open')) {
                closeMobileMenu();
            }
        });

        var mobileArrowBtns = document.querySelectorAll('.bgt-mobile-nav__arrow-btn');
        mobileArrowBtns.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                var wrapper = this.closest('.bgt-mobile-nav__item--dropdown');
                if (!wrapper) return;
                var dropdown = wrapper.querySelector('.bgt-mobile-dropdown');
                if (!dropdown) return;
                var isOpen = dropdown.classList.contains('is-open');
                dropdown.classList.toggle('is-open', !isOpen);
                this.classList.toggle('is-active', !isOpen);
            });
        });

        var mobileLinks = document.querySelectorAll('.bgt-mobile-nav__link');
        mobileLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                if (this.getAttribute('href') && this.getAttribute('href') !== '#') {
                    setTimeout(closeMobileMenu, 100);
                }
            });
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', function() {
        if (!isMobile() && mobileMenu && mobileMenu.classList.contains('is-open')) {
            closeMobileMenu();
        }
        handleScroll();
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>

<script>
(function() {
    'use strict';

    var animateElements = document.querySelectorAll('.bgt-animate');

    if (!animateElements.length || !('IntersectionObserver' in window)) {
        animateElements.forEach(function(el) { el.classList.add('bgt-animate--visible'); });
        return;
    }

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('bgt-animate--visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0 });

    animateElements.forEach(function(el) { observer.observe(el); });
})();
</script>
</body>
</html>
