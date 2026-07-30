@extends('public.layouts.base')
@section('title', '404 | Page Not Found')

@section('content')

<section class="bgt-error bgt-animate" data-bgt-animate>
  <div class="bgt-error__accent"></div>
  <div class="bgt-error__accent"></div>

  <div class="container">
    <div class="bgt-error__panel">

      <h1 class="bgt-error__code">4<span>0</span>4</h1>

      <div class="bgt-error__divider"></div>

      <h2 class="bgt-error__title">Oops! That page seems to have moved on.</h2>

      <p class="bgt-error__text">The page you're looking for doesn't exist or has been relocated. Let's get you back on track.</p>

      <div class="bgt-error__actions">
        <a class="bgt-error__btn" href="{{ route('home') }}">
          <i class="fa-solid fa-house"></i> Return Home
        </a>
        <a class="bgt-error__btn bgt-error__btn--outline" href="{{ route('contact_us') }}">
          <i class="fa-solid fa-envelope"></i> Contact Us
        </a>
      </div>

    </div>
  </div>
</section>

@endsection
