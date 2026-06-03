@extends('public.layouts.base')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url('{{ asset('images/navbar/article.jpg') }}');">
  <div class="container">
    <h2 class="breadcrumbs-custom__title">{{ $article->article_title ?? '' }}</h2>
    <ul class="breadcrumbs-custom__path" style="font-weight: bolder;">
      <li><a href="{{ route('home') }}" style="color: #f5a63f;">Home</a></li>
      <li><a href="{{ route('blog') }}" style="color: #f5a63f;">News & Media</a></li>
      <li class="active">{{ $article->article_title ?? '' }}</li>
    </ul>
  </div>
</section>

<section class="section section-lg bg-default">
  <div class="container blog">
    <div class="row row-90">

      <div class="col-lg-8 col-xl-9 blog__main">
        <article class="post-single">
            <img class="post-single__image" src="{{ $article->thumbnail->url ?? '' }}" loading="lazy" alt="{{ $article->article_title ?? '' }}" width="870" height="412"/>

            <h3 class="post-single__title" style="color: #00005b;">{{ $article->article_title ?? '' }}</h3>
            <h5 class="post-single__subtitle" style="color: #f5a63f; margin-top: 10px;">{{ $article->article_subtitle ?? '' }}</h5>

            <ul class="post-single__meta">
                <li>
                    <dl>
                        <dt style="color: #f5a63f;">Date</dt>
                        <dd>
                            <time datetime="{{ $article->created_date ?? '' }}">{{ \Carbon\Carbon::parse($article->created_date ?? '')->format('F') }} <span>{{ \Carbon\Carbon::parse($article->created_date ?? '')->format('d, Y') }}</span> </time>
                        </dd>
                    </dl>
                </li>
                <li style="text-align: right;">
                    <dl>
                        <dt style="color: #f5a63f;">Posted by</dt>
                        <dd>
                            @if(isset($article->article_author))
                              @foreach($article->article_author as $author)
                                @if(!$loop->first), @endif
                                {{ $author->full_name ?? '' }}
                              @endforeach
                            @endif
                        </dd>
                    </dl>
                </li>
            </ul>

            @if(isset($paragraphs))
              @foreach($paragraphs as $paragraph)
              <div class="post-single__main pic">
                  <h5 class="less-mar3" style="color: #f5a63f;">
                      <a>{{ $paragraph->paragraph_title ?? '' }}</a>
                  </h5>

                  @if(isset($paragraph->paragraph_image) && $paragraph->paragraph_image)
                      <img src="{{ $paragraph->thumbnail->url ?? '' }}"
                           loading="lazy"
                           alt="{{ $paragraph->paragraph_title ?? '' }}"
                           width="870" height="412" />
                  @endif

                  <div>
                    @php
                      $phrases = explode("\n\n", $paragraph->paragraph_content ?? '');
                    @endphp
                    @if(isset($paragraph->paragraph_title) && strpos($paragraph->paragraph_title, 'References') !== false)
                      <ol>
                        @foreach($phrases as $phrase)
                          @if(trim($phrase))
                            <li class="less-mar3"><em>{{ $phrase }}</em></li>
                          @endif
                        @endforeach
                      </ol>
                    @else
                      @foreach($phrases as $phrase)
                        <p class="less-mar3">{{ $phrase }}</p>
                      @endforeach
                    @endif
                  </div>
              </div>
              @endforeach
            @endif
        </article>
      </div>

      <div class="col-lg-4 col-xl-3 blog__aside">
        <div class="blog-aside__column">
          <div class="blog__aside-item">
            <p class="heading-8 blog-title">Search</p>
            <form class="rd-search rd-search_classic" action="{{ route('search') }}" method="GET">
              <div class="form-wrap">
                <input class="form-input" id="page-aside-search" type="text"
                       name="keyword" autocomplete="off" required>
                <label class="form-label" for="page-aside-search">Search in blog...</label>
              </div>
              <button class="rd-search-submit" type="submit">🔍</button>
            </form>
          </div>
          <div class="blog__aside-item">
            <p class="heading-8 blog-title">Check out our Services </p>
            <ul class="list-marked-bordered">
              @if(isset($service_links))
                @foreach($service_links as $service)
                  <li><a href="{{ $service->service_url ?? '#' }}"><span>{{ $service->full_name ?? '' }} </span></a></li>
                @endforeach
              @endif
            </ul>
          </div>

          <div class="blog__aside-item">
            <p class="heading-8 blog-title">Popular posts</p>
            @if(isset($articles))
              @foreach($articles as $popular)
              <div class="post-inline-wrap">
                <article class="post-inline">
                  <div class="post-inline__main">
                    <img class="post-modern__image" src="{{ $popular->thumbnail->url ?? '' }}" loading="lazy" alt="{{ $popular->article_title ?? '' }}" width="200" height="200"/>
                    <p class="post-inline__title"><a href="{{ $popular->get_url ?? '#' }}">{{ $popular->article_title ?? '' }}</a></p>
                  </div>
                  <div class="post-inline__footer">
                    <p class="post-inline__time">{{ \Carbon\Carbon::parse($article->created_date ?? '')->format('d') }} <span>{{ \Carbon\Carbon::parse($article->created_date ?? '')->format('F Y') }}</span></p>
                  </div>
                </article>
              </div>
              @endforeach
            @endif
          </div>

          <div class="blog__aside-item">
            <p class="heading-8 blog-title">
                <span>Share this Post</span>
            </p>
            <ul class="custom-social-list">

              <li>
                <a class="custom-social-icon custom-social-facebook"
                   href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}"
                   title="Share on Facebook"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-linkedin"
                   href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}"
                   title="Share on LinkedIn"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-x"
                   href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ $article->article_title ?? '' }}"
                   title="Share on X"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-whatsapp"
                   href="https://api.whatsapp.com/send?text={{ $article->article_title ?? '' }} - {{ url()->current() }}"
                   title="Share on WhatsApp"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-telegram"
                   href="https://t.me/share/url?url={{ url()->current() }}&text={{ $article->article_title ?? '' }}"
                   title="Share on Telegram"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-telegram-plane"></i>
                </a>
              </li>

              <li>
                <a class="custom-social-icon custom-social-threads"
                   href="https://www.threads.net/intent/post?text={{ $article->article_title ?? '' }} {{ url()->current() }}"
                   title="Share on Threads"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-threads"></i>
                </a>
              </li>
            </ul>
          </div>
      </div>
    </div>
  </div>
</section>

</div>

@endsection
