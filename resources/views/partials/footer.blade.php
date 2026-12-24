  <!-- ===== Footer Start ===== -->
  <footer class="footer">
    <div class="wrap">
      <div class="footer__top row d-flex gap-0 g-4">
        <div class="footer__brand col-12 col-md-6 col-lg-3">
          <a class="brand" href="{{ route('home') }}" aria-label="SaveHours home"><span class="brand__mark">@include('partials.logo-mark')</span>SaveHours</a>
          <p class="footer__about">SaveHours helps businesses save time and scale faster with custom AI agents and automation.</p>
          <div class="footer__social">
            <a href="https://www.linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="ic ic-ri-linkedin-fill"></i></a>
            <a href="https://x.com/" target="_blank" rel="noopener" aria-label="X (Twitter)"><i class="ic ic-ri-twitter-x-line"></i></a>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><i class="ic ic-ri-instagram-line"></i></a>
            <a href="https://www.youtube.com/" target="_blank" rel="noopener" aria-label="YouTube"><i class="ic ic-ri-youtube-fill"></i></a>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <h2 class="footer__title">Company</h2>
          <ul class="footer__links"><li><a href="{{ route('about') }}">About</a></li><li><a href="{{ route('how-it-works') }}">How It Works</a></li><li><a href="{{ route('integrations') }}">Integrations</a></li><li><a href="{{ route('faq') }}">FAQs</a></li><li><a href="{{ route('careers.index') }}">Careers</a></li><li><a href="{{ route('contact') }}">Contact</a></li></ul>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <h2 class="footer__title">Services</h2>
          <ul class="footer__links"><li><a href="{{ route('services.ai-automation') }}">AI &amp; Automation</a></li><li><a href="{{ route('services.software-development') }}">Software Development</a></li><li><a href="{{ route('services.cybersecurity') }}">Cybersecurity</a></li><li><a href="{{ route('services.crm-erp-solutions') }}">CRM &amp; ERP Solutions</a></li></ul>
        </div>
        <div class="footer__news col-12 col-md-6 col-lg-3">
          <h2 class="footer__title">Newsletter</h2>
          <p>Get weekly AI automation tips.</p>
          <form class="footer__form" action="{{ route('enquiries.store') }}" method="post" data-ajax novalidate>
            @include('partials.form-guard')
            <input type="hidden" name="form_name" value="Newsletter">
            <label class="visually-hidden" for="newsEmail">Email address</label>
            <input type="email" id="newsEmail" name="email" placeholder="Your email address" required>
            <button type="submit" aria-label="Subscribe"><i class="ic ic-arrow-right-linear"></i></button>
          </form>
          <p class="footer__msg" data-form-msg aria-live="polite"></p>
        </div>
      </div>
      <div class="footer__word" aria-hidden="true">SaveHours</div>
      <div class="footer__bottom">
        <span>© {{ date('Y') }} SaveHours. All rights reserved.</span>
        <nav aria-label="Legal"><a href="{{ route('privacy') }}">Privacy Policy</a><a href="{{ route('terms') }}">Terms</a></nav>
      </div>
    </div>
  </footer>
  <!-- ===== Footer End ===== -->
