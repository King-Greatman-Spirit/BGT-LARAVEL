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
      <div data-ajax-gallery-container="case-studies">
        @include('public.case-studies.partials.grid', compact('caseStudies'))
      </div>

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
