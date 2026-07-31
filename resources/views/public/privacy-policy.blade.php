@extends('public.layouts.base')
@section('title', 'Privacy Policy')

@section('content')
<div class="page">

<section class="breadcrumbs-custom bg-image" style="background-image: url({{ asset('images/bg-image-5.jpg') }});">
  <div class="container">
    <div class="breadcrumbs-custom__accent">
      <span class="breadcrumbs-custom__accent-line"></span>
      <span class="breadcrumbs-custom__accent-label">Legal</span>
    </div>
    <h2 class="breadcrumbs-custom__title">Privacy Policy</h2>
    <ul class="breadcrumbs-custom__path">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li class="active">Privacy Policy</li>
    </ul>
  </div>
</section>

<section class="bgt-privacy bgt-animate">
  <div class="container">
    <div class="bgt-privacy__layout">

      {{-- Sticky sidebar --}}
      <aside class="bgt-privacy__sidebar">
        <div class="bgt-privacy__sidebar-inner">
          <span class="bgt-privacy__sidebar-label">On This Page</span>
          <nav class="bgt-privacy__toc">
            <a class="bgt-privacy__toc-link active" href="#privacy-general">General Information</a>
            <a class="bgt-privacy__toc-link" href="#privacy-rights">Your Rights</a>
            <a class="bgt-privacy__toc-link" href="#privacy-management">Data Management</a>
            <a class="bgt-privacy__toc-link" href="#privacy-collection">Information We Collect</a>
            <a class="bgt-privacy__toc-link" href="#privacy-usage">How We Use It</a>
            <a class="bgt-privacy__toc-link" href="#privacy-sharing">Sharing Your Information</a>
          </nav>
          <div class="bgt-privacy__sidebar-contact">
            <p>Have questions about our policy?</p>
            <a class="bgt-btn bgt-btn--primary bgt-btn--sm" href="{{ route('contact_us') }}">Contact Us</a>
          </div>
        </div>
      </aside>

      {{-- Main content --}}
      <main class="bgt-privacy__content">
        <div class="bgt-privacy__intro">
          <span class="bgt-privacy__label">Legal</span>
          <h1 class="bgt-privacy__title">Privacy Policy</h1>
          <p class="bgt-privacy__date">Last updated: <time datetime="2024-01-01">January 2024</time></p>
        </div>

        <div id="privacy-general" class="bgt-privacy__section">
          <h2 class="bgt-privacy__section-title">
            <span class="bgt-privacy__section-icon"><i class="fa-solid fa-circle-info"></i></span>
            General Information
          </h2>
          <p>Welcome to our Privacy Policy page. When you use our web site services, you trust us with your information. This Privacy Policy is meant to help you understand what data we collect, why we collect it, and what we do with it. When you share information with us, we can make our services even better for you. For instance, we can show you more relevant search results and ads, help you connect with people or to make sharing with others quicker and easier. As you use our services, we want you to be clear how we're using information and the ways in which you can protect your privacy. This is important; we hope you will take time to read it carefully.</p>
        </div>

        <div id="privacy-rights" class="bgt-privacy__section">
          <h2 class="bgt-privacy__section-title">
            <span class="bgt-privacy__section-icon"><i class="fa-solid fa-scale-balanced"></i></span>
            Right to Access, Correct and Delete Data
          </h2>
          <p>Our customers have the right to access, correct and delete personal data relating to them, and to object to the processing of such data, by addressing a written request, at any time. The Company makes every effort to put in place suitable precautions to safeguard the security and privacy of personal data, and to prevent it from being altered, corrupted, destroyed or accessed by unauthorized third parties. However, the Company does not control each and every risk related to the use of the Internet, and therefore warns the Site users of the potential risks involved in the functioning and use of the Internet.</p>
        </div>

        <div id="privacy-management" class="bgt-privacy__section">
          <h2 class="bgt-privacy__section-title">
            <span class="bgt-privacy__section-icon"><i class="fa-solid fa-sliders"></i></span>
            Management of Personal Data
          </h2>
          <p>You can view or edit your personal data online for many of our services. You can also make choices about our collection and use of your data. How you can access or control your personal data will depend on which services you use. You can choose whether you wish to receive promotional communications from our web site by email, SMS, physical mail, and telephone. If you receive promotional email or SMS messages from us and would like to opt out, you can do so by following the directions in that message. These choices do not apply to mandatory service communications that are part of certain web site services.</p>
        </div>

        <div id="privacy-collection" class="bgt-privacy__section">
          <h2 class="bgt-privacy__section-title">
            <span class="bgt-privacy__section-icon"><i class="fa-solid fa-database"></i></span>
            Information We Collect
          </h2>
          <p>Our store collects data to operate effectively and provide you the best experiences with our services. You provide some of this data directly, such as when you create a personal account. We get some of it by recording how you interact with our services by, for example, using technologies like cookies, and receiving error reports or usage data from software running on your device. We also obtain data from third parties (including other companies). The data we collect depends on the services and features you use.</p>
        </div>

        <div id="privacy-usage" class="bgt-privacy__section">
          <h2 class="bgt-privacy__section-title">
            <span class="bgt-privacy__section-icon"><i class="fa-solid fa-chart-bar"></i></span>
            How We Use Your Information
          </h2>
          <p>Our web site uses the data we collect for three basic purposes: to operate our business and provide (including improving and personalizing) the services we offer, to send communications, including promotional communications, and to display advertising. In carrying out these purposes, we combine data we collect through the various web site services you use to give you a more seamless, consistent and personalized experience. However, to enhance privacy, we have built in technological and procedural safeguards designed to prevent certain data combinations.</p>
        </div>

        <div id="privacy-sharing" class="bgt-privacy__section">
          <h2 class="bgt-privacy__section-title">
            <span class="bgt-privacy__section-icon"><i class="fa-solid fa-share-nodes"></i></span>
            Sharing Your Information
          </h2>
          <p>We share your personal data with your consent or as necessary to complete any transaction or provide any service you have requested or authorized. For example, we share your content with third parties when you tell us to do so. We also share personal data among our controlled affiliates and subsidiaries. We also share personal data with vendors or agents working on our behalf for the purposes described in this statement. We may also disclose personal data as part of a corporate transaction such as a merger or sale of assets.</p>
        </div>

        <div class="bgt-privacy__contact-block">
          <i class="fa-solid fa-envelope bgt-privacy__contact-icon"></i>
          <div>
            <p class="bgt-privacy__contact-text">For privacy-related enquiries, please contact us at:</p>
            <a class="bgt-privacy__contact-link" href="mailto:privacy@bgtechnical.com">privacy@bgtechnical.com</a>
          </div>
        </div>
      </main>

    </div>
  </div>
</section>

<script>
(function(){
    var tocLinks = document.querySelectorAll('.bgt-privacy__toc-link');
    var sections = document.querySelectorAll('.bgt-privacy__section');
    if(!tocLinks.length || !sections.length) return;

    var observer = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
            if(entry.isIntersecting){
                tocLinks.forEach(function(l){ l.classList.remove('active'); });
                var active = document.querySelector('.bgt-privacy__toc-link[href="#' + entry.target.id + '"]');
                if(active) active.classList.add('active');
            }
        });
    }, { rootMargin: '-30% 0px -60% 0px' });

    sections.forEach(function(s){ observer.observe(s); });
})();
</script>

</div>
@endsection
