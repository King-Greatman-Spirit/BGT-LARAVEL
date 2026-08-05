@extends('public.layouts.base')
@section('title', $award->name ?? 'Award')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ Storage::disk('r2')->url($award->image) }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Recognition</span>
    </div>
    <h2 class="breadcrumbs-custom__title">{{ $award->name ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('home') }}#awards">Celebrating Our Excellence</a></li>
      <li class="active">{{ $award->name ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="bgt-award-show bgt-animate">
  <div class="container">
    <div class="bgt-award-show__inner">
      <div class="bgt-award-show__image-wrap">
        <img src="{{ Storage::disk('r2')->url($award->image) }}" loading="lazy" alt="{{ $award->name ?? '' }}" />
      </div>
      <div class="bgt-award-show__body">
        <span class="bgt-award-show__label">Recognition of Excellence</span>
        <h1 class="bgt-award-show__title">{{ $award->name ?? '' }}</h1>
        @if($award->description)
          <p class="bgt-award-show__desc">{{ $award->description }}</p>
        @else
          <p class="bgt-award-show__desc">Details about this award will be updated soon.</p>
        @endif
        <a class="bgt-btn bgt-btn--primary" href="{{ route('gallery') }}">View All Awards <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

@if(isset($awards) && $awards->count() > 1)
<section class="bgt-award-more bgt-animate">
  <div class="container">
    <div class="bgt-award-more__header">
      <span class="bgt-award-more__label">More Awards</span>
      <h2 class="bgt-award-more__title">
        <span class="bgt-award-more__title--navy">Celebrating</span>
        <span class="bgt-award-more__title--orange"> Our Excellence</span>
      </h2>
    </div>
    <div class="bgt-award-more__grid">
      @foreach($awards as $related)
        @if($related->id !== $award->id)
        <a class="bgt-awards__card" href="{{ route('award.show', $related->id) }}">
          <div class="bgt-awards__card-image">
            <img src="{{ Storage::disk('r2')->url($related->image) }}" loading="lazy" alt="{{ $related->name ?? '' }}" width="481" height="383"/>
            <div class="bgt-awards__card-overlay">
              <h3 class="bgt-awards__card-title">{{ $related->name ?? '' }}</h3>
              <span class="bgt-awards__card-btn">View More <i class="fa-solid fa-arrow-right"></i></span>
            </div>
          </div>
        </a>
        @endif
      @endforeach
    </div>
  </div>
</section>
@endif

</div>
@endsection
