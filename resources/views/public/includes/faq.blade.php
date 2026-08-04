@php
    $faqCategories = $faqCategories ?? collect();
    $faqTitleNavy = $faqTitleNavy ?? 'Frequently Asked';
    $faqTitleOrange = $faqTitleOrange ?? 'Questions';
    $faqLabel = $faqLabel ?? 'Get Informed';
@endphp

@if($faqCategories instanceof \Illuminate\Support\Collection && $faqCategories->isNotEmpty())
<section class="bgt-faq bgt-animate" data-bgt-animate>
  <div class="container">
    <div class="bgt-faq__header">
      <span class="bgt-faq__label">{{ $faqLabel }}</span>
      <h2 class="bgt-faq__title">
        <span class="bgt-faq__title--navy">{{ $faqTitleNavy }}</span>
        <span class="bgt-faq__title--orange">{{ $faqTitleOrange }}</span>
      </h2>
    </div>
    <div class="bgt-faq__content">
      @foreach($faqCategories as $faqCategory)
        @if($faqCategory->questions->isNotEmpty())
          <div class="bgt-faq__group">
            @if($faqCategories->count() > 1)
            <h3 class="bgt-faq__group-title">{{ $faqCategory->name }}</h3>
            @endif
            @foreach($faqCategory->questions as $faq)
            <div class="bgt-faq__item">
              <button class="bgt-faq__question" type="button" aria-expanded="false">
                <span class="bgt-faq__question-text">{{ $faq->question }}</span>
                <span class="bgt-faq__icon"><i class="fa-solid fa-plus"></i></span>
              </button>
              <div class="bgt-faq__answer">
                <p>{{ $faq->answer }}</p>
              </div>
            </div>
            @endforeach
          </div>
        @endif
      @endforeach
    </div>
  </div>
</section>

<script>
(function() {
    if (window.__bgtFaqInit) { return; }
    window.__bgtFaqInit = true;

    document.querySelectorAll('.bgt-faq__question').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var item = this.parentElement;
            var isOpen = this.getAttribute('aria-expanded') === 'true';
            var answer = item.querySelector('.bgt-faq__answer');

            if (isOpen) {
                item.classList.remove('bgt-faq__item--open');
                this.setAttribute('aria-expanded', 'false');
                if (answer) { answer.style.maxHeight = null; }
            } else {
                item.classList.add('bgt-faq__item--open');
                this.setAttribute('aria-expanded', 'true');
                if (answer) { answer.style.maxHeight = answer.scrollHeight + 'px'; }
            }
        });
    });
})();
</script>
@endif
