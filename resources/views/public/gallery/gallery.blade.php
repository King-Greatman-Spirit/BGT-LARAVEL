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
        <div data-ajax-gallery-container="excellence">
          @include('public.gallery.partials.items-pagination', ['bgtItems' => $our_excellence, 'bgtPaginator' => $our_excellence, 'bgtCategory' => 'excellence'])
        </div>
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
        <div data-ajax-gallery-container="awards">
          @include('public.gallery.partials.items-pagination', ['bgtItems' => $awards, 'bgtPaginator' => $awards, 'bgtCategory' => 'awards'])
        </div>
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
        <div data-ajax-gallery-container="visits">
          @include('public.gallery.partials.items-pagination', ['bgtItems' => $sites_visits, 'bgtPaginator' => $sites_visits, 'bgtCategory' => 'visits'])
        </div>
      </div>

      {{-- BGT Executives at Conferences --}}
      <div class="bgt-gallery-grid__section" data-category="conferences">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--orange">BGT Ex</span><span class="bgt-gallery-grid__title--navy">ecutives</span>
            <span class="bgt-gallery-grid__title--orange"> at Conf</span><span class="bgt-gallery-grid__title--navy">erences</span>
          </h2>
        </div>
        <div data-ajax-gallery-container="conferences">
          @include('public.gallery.partials.items-pagination', ['bgtItems' => $conferences, 'bgtPaginator' => $conferences, 'bgtCategory' => 'conferences'])
        </div>
      </div>

      {{-- BGT Base Visit Highlights --}}
      <div class="bgt-gallery-grid__section" data-category="base_visits">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--navy">BGT</span>
            <span class="bgt-gallery-grid__title--navy"> Bas</span><span class="bgt-gallery-grid__title--orange">e Visit High</span><span class="bgt-gallery-grid__title--navy">lights</span>
          </h2>
        </div>
        <div data-ajax-gallery-container="base_visits">
          @include('public.gallery.partials.items-pagination', ['bgtItems' => $base_visits, 'bgtPaginator' => $base_visits, 'bgtCategory' => 'base_visits'])
        </div>
      </div>

      {{-- Celebrating Distinction --}}
      <div class="bgt-gallery-grid__section" data-category="distinction">
        <div class="bgt-gallery-grid__header">
          <h2 class="bgt-gallery-grid__title">
            <span class="bgt-gallery-grid__title--navy">Celebrating</span>
            <span class="bgt-gallery-grid__title--orange"> Distinction</span>
          </h2>
        </div>
        <div data-ajax-gallery-container="distinction">
          @include('public.gallery.partials.items-pagination', ['bgtItems' => $hand_shakes, 'bgtPaginator' => $hand_shakes, 'bgtCategory' => 'distinction'])
        </div>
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

    function setActivePill(filter) {
        pills.forEach(function(p) {
            p.classList.toggle('active', p.getAttribute('data-filter') === filter);
        });
    }

    function updateUrl(filter) {
        var url = new URL(window.location.href);
        if (filter === 'all') {
            url.searchParams.delete('filter');
        } else {
            url.searchParams.set('filter', filter);
        }
        history.replaceState({}, '', url.toString());
    }

    function initialFilter() {
        return new URL(window.location.href).searchParams.get('filter') || 'all';
    }

    // Initialise: active pill on load, or "All" by default. Keeps pagination state after reload.
    var initial = initialFilter();
    setActivePill(initial);
    applyFilter(initial);

    pills.forEach(function(pill) {
        pill.addEventListener('click', function() {
            var filter = this.getAttribute('data-filter');
            setActivePill(filter);
            updateUrl(filter);
            applyFilter(filter);
        });
    });
})();
</script>

@endsection
