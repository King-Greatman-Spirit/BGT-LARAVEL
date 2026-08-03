@extends('public.layouts.base')
@section('title', 'Case Studies')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/project.JPG') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Case Studies</span>
    </div>
    <h2 class="breadcrumbs-custom__title">Case Studies</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">Case Studies</li>
    </ul>
  </div>
</section>

<section class="bgt-case-studies bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-case-studies__header">
      <span class="bgt-case-studies__label">Case Studies</span>
      <h2 class="bgt-case-studies__title">
        <span class="bgt-case-studies__title--navy">Case </span>
        <span class="bgt-case-studies__title--orange">Studies</span>
      </h2>
      <p class="bgt-case-studies__intro">Explore how B.G. Technical Limited has solved complex engineering challenges across the oil and gas value chain — from pipeline integrity and well services to production enhancement.</p>
    </div>

    @if(isset($caseStudies) && $caseStudies->count() > 0)
      <div class="bgt-case-studies__grid">
        @foreach($caseStudies as $caseStudy)
        <article class="bgt-case-studies__card">
          <a class="bgt-case-studies__card-image" href="{{ route('case-study', $caseStudy->slug) }}">
            <img src="{{ $caseStudy->cover_image ? Storage::disk('r2')->url($caseStudy->cover_image) : asset('images/banner/one.jpg') }}" loading="lazy" alt="{{ $caseStudy->title ?? '' }}" />
            @if($caseStudy->service)
            <span class="bgt-case-studies__card-tag">{{ $caseStudy->service->name ?? '' }}</span>
            @endif
          </a>
          <div class="bgt-case-studies__card-body">
            @if($caseStudy->outcome)
            <span class="bgt-case-studies__card-outcome"><i class="fa-solid fa-arrow-trend-up"></i> {{ $caseStudy->outcome }}</span>
            @endif
            <h3 class="bgt-case-studies__card-title">
              <a href="{{ route('case-study', $caseStudy->slug) }}">{{ $caseStudy->title ?? '' }}</a>
            </h3>
            @if($caseStudy->summary)
            <p class="bgt-case-studies__card-excerpt">{{ Str::limit($caseStudy->summary, 120) }}</p>
            @endif
            <a class="bgt-case-studies__card-btn" href="{{ route('case-study', $caseStudy->slug) }}">View Case Study</a>
          </div>
        </article>
        @endforeach
      </div>

      @if($caseStudies instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="bgt-case-studies__pagination">
        @if($caseStudies->onFirstPage())
          <span class="bgt-case-studies__page bgt-case-studies__page--prev bgt-case-studies__page--disabled"><i class="fa-solid fa-chevron-left"></i> Prev</span>
        @else
          <a class="bgt-case-studies__page bgt-case-studies__page--prev" href="{{ $caseStudies->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i> Prev</a>
        @endif

        @for($num = 1; $num <= $caseStudies->lastPage(); $num++)
          @if($caseStudies->currentPage() == $num)
            <span class="bgt-case-studies__page bgt-case-studies__page--active">{{ $num }}</span>
          @else
            <a class="bgt-case-studies__page" href="{{ $caseStudies->url($num) }}">{{ $num }}</a>
          @endif
        @endfor

        @if($caseStudies->hasMorePages())
          <a class="bgt-case-studies__page bgt-case-studies__page--next" href="{{ $caseStudies->nextPageUrl() }}">Next <i class="fa-solid fa-chevron-right"></i></a>
        @else
          <span class="bgt-case-studies__page bgt-case-studies__page--next bgt-case-studies__page--disabled">Next <i class="fa-solid fa-chevron-right"></i></span>
        @endif
      </div>
      @endif

    @else
      <div class="bgt-case-studies__empty">
        <div class="bgt-case-studies__empty-icon"><i class="fa-solid fa-briefcase"></i></div>
        <h2 class="bgt-case-studies__empty-title">No Case Studies Found</h2>
        <p class="bgt-case-studies__empty-text">Our case studies are being prepared. Please check back soon to see how we deliver results for our clients.</p>
        <a class="bgt-btn bgt-btn--primary" href="{{ route('home') }}">Back to Home</a>
      </div>
    @endif

  </div>
</section>

</div>

@endsection
