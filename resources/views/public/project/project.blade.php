@extends('public.layouts.base')
@section('title', $project->title ?? 'Project')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/bg-image-1.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Our Projects</span>
    </div>
    <h2 class="breadcrumbs-custom__title">{{ $project->title ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">{{ $project->title ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="bgt-project-detail bgt-animate">
  <div class="container">
    <div class="bgt-project-detail__grid">

      <div class="bgt-project-detail__media">
        <div class="bgt-project-detail__image-wrap">
          <img src="{{ $project->images->first() ? Storage::disk('r2')->url($project->images->first()->image ?? '') : '' }}" loading="lazy" alt="{{ $project->title ?? '' }}" />
        </div>
      </div>

      <div class="bgt-project-detail__content">
        <span class="bgt-project-detail__label">Our Work</span>
        <h1 class="bgt-project-detail__title">{{ $project->title ?? '' }}</h1>
        <div class="bgt-project-detail__divider"></div>
        <p class="bgt-project-detail__desc">{{ $project->description ?? '' }}</p>
        <a class="bgt-btn bgt-btn--primary" href="{{ route('contact_us') }}">Discuss Your Project <i class="fa-solid fa-arrow-right"></i></a>
      </div>

    </div>
  </div>
</section>

<section class="bgt-project-stats bgt-animate">
  <div class="container">
    <div class="bgt-project-stats__grid">
      <div class="bgt-project-stats__card">
        <div class="bgt-project-stats__icon"><i class="fa-solid fa-handshake"></i></div>
        <div class="bgt-project-stats__number">
          <span class="counter" data-count="50">50</span><span>+</span>
        </div>
        <p class="bgt-project-stats__label">Partners Worldwide</p>
      </div>
      <div class="bgt-project-stats__card bgt-project-stats__card--highlight">
        <div class="bgt-project-stats__icon"><i class="fa-solid fa-star"></i></div>
        <div class="bgt-project-stats__number">
          <span class="bgt-project-stats__prefix">#</span>
          <span class="bgt-project-stats__big">01</span>
        </div>
        <p class="bgt-project-stats__label">Leading in Oil &amp; Gas</p>
      </div>
      <div class="bgt-project-stats__card">
        <div class="bgt-project-stats__icon"><i class="fa-solid fa-briefcase"></i></div>
        <div class="bgt-project-stats__number">
          <span class="counter" data-count="180">180</span><span>+</span>
        </div>
        <p class="bgt-project-stats__label">Successful Projects</p>
      </div>
      <div class="bgt-project-stats__card">
        <div class="bgt-project-stats__icon"><i class="fa-solid fa-trophy"></i></div>
        <div class="bgt-project-stats__number">
          <span class="counter" data-count="25">25</span><span>+</span>
        </div>
        <p class="bgt-project-stats__label">Years in the Industry</p>
      </div>
    </div>
  </div>
</section>

</div>
@endsection
