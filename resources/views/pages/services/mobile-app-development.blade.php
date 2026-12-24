@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">APPS</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('services.index') }}">Services</a></li><li aria-current="page">Mobile App Development</li></ol>
          <h1 class="reveal d-1">Mobile App <span class="serif scribble">Development<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">User-friendly mobile applications built around your customers, your team and your business goals.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="{{ route('contact') }}">Let's Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="{{ route('services.index') }}">Explore Services<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/service-profile-6.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/service-profile-1.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/service-profile-2.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"></span><span><span class="stars" aria-hidden="true">✦</span> <b>UK-based</b> · Built around your business</span></div>

        </div>
        <div class="pbv pbv--pipe reveal d-2" aria-hidden="true">
          <span class="pipe__line"><i></i></span>
          <div class="pipe__node"><span class="pipe__ico"><i class="ic ic-document-text-linear"></i></span><span><small>Input</small><b>App idea</b></span><em>01</em></div>
          <div class="pipe__node pipe__node--ai"><span class="pipe__ico"><i class="ic ic-phone-calling-linear"></i></span><span><small>Solution</small><b>App screens designed</b></span><em>02</em></div>
          <div class="pipe__outs">
            <span><i class="ic ic-check-circle-bold"></i>App screens designed</span>
            <span><i class="ic ic-check-circle-bold"></i>Features tested</span>
            <span><i class="ic ic-check-circle-bold"></i>Release prepared</span>
          </div>
          <div class="pipe__runs"><b>03</b>example outcomes<small>Illustration</small></div>
        </div>
      </div>
    </section>    <!-- ===== Page Banner Section End ===== -->

    <!-- ===== Service Details Section Start ===== -->
    <section class="sec">
      <div class="wrap sd">
        <aside class="sd__side" aria-label="Service sidebar">
          <div class="side-box">
            <h2>All Services</h2>
            <ul class="side-nav">
              <li><a href="{{ route('services.ai-automation') }}">AI &amp; Automation</a></li>
              <li><a href="{{ route('services.workflow-automation') }}">Workflow Automation</a></li>
              <li><a href="{{ route('services.ai-chat-voice-agents') }}">AI Chat &amp; Voice Agents</a></li>
              <li><a href="{{ route('services.software-development') }}">Software Development</a></li>
              <li><a href="{{ route('services.web-design-development') }}">Web Design &amp; Development</a></li>
              <li><a href="{{ route('services.mobile-app-development') }}" aria-current="page">Mobile App Development</a></li>
              <li><a href="{{ route('services.cybersecurity') }}">Cybersecurity</a></li>
              <li><a href="{{ route('services.crm-erp-solutions') }}">CRM &amp; ERP Solutions</a></li>
              <li><a href="{{ route('services.api-system-integration') }}">API &amp; System Integration</a></li>
            </ul>
          </div>
          <div class="side-help">
            <h2>Need help?</h2>
            <p>Tell us what you need. We’ll help you find a practical solution.</p>
            <ul>
              <li><a href="tel:+447985712766"><i class="ic ic-phone-bold" aria-hidden="true"></i>+44 (7985) 712766</a></li>
              <li><a href="mailto:contact@savehours.co.uk"><i class="ic ic-letter-linear" aria-hidden="true"></i>contact@savehours.co.uk</a></li>
            </ul>
            <a class="btn-x" href="{{ route('contact') }}">Let's Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
          </div>
          <a class="side-file" href="{{ route('services.index') }}">
            <span class="side-file__ico" aria-hidden="true">9</span>
            <span><b>View All Services</b><span>Explore our solutions</span></span>
            <i class="ic ic-arrow-right-linear" aria-hidden="true"></i>
          </a>
        </aside>

        <div class="sd__main">
          <div class="wdiag reveal" role="img" aria-label="Mobile App Development example: App idea, User requirements, Business systems → App screens designed, Features tested, Release prepared">
            <div class="wdiag__col wdiag__col--in">
              <span class="wdiag__node"><i class="ic ic-document-text-linear" aria-hidden="true"></i>App idea</span>
              <span class="wdiag__node"><i class="ic ic-letter-linear" aria-hidden="true"></i>User requirements</span>
              <span class="wdiag__node"><i class="ic ic-database-linear" aria-hidden="true"></i>Business systems</span>
            </div>
            <div class="wdiag__hub"><span><i class="ic ic-phone-calling-linear" aria-hidden="true"></i>SaveHours<br>Solution</span></div>
            <div class="wdiag__col wdiag__col--out">
              <span class="wdiag__node"><i class="ic ic-check-circle-linear" aria-hidden="true"></i>App screens designed<small>✓</small></span>
              <span class="wdiag__node"><i class="ic ic-database-linear" aria-hidden="true"></i>Features tested<small>✓</small></span>
              <span class="wdiag__node"><i class="ic ic-bell-linear" aria-hidden="true"></i>Release prepared<small>✓</small></span>
            </div>
          </div>

          <div class="reveal">
            <span class="eyebrow"><i class="ic ic-routing-2-linear" aria-hidden="true"></i>Overview</span>
            <h2>Take your ideas <span class="serif">anywhere</span></h2>
            <p class="lead-text">We develop mobile applications for everyday business needs, from booking and customer services to staff tools and digital products. We plan the experience, connect the necessary systems and test across supported devices.</p>
          </div>

          <div class="reveal">
            <h2>What we provide</h2>
            <ul class="checklist">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>iOS and Android applications<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Cross-platform development<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Booking and service apps<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Customer and staff applications<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Notifications and integrations<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>App updates and maintenance<span class="auto-switch" aria-hidden="true">Yes</span></li>
            </ul>
          </div>

          <div class="reveal">
            <h2>How it works</h2>
            <ol class="arrows">
              <li><span>STEP 01</span>Explore your idea</li>
              <li><span>STEP 02</span>Design app screens</li>
              <li><span>STEP 03</span>Develop and test</li>
              <li><span>STEP 04</span>Prepare for release</li>
            </ol>
          </div>

          <div class="reveal">
            <h2>Key benefits</h2>
            <div class="benefits">
              <div class="benefit"><span class="ico"><i class="ic ic-stopwatch-linear" aria-hidden="true"></i></span><b class="benefit__num">Mobile</b><h3>Access anywhere</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-bolt-bold" aria-hidden="true"></i></span><b class="benefit__num">Simple</b><h3>Easy experience</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i></span><b class="benefit__num">Linked</b><h3>Business data</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><b class="benefit__num">Adapt</b><h3>Future features</h3></div>
            </div>
          </div>

          <div class="reveal">
            <h2>Tools &amp; technologies</h2>
            <ul class="tools">
              <li><i class="ic ic-cpu-linear" aria-hidden="true"></i>iOS</li>
              <li><i class="ic ic-code-square-linear" aria-hidden="true"></i>Android</li>
              <li><i class="ic ic-database-linear" aria-hidden="true"></i>React Native</li>
              <li><i class="ic ic-global-linear" aria-hidden="true"></i>Flutter</li>
              <li><i class="ic ic-document-text-linear" aria-hidden="true"></i>Databases</li>
              <li><i class="ic ic-plug-circle-linear" aria-hidden="true"></i>APIs</li>
            </ul>
          </div>

          <div class="reveal">
            <h2>What we aim to achieve</h2>
            <div class="results">
              <div><b>Access</b>On the go</div>
              <div><b>Service</b>Closer to customers</div>
              <div><b>Time</b>Less manual admin</div>
            </div>
          </div>

          <div class="reveal">
            <h2>Service FAQ</h2>
            <div class="faq faq--cards mt-4">
              <details class="faq__item" open><summary><span class="faq__num">01</span><span class="faq__q">Can you build for iPhone and Android?</span></summary><p>Yes. We can assess whether a cross-platform or native approach best fits your needs.</p></details>
              <details class="faq__item"><summary><span class="faq__num">02</span><span class="faq__q">Can the app connect to my website or CRM?</span></summary><p>Yes, where suitable APIs and authorised access are available.</p></details>
              <details class="faq__item"><summary><span class="faq__num">03</span><span class="faq__q">Will you publish the app?</span></summary><p>We can help prepare and submit it. App store approval is subject to platform review.</p></details>
              <details class="faq__item"><summary><span class="faq__num">04</span><span class="faq__q">Can I add features later?</span></summary><p>Yes. We plan the architecture with future changes in mind.</p></details>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Service Details Section End ===== -->

    <!-- ===== Related Services Section Start ===== -->
    <section class="sec sec--surface">
      <div class="wrap">
        <div class="sec-head reveal">
          <div>
            <span class="eyebrow"><i class="ic ic-widget-4-linear" aria-hidden="true"></i>Related Services</span>
            <h2>Pairs well with <span class="serif">Mobile App Development</span></h2><span class="head-note" aria-hidden="true">better together<svg viewBox="0 0 60 40"><path d="M4 6 C 24 6, 42 14, 52 32"/><path d="M42 29 L52 33 L55 22"/></svg></span>
          </div>
        </div>
        <div class="rel">
          <a class="rel__card reveal" href="{{ route('services.software-development') }}"><span class="ico"><i class="ic ic-code-square-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>Software Development</h3><p>Custom software for your business.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Prototype ready<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Features tested<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          <a class="rel__card reveal d-1" href="{{ route('services.web-design-development') }}"><span class="ico"><i class="ic ic-global-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>Web Design &amp; Development</h3><p>Modern, professional websites.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Design approved<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Pages developed<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          <a class="rel__card reveal d-2" href="{{ route('services.api-system-integration') }}"><span class="ico"><i class="ic ic-plug-circle-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>API &amp; System Integration</h3><p>Connect your business systems.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Data validated<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Record synchronised<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
        </div>
      </div>
    </section>
    <!-- ===== Related Services Section End ===== -->

    <!-- ===== CTA Section Start ===== -->
    <section class="sec">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">APPS</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>Let’s talk about your project</span>
            <h2>Ready to discuss mobile app development?</h2>
            <p>Tell us what you need and we’ll help you plan the right solution.</p>
            <div class="cta2__actions">
              <a class="btn-x btn-x--accent" href="{{ route('contact') }}">Let's Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
              <a class="cta2__link" href="tel:+447985712766"><i class="ic ic-phone-bold" aria-hidden="true"></i>+44 (7985) 712766</a>
            </div>
            <ul class="cta2__perks">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Initial consultation</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>No commitment</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Practical advice</li>
            </ul>
          </div>
          <div class="cta2__side">
            <div class="cta2__chat" aria-hidden="true">
              <div class="cta2__chat-head"><span class="person__av av-b">SH</span><span><b>SaveHours · Project team</b><span class="cta2__online"><span class="dot"></span>Example conversation</span></span></div>
              <p class="cta2__msg">Hi! What would you like to improve in your business?</p>
              <p class="cta2__msg cta2__msg--me">iOS and Android applications.</p>
              <p class="cta2__msg">Let’s discuss your goals and the best way forward.</p>
              <span class="cta2__typing"><i></i><i></i><i></i></span>
            </div>
            <a class="spin-badge cta2__badge" href="{{ route('contact') }}" aria-label="Get in touch">
              <svg viewBox="0 0 128 128" aria-hidden="true"><defs><path id="ctaBadge" d="M64,64 m-48,0 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/></defs><text><textPath href="#ctaBadge">LET’S CONNECT • LET’S CONNECT • </textPath></text></svg>
              <i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== CTA Section End ===== -->
    <!-- ===== Big Marquee Start ===== -->
    <a class="big-marquee" href="{{ route('contact') }}" aria-label="Contact SaveHours">
      <span class="marquee" aria-hidden="true">
        <span class="marquee__track"><span>Let's save you time</span><i class="ic ic-star-shine-bold"></i><span>Get in touch</span><i class="ic ic-star-shine-bold"></i></span>
        <span class="marquee__track"><span>Let's save you time</span><i class="ic ic-star-shine-bold"></i><span>Get in touch</span><i class="ic ic-star-shine-bold"></i></span>
      </span>
    </a>
    <!-- ===== Big Marquee End ===== -->
  </main>
@endsection
