@extends('public.layouts.base')
@section('title', $award->name ?? 'Award')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/bg-image-1.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">{{ $award->name ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li><a href="{{ route('home') }}#awards">Celebrating Our Excellence</a></li>
      <li class="active">{{ $award->name ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default">
  <div class="container">
    <div class="row row-50 justify-content-center">
      <div class="col-lg-8">
        <div class="bgt-award-detail">
          <div class="bgt-award-detail__image">
            <img src="{{ Storage::disk('r2')->url($award->image) }}" loading="lazy" alt="{{ $award->name ?? '' }}" />
          </div>
          <div class="bgt-award-detail__body">
            <h3 class="bgt-award-detail__title">{{ $award->name ?? '' }}</h3>
            @if($award->description)
              <div class="bgt-award-detail__desc">
                {{ $award->description }}
              </div>
            @else
              <p class="bgt-award-detail__desc">Details about this award will be updated soon.</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@if(isset($awards) && $awards->count() > 1)
<section class="section section-lg bg-gray-4">
  <div class="container">
    <h3 class="text-center" style="color: var(--bgt-navy); font-family: 'Inter', sans-serif; font-weight: 700; margin-bottom: 40px;">More Awards</h3>
    <div class="bgt-awards__grid">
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
