@extends('public.layouts.base')
@section('title', $caseStudy->title ?? 'Case Study')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ $caseStudy->cover_image ? Storage::disk('r2')->url($caseStudy->cover_image) : asset('images/navbar/project.JPG') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Case Study</span>
    </div>
    <h2 class="breadcrumbs-custom__title">{{ $caseStudy->title ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('case-studies') }}">Case Studies</a></li>
      <li class="active">{{ $caseStudy->title ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="bgt-case-study bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-case-study__main">

      <div class="bgt-case-study__card">
        <div class="bgt-case-study__hero-media">
          <img src="{{ $caseStudy->cover_image ? Storage::disk('r2')->url($caseStudy->cover_image) : asset('images/banner/one.jpg') }}" loading="lazy" alt="{{ $caseStudy->title ?? '' }}" />
          <div class="bgt-case-study__hero-overlay"></div>
          <div class="bgt-case-study__hero-meta">
            @if($caseStudy->service)
            <span class="bgt-case-study__badge"><i class="fa-solid fa-gear"></i> {{ $caseStudy->service->name ?? '' }}</span>
            @endif
            <span class="bgt-case-study__date"><i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::parse($caseStudy->created_at ?? '')->format('F d, Y') }}</span>
          </div>
        </div>

        <div class="bgt-case-study__body">

        <div class="bgt-case-study__overview">
          <h1 class="bgt-case-study__title">{{ $caseStudy->title ?? '' }}</h1>
          <div class="bgt-case-study__divider"></div>
          @if($caseStudy->summary)
          <p class="bgt-case-study__summary">{{ $caseStudy->summary }}</p>
          @endif
          @if($caseStudy->outcome)
          <div class="bgt-case-study__outcome">
            <span class="bgt-case-study__outcome-icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
            <div class="bgt-case-study__outcome-text">
              <span class="bgt-case-study__outcome-label">Key Outcome</span>
              <strong class="bgt-case-study__outcome-value">{{ $caseStudy->outcome }}</strong>
            </div>
          </div>
          @endif
        </div>

        @if($caseStudy->project)
        <div class="bgt-case-study__info">
          <div class="bgt-case-study__info-heading">Project Information</div>
          <div class="bgt-case-study__info-grid">
          <div class="bgt-case-study__info-item bgt-case-study__info-item--client">
            <span class="bgt-case-study__info-icon"><i class="fa-solid fa-handshake"></i></span>
            <div class="bgt-case-study__info-content">
              <span class="bgt-case-study__info-label">Client</span>
              <strong class="bgt-case-study__info-value">{{ $caseStudy->project->client->name ?? '—' }}</strong>
            </div>
          </div>
          <div class="bgt-case-study__info-item bgt-case-study__info-item--project">
            <span class="bgt-case-study__info-icon"><i class="fa-solid fa-briefcase"></i></span>
            <div class="bgt-case-study__info-content">
              <span class="bgt-case-study__info-label">Project</span>
              <strong class="bgt-case-study__info-value">{{ $caseStudy->project->title ?? '—' }}</strong>
            </div>
          </div>
          <div class="bgt-case-study__info-item bgt-case-study__info-item--service">
            <span class="bgt-case-study__info-icon"><i class="fa-solid fa-gear"></i></span>
            <div class="bgt-case-study__info-content">
              <span class="bgt-case-study__info-label">Service</span>
              <strong class="bgt-case-study__info-value">{{ $caseStudy->service->name ?? '—' }}</strong>
            </div>
          </div>
          <div class="bgt-case-study__info-item bgt-case-study__info-item--location">
            <span class="bgt-case-study__info-icon"><i class="fa-solid fa-location-dot"></i></span>
            <div class="bgt-case-study__info-content">
              <span class="bgt-case-study__info-label">Location</span>
              <strong class="bgt-case-study__info-value">{{ $caseStudy->project->location ?? '—' }}</strong>
            </div>
          </div>
          <div class="bgt-case-study__info-item bgt-case-study__info-item--date">
            <span class="bgt-case-study__info-icon"><i class="fa-solid fa-calendar-check"></i></span>
            <div class="bgt-case-study__info-content">
              <span class="bgt-case-study__info-label">Completion Date</span>
              <strong class="bgt-case-study__info-value">{{ $caseStudy->project->completion_date ? \Carbon\Carbon::parse($caseStudy->project->completion_date)->format('F d, Y') : '—' }}</strong>
            </div>
          </div>
          </div>
        </div>
        @endif

        @if($caseStudy->content)
        <div class="bgt-case-study__content">
          {!! $caseStudy->content !!}
        </div>
        @endif

        <div class="bgt-case-study__actions">
          <a class="bgt-btn bgt-btn--primary" href="{{ route('contact_us') }}">Discuss a Similar Project <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <nav class="bgt-case-study__nav" aria-label="Case study navigation">
          <div class="bgt-case-study__nav-back">
            <a href="{{ route('case-studies') }}"><i class="fa-solid fa-arrow-left"></i> All Case Studies</a>
          </div>
          <div class="bgt-case-study__nav-pager">
            @if($previousCaseStudy)
            <a class="bgt-case-study__nav-link bgt-case-study__nav-link--prev" href="{{ route('case-study', $previousCaseStudy->slug) }}">
              <span class="bgt-case-study__nav-label">Previous</span>
              <span class="bgt-case-study__nav-title">{{ $previousCaseStudy->title }}</span>
            </a>
            @endif
            @if($nextCaseStudy)
            <a class="bgt-case-study__nav-link bgt-case-study__nav-link--next" href="{{ route('case-study', $nextCaseStudy->slug) }}">
              <span class="bgt-case-study__nav-label">Next</span>
              <span class="bgt-case-study__nav-title">{{ $nextCaseStudy->title }}</span>
            </a>
            @endif
          </div>
        </nav>

        </div>
      </div>

    </div>
  </div>
</section>

</div>

@endsection
