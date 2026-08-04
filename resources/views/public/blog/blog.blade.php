@extends('public.layouts.base')
@section('title', 'Blog')

@section('content')

<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/blog.jpg') }}');">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Insights</span>
    </div>
    <h2 class="breadcrumbs-custom__title">News (Blogs)</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">News (Blogs)</li>
    </ul>
  </div>
</section>

<section class="bgt-blog-listing bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-blog-listing__header">
      <h2 class="bgt-blog-listing__title">
        <span class="bgt-blog-listing__title--navy">Latest </span>
        <span class="bgt-blog-listing__title--orange">News</span>
      </h2>

      @include('public.includes.search-bar')
    </div>

    <div data-ajax-gallery-container="blog">
      @include('public.blog.partials.grid', compact('articles'))
    </div>

  </div>
</section>

</div>

@endsection
