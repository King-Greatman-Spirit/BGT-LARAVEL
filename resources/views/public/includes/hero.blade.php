@php
$slides = [
    [
        'image' => 'images/banner/one.jpg',
        'title' => 'Turning Big Ideas into Great Products',
        'desc'  => 'Delivering innovative engineering solutions across the oil and gas value chain with precision and excellence.',
    ],
    [
        'image' => 'images/banner/two.jpg',
        'title' => 'Resilience & Revolutionary Excellence',
        'desc'  => 'Driving operational excellence through cutting-edge technology and unmatched industry expertise.',
    ],
    [
        'image' => 'images/banner/three.jpg',
        'title' => 'Reliable Solutions for Industrial Environment',
        'desc'  => 'Trusted by leading energy companies for integrated pipeline and well services across Africa.',
    ],
    [
        'image' => 'images/banner/six.jpg',
        'title' => 'Zero Compromise Smart Engineering',
        'desc'  => 'Committed to safety, quality, and value in every project we undertake.',
    ],
];
@endphp

<section class="bgt-hero bgt-animate" data-bgt-animate>
    <div class="bgt-hero__slider swiper-slider swiper-container"
         data-loop="true"
         data-autoplay="5000"
         data-simulate-touch="true"
         data-additional-slides="0"
         data-custom-prev="#swiper-prev"
         data-custom-next="#swiper-next"
         data-custom-slide-effect="interLeaveEffect">

        <div class="bgt-hero__track swiper-wrapper">
            @foreach($slides as $slide)
            <div class="swiper-slide bgt-hero__slide">
                <div class="slide-inner">
                    <div class="bgt-hero__bg" style="background-image: url('{{ asset($slide['image']) }}');"></div>
                    <div class="bgt-hero__overlay"></div>
                    <div class="bgt-hero__content">
                        <div class="bgt-container">
                            <div class="bgt-hero__text">
                                <h1 class="bgt-hero__title" data-caption-animate="fadeInUpSmall">{{ $slide['title'] }}</h1>
                                <p class="bgt-hero__desc" data-caption-animate="fadeInUpSmall" data-caption-delay="200">{{ $slide['desc'] }}</p>
                                <div class="bgt-hero__actions" data-caption-animate="fadeInUpSmall" data-caption-delay="400">
                                    <a href="{{ route('products') }}" class="bgt-btn bgt-btn--primary bgt-btn--hero">Our Services</a>
                                    <a href="{{ route('contact_us') }}" class="bgt-btn bgt-btn--secondary bgt-btn--hero">Contact Us</a>
                                </div>
                                <div class="bgt-hero__trust" data-caption-animate="fadeInUpSmall" data-caption-delay="600">
                                    <span class="bgt-hero__trust-item"><i class="fas fa-trophy"></i> 25+ Years of Excellence</span>
                                    <span class="bgt-hero__trust-item"><i class="fas fa-certificate"></i> ISO Certified</span>
                                    <span class="bgt-hero__trust-item"><i class="fas fa-check-circle"></i> 500+ Successful Projects</span>
                                    <span class="bgt-hero__trust-item"><i class="fas fa-globe"></i> Trusted Globally</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="bgt-hero__pagination swiper-pagination"></div>
    </div>

    <button class="bgt-hero__arrow bgt-hero__arrow--prev" id="swiper-prev" type="button" aria-label="Previous slide">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="bgt-hero__arrow bgt-hero__arrow--next" id="swiper-next" type="button" aria-label="Next slide">
        <i class="fas fa-chevron-right"></i>
    </button>

</section>
