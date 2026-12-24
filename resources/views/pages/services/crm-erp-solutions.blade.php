@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">ERP</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('services.index') }}">Services</a></li><li aria-current="page">CRM &amp; ERP Solutions</li></ol>
          <h1 class="reveal d-1">CRM &amp; <span class="serif scribble">ERP Solutions<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Bring customer relationships, sales and everyday operations together in one connected system.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="{{ route('contact') }}">Let's Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="{{ route('services.index') }}">Explore Services<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/service-profile-2.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/service-profile-3.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/service-profile-4.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"></span><span><span class="stars" aria-hidden="true">✦</span> <b>UK-based</b> · Built around your business</span></div>

        </div>
        <div class="pbv pbv--pipe reveal d-2" aria-hidden="true">
          <span class="pipe__line"><i></i></span>
          <div class="pipe__node"><span class="pipe__ico"><i class="ic ic-document-text-linear"></i></span><span><small>Input</small><b>Customer enquiry</b></span><em>01</em></div>
          <div class="pipe__node pipe__node--ai"><span class="pipe__ico"><i class="ic ic-users-group-rounded-linear"></i></span><span><small>Solution</small><b>Customer updated</b></span><em>02</em></div>
          <div class="pipe__outs">
            <span><i class="ic ic-check-circle-bold"></i>Customer updated</span>
            <span><i class="ic ic-check-circle-bold"></i>Order recorded</span>
            <span><i class="ic ic-check-circle-bold"></i>Dashboard updated</span>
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
              <li><a href="{{ route('services.mobile-app-development') }}">Mobile App Development</a></li>
              <li><a href="{{ route('services.cybersecurity') }}">Cybersecurity</a></li>
              <li><a href="{{ route('services.crm-erp-solutions') }}" aria-current="page">CRM &amp; ERP Solutions</a></li>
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
          <div class="wdiag reveal" role="img" aria-label="CRM &amp; ERP Solutions example: Customer enquiry, Sales order, Stock movement → Customer updated, Order recorded, Dashboard updated">
            <div class="wdiag__col wdiag__col--in">
              <span class="wdiag__node"><i class="ic ic-document-text-linear" aria-hidden="true"></i>Customer enquiry</span>
              <span class="wdiag__node"><i class="ic ic-letter-linear" aria-hidden="true"></i>Sales order</span>
              <span class="wdiag__node"><i class="ic ic-database-linear" aria-hidden="true"></i>Stock movement</span>
            </div>
            <div class="wdiag__hub"><span><i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i>SaveHours<br>Solution</span></div>
            <div class="wdiag__col wdiag__col--out">
              <span class="wdiag__node"><i class="ic ic-check-circle-linear" aria-hidden="true"></i>Customer updated<small>✓</small></span>
              <span class="wdiag__node"><i class="ic ic-database-linear" aria-hidden="true"></i>Order recorded<small>✓</small></span>
              <span class="wdiag__node"><i class="ic ic-bell-linear" aria-hidden="true"></i>Dashboard updated<small>✓</small></span>
            </div>
          </div>

          <div class="reveal">
            <span class="eyebrow"><i class="ic ic-routing-2-linear" aria-hidden="true"></i>Overview</span>
            <h2>One place for <span class="serif">your business</span></h2>
            <p class="lead-text">We help businesses set up and customise CRM and ERP systems that bring customer records, sales, stock, projects and accounts together. We tailor the modules and workflows to how your organisation operates.</p>
          </div>

          <div class="reveal">
            <h2>What we provide</h2>
            <ul class="checklist">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>CRM implementation<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>ERP setup and customisation<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Sales and lead management<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Stock and order management<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Accounting workflow setup<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Reporting and dashboards<span class="auto-switch" aria-hidden="true">Yes</span></li>
            </ul>
          </div>

          <div class="reveal">
            <h2>How it works</h2>
            <ol class="arrows">
              <li><span>STEP 01</span>Review business needs</li>
              <li><span>STEP 02</span>Configure your modules</li>
              <li><span>STEP 03</span>Migrate and test</li>
              <li><span>STEP 04</span>Train and support</li>
            </ol>
          </div>

          <div class="reveal">
            <h2>Key benefits</h2>
            <div class="benefits">
              <div class="benefit"><span class="ico"><i class="ic ic-stopwatch-linear" aria-hidden="true"></i></span><b class="benefit__num">One</b><h3>Connected system</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-bolt-bold" aria-hidden="true"></i></span><b class="benefit__num">Clear</b><h3>Customer records</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i></span><b class="benefit__num">Smart</b><h3>Business reporting</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><b class="benefit__num">Simple</b><h3>Daily operations</h3></div>
            </div>
          </div>

          <div class="reveal">
            <h2>Tools &amp; technologies</h2>
            <ul class="tools">
              <li><i class="ic ic-cpu-linear" aria-hidden="true"></i>ERPNext</li>
              <li><i class="ic ic-code-square-linear" aria-hidden="true"></i>CRM</li>
              <li><i class="ic ic-database-linear" aria-hidden="true"></i>Inventory</li>
              <li><i class="ic ic-global-linear" aria-hidden="true"></i>Accounting</li>
              <li><i class="ic ic-document-text-linear" aria-hidden="true"></i>Projects</li>
              <li><i class="ic ic-plug-circle-linear" aria-hidden="true"></i>Reports</li>
            </ul>
          </div>

          <div class="reveal">
            <h2>What we aim to achieve</h2>
            <div class="results">
              <div><b>Clarity</b>Connected records</div>
              <div><b>Time</b>Less duplicated work</div>
              <div><b>Clarity</b>Better overview</div>
            </div>
          </div>

          <div class="reveal">
            <h2>Service FAQ</h2>
            <div class="faq faq--cards mt-4">
              <details class="faq__item" open><summary><span class="faq__num">01</span><span class="faq__q">What is the difference between CRM and ERP?</span></summary><p>CRM manages customer relationships and sales. ERP connects wider operations such as finance, inventory and projects.</p></details>
              <details class="faq__item"><summary><span class="faq__num">02</span><span class="faq__q">Can you set up ERPNext?</span></summary><p>Yes, we can discuss installation, configuration and the modules your business needs.</p></details>
              <details class="faq__item"><summary><span class="faq__num">03</span><span class="faq__q">Can I move my existing data?</span></summary><p>We can assess the formats, clean the data and plan a controlled migration.</p></details>
              <details class="faq__item"><summary><span class="faq__num">04</span><span class="faq__q">Will I need every module?</span></summary><p>No. We recommend starting with the modules you need and adding more over time.</p></details>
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
            <h2>Pairs well with <span class="serif">CRM &amp; ERP Solutions</span></h2><span class="head-note" aria-hidden="true">better together<svg viewBox="0 0 60 40"><path d="M4 6 C 24 6, 42 14, 52 32"/><path d="M42 29 L52 33 L55 22"/></svg></span>
          </div>
        </div>
        <div class="rel">
          <a class="rel__card reveal" href="{{ route('services.workflow-automation') }}"><span class="ico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>Workflow Automation</h3><p>Connect apps and automate tasks.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Record created<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Reminder sent<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          <a class="rel__card reveal d-1" href="{{ route('services.cybersecurity') }}"><span class="ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>Cybersecurity</h3><p>Protect your business and data.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Risks identified<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Controls reviewed<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          <a class="rel__card reveal d-2" href="{{ route('services.api-system-integration') }}"><span class="ico"><i class="ic ic-plug-circle-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>API &amp; System Integration</h3><p>Connect your business systems.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Data validated<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Record synchronised<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
        </div>
      </div>
    </section>
    <!-- ===== Related Services Section End ===== -->

    <!-- ===== CTA Section Start ===== -->
    <section class="sec">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">ERP</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>Let’s talk about your project</span>
            <h2>Ready to discuss crm &amp; erp solutions?</h2>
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
              <p class="cta2__msg cta2__msg--me">Manage customers and operations.</p>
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
