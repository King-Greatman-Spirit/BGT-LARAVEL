<div class="bgt-case-studies__grid" data-ajax-items>
  @foreach($caseStudies as $caseStudy)
  <article class="bgt-case-studies__card">
    <a class="bgt-case-studies__card-image" href="{{ route('case-study', $caseStudy->slug) }}">
      <img src="{{ $caseStudy->cover_image ? Storage::disk('r2')->url($caseStudy->cover_image) : asset('images/banner/one.jpg') }}" loading="lazy" alt="{{ $caseStudy->title ?? '' }}" />
      @if($caseStudy->service)
      <span class="bgt-case-studies__card-tag">{{ $caseStudy->service->name ?? '' }}</span>
      @endif
    </a>
    <div class="bgt-case-studies__card-body">
      @if($caseStudy->outcome)
      <span class="bgt-case-studies__card-outcome"><i class="fa-solid fa-arrow-trend-up"></i> {{ $caseStudy->outcome }}</span>
      @endif
      <h3 class="bgt-case-studies__card-title">
        <a href="{{ route('case-study', $caseStudy->slug) }}">{{ $caseStudy->title ?? '' }}</a>
      </h3>
      @if($caseStudy->summary)
      <p class="bgt-case-studies__card-excerpt">{{ Str::limit($caseStudy->summary, 120) }}</p>
      @endif
      <a class="bgt-case-studies__card-btn" href="{{ route('case-study', $caseStudy->slug) }}">View Case Study</a>
    </div>
  </article>
  @endforeach
</div>
@include('public.includes.pagination', ['bgtPaginator' => $caseStudies, 'bgtAjaxGallery' => 'case-studies'])
