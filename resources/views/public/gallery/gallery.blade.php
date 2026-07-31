@extends('public.layouts.base')
@section('title', 'Gallery')

@section('content')

<div class="page">

<section class="bgt-gallery-hero" style="background-image: url('{{ asset('images/navbar/gallery.png') }}');">
  <div class="container">
    <div class="bgt-gallery-hero__content">
      <div class="breadcrumbs-custom__accent">
        <span class="breadcrumbs-custom__accent-line"></span>
        <span class="breadcrumbs-custom__accent-label">Media Gallery</span>
      </div>
      <h2 class="bgt-gallery-hero__title">Media (gallery)</h2>
      <ul class="bgt-gallery-hero__breadcrumbs">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li class="active">Media (gallery)</li>
      </ul>
    </div>
  </div>
</section>

<section class="bgt-gallery-filters bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-gallery-filters__pills">
      <button class="bgt-gallery-filters__pill active" data-filter="all">All</button>
      <button class="bgt-gallery-filters__pill" data-filter="awards">Industry Awards</button>
      <button class="bgt-gallery-filters__pill" data-filter="excellence">Our Excellence</button>
      <button class="bgt-gallery-filters__pill" data-filter="visits">Site Visits</button>
      <button class="bgt-gallery-filters__pill" data-filter="conferences">Conferences</button>
      <button class="bgt-gallery-filters__pill" data-filter="base_visits">Base Visits</button>
      <button class="bgt-gallery-filters__pill" data-filter="distinction">Distinction</button>
    </div>
  </div>
</section>

<section class="bgt-gallery-grid bgt-animate" data-bgt-animate>
  <div class="container">
    <div id="bgtGalleryContainer" data-lightgallery="group">


      {{-- Celebrating Our Excellence --}}
      <div class="bgt-gallery-grid__section" data-category="excellence">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--navy">Celebrating O</span><span class="bgt-gallery-grid__title--orange">ur Excellence</span>
          </h2>
        </div>
        @if(isset($our_excellence))
        <div class="bgt-gallery-grid__items">
          @foreach($our_excellence as $item)
          <a class="bgt-gallery-grid__card" href="{{ Storage::disk('r2')->url($item->image) }}" data-lightgallery="item" data-sub-html="{{ $item->name ?? '' }}">
            <img src="{{ Storage::disk('r2')->url($item->image) }}" loading="lazy" alt="{{ $item->name ?? '' }}"/>
            <div class="bgt-gallery-grid__overlay">
              <span class="bgt-gallery-grid__icon"><i class="fa-solid fa-expand"></i></span>
            </div>
            @if($item->name)
            <div class="bgt-gallery-grid__label">
              <p class="bgt-gallery-grid__label-text">{{ $item->name }}</p>
            </div>
            @endif
          </a>
          @endforeach
        </div>
        @endif
      </div>

      {{-- Industry Awards & Recognitions --}}
      <div class="bgt-gallery-grid__section" data-category="awards">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--navy">Industry</span>
            <span class="bgt-gallery-grid__title--orange"> Awards</span>
            <span class="bgt-gallery-grid__title--navy"> & Recog</span><span class="bgt-gallery-grid__title--orange">nitions</span>
          </h2>
        </div>
        @if(isset($awards))
        <div class="bgt-gallery-grid__items">
          @foreach($awards as $item)
          <a class="bgt-gallery-grid__card" href="{{ Storage::disk('r2')->url($item->image) }}" data-lightgallery="item" data-sub-html="{{ $item->name ?? '' }}">
            <img src="{{ Storage::disk('r2')->url($item->image) }}" loading="lazy" alt="{{ $item->name ?? '' }}"/>
            <div class="bgt-gallery-grid__overlay">
              <span class="bgt-gallery-grid__icon"><i class="fa-solid fa-expand"></i></span>
            </div>
            @if($item->name)
            <div class="bgt-gallery-grid__label">
              <p class="bgt-gallery-grid__label-text">{{ $item->name }}</p>
            </div>
            @endif
          </a>
          @endforeach
        </div>
        @endif
      </div>

      {{-- Site Visits & Field Operations --}}
      <div class="bgt-gallery-grid__section" data-category="visits">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--navy">Site</span>
            <span class="bgt-gallery-grid__title--orange"> Visits</span>
            <span class="bgt-gallery-grid__title--navy">& Field Op</span><span class="bgt-gallery-grid__title--orange">erations</span>
          </h2>
        </div>
        @if(isset($sites_visits))
        <div class="bgt-gallery-grid__items">
          @foreach($sites_visits as $site)
          <a class="bgt-gallery-grid__card" href="{{ Storage::disk('r2')->url($site->image) }}" data-lightgallery="item" data-sub-html="{{ $site->name ?? '' }}">
            <img src="{{ Storage::disk('r2')->url($site->image) }}" loading="lazy" alt="{{ $site->name ?? '' }}"/>
            <div class="bgt-gallery-grid__overlay">
              <span class="bgt-gallery-grid__icon"><i class="fa-solid fa-expand"></i></span>
            </div>
            @if($site->name)
            <div class="bgt-gallery-grid__label">
              <p class="bgt-gallery-grid__label-text">{{ $site->name }}</p>
            </div>
            @endif
          </a>
          @endforeach
        </div>
        @endif
      </div>

      {{-- BGT Executives at Conferences --}}
      <div class="bgt-gallery-grid__section" data-category="conferences">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--orange">BGT Ex</span><span class="bgt-gallery-grid__title--navy">ecutives</span>
            <span class="bgt-gallery-grid__title--orange"> at Conf</span><span class="bgt-gallery-grid__title--navy">erences</span>
          </h2>
        </div>
        @if(isset($conferences))
        <div class="bgt-gallery-grid__items">
          @foreach($conferences as $con)
          <a class="bgt-gallery-grid__card" href="{{ Storage::disk('r2')->url($con->image) }}" data-lightgallery="item" data-sub-html="{{ $con->name ?? '' }}">
            <img src="{{ Storage::disk('r2')->url($con->image) }}" loading="lazy" alt="{{ $con->name ?? '' }}"/>
            <div class="bgt-gallery-grid__overlay">
              <span class="bgt-gallery-grid__icon"><i class="fa-solid fa-expand"></i></span>
            </div>
            @if($con->name)
            <div class="bgt-gallery-grid__label">
              <p class="bgt-gallery-grid__label-text">{{ $con->name }}</p>
            </div>
            @endif
          </a>
          @endforeach
        </div>
        @endif
      </div>

      {{-- BGT Base Visit Highlights --}}
      <div class="bgt-gallery-grid__section" data-category="base_visits">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--navy">BGT</span>
            <span class="bgt-gallery-grid__title--navy"> Bas</span><span class="bgt-gallery-grid__title--orange">e Visit High</span><span class="bgt-gallery-grid__title--navy">lights</span>
          </h2>
        </div>
        @if(isset($base_visits))
        <div class="bgt-gallery-grid__items">
          @foreach($base_visits as $base)
          <a class="bgt-gallery-grid__card" href="{{ Storage::disk('r2')->url($base->image) }}" data-lightgallery="item" data-sub-html="{{ $base->name ?? '' }}">
            <img src="{{ Storage::disk('r2')->url($base->image) }}" loading="lazy" alt="{{ $base->name ?? '' }}"/>
            <div class="bgt-gallery-grid__overlay">
              <span class="bgt-gallery-grid__icon"><i class="fa-solid fa-expand"></i></span>
            </div>
            @if($base->name)
            <div class="bgt-gallery-grid__label">
              <p class="bgt-gallery-grid__label-text">{{ $base->name }}</p>
            </div>
            @endif
          </a>
          @endforeach
        </div>
        @endif
      </div>

      {{-- Celebrating Distinction --}}
      <div class="bgt-gallery-grid__section" data-category="distinction">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--navy">Celebrating</span>
            <span class="bgt-gallery-grid__title--orange"> Distinction</span>
          </h2>
        </div>
        @if(isset($hand_shakes))
        <div class="bgt-gallery-grid__items">
          @foreach($hand_shakes as $hand)
          <a class="bgt-gallery-grid__card" href="{{ Storage::disk('r2')->url($hand->image) }}" data-lightgallery="item" data-sub-html="{{ $hand->name ?? '' }}">
            <img src="{{ Storage::disk('r2')->url($hand->image) }}" loading="lazy" alt="{{ $hand->name ?? '' }}"/>
            <div class="bgt-gallery-grid__overlay">
              <span class="bgt-gallery-grid__icon"><i class="fa-solid fa-expand"></i></span>
            </div>
            @if($hand->name)
            <div class="bgt-gallery-grid__label">
              <p class="bgt-gallery-grid__label-text">{{ $hand->name }}</p>
            </div>
            @endif
          </a>
          @endforeach
        </div>
        @endif
      </div>

    </div>
  </div>
</section>

</div>

<script>
(function() {
    var pills = document.querySelectorAll('.bgt-gallery-filters__pill');
    var sections = document.querySelectorAll('.bgt-gallery-grid__section');

    function applyFilter(filter) {
        sections.forEach(function(section) {
            if (filter === 'all' || section.getAttribute('data-category') === filter) {
                section.classList.remove('hidden');
            } else {
                section.classList.add('hidden');
            }
        });
    }

    // Initialise: "All" is active by default, showing every category on load
    var activePill = document.querySelector('.bgt-gallery-filters__pill.active');
    if (activePill) {
        applyFilter(activePill.getAttribute('data-filter'));
    }

    pills.forEach(function(pill) {
        pill.addEventListener('click', function() {
            pills.forEach(function(p) { p.classList.remove('active'); });
            this.classList.add('active');
            applyFilter(this.getAttribute('data-filter'));
        });
    });
})();
</script>

@endsection
