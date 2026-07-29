@extends('public.layouts.base')
@section('title', $project->title ?? 'Project')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/bg-image-1.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">{{ $project->title ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li class="active">{{ $project->title ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default">
  <div class="container">
    <div class="tabs-custom tabs-custom-init tabs-inline" id="tabs-production">
      <div class="section__header">
        <h4>{{ $project->title ?? '' }} Project</h4>
      </div>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="tabs-production-1">
          <div class="layout-horizontal layout-horizontal_md-reverse">
            <div class="layout-horizontal__aside">
              <div class="slick-slider carousel-parent" id="parent-carousel-1" data-loop="true" data-dots="false" data-swipe="true" data-items="1" data-child="#child-carousel-1" data-for="#child-carousel-1">
                <div class="item">
                  <div class="slick-image"><img src="{{ $project->images->first() ? Storage::disk('r2')->url($project->images->first()->image ?? '') : '' }}" loading="lazy" alt="{{ $project->title ?? '' }}" width="565" height="401"/>
                  </div>
                </div>
              </div>
            </div>

            <div class="layout-horizontal__main">
              <h4>{{ $project->title ?? '' }}</h4>
              <p>{{ $project->description ?? '' }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-lg bg-gray-dark" style="background-color: #3c3c3c;">
  <div class="container">
    <div class="row row-50">
      <div class="col-sm-6 col-lg-3">
        <article class="box-counter-modern box-counter-bordered">
          <div class="box-counter-modern__wrap">
            <div class="counter">50</div>
          </div>
          <p class="box-counter-modern__title">Partners worldwide</p>
        </article>
      </div>
      <div class="col-sm-6 col-lg-3">
        <article class="box-counter-modern box-counter-bordered">
          <div class="box-counter-modern__wrap"><span class="small">#</span>
            <div class="big">01</div>
          </div>
          <p class="box-counter-modern__title">Leading in Oil & Gas</p>
        </article>
      </div>
      <div class="col-sm-6 col-lg-3">
        <article class="box-counter-modern box-counter-bordered">
          <div class="box-counter-modern__wrap">
            <div class="counter">500</div>
          </div>
          <p class="box-counter-modern__title">Successful projects</p>
        </article>
      </div>
      <div class="col-sm-6 col-lg-3">
        <article class="box-counter-modern box-counter-bordered">
          <div class="box-counter-modern__wrap">
            <div class="counter">25</div>
          </div>
          <p class="box-counter-modern__title">Years in the industry</p>
        </article>
      </div>
    </div>
  </div>
</section>

</div>

@endsection
