@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">CHAT</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('services.index') }}">Services</a></li><li aria-current="page">AI Chat &amp; Voice Agents</li></ol>
          <h1 class="reveal d-1">AI Chat &amp; <span class="serif scribble">Voice Agents<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Give customers helpful answers by chat or phone, even when your team is busy.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="{{ route('contact') }}">Let's Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="{{ route('services.index') }}">Explore Services<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/service-profile-3.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/service-profile-4.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/service-profile-5.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"></span><span><span class="stars" aria-hidden="true">✦</span> <b>UK-based</b> · Built around your business</span></div>

        </div>
        <div class="pbv pbv--pipe reveal d-2" aria-hidden="true">
          <span class="pipe__line"><i></i></span>
          <div class="pipe__node"><span class="pipe__ico"><i class="ic ic-document-text-linear"></i></span><span><small>Input</small><b>Website message</b></span><em>01</em></div>
          <div class="pipe__node pipe__node--ai"><span class="pipe__ico"><i class="ic ic-chat-round-dots-linear"></i></span><span><small>Solution</small><b>Question answered</b></span><em>02</em></div>
          <div class="pipe__outs">
            <span><i class="ic ic-check-circle-bold"></i>Question answered</span>
            <span><i class="ic ic-check-circle-bold"></i>Booking requested</span>
            <span><i class="ic ic-check-circle-bold"></i>Enquiry recorded</span>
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
              <li><a href="{{ route('services.ai-chat-voice-agents') }}" aria-current="page">AI Chat &amp; Voice Agents</a></li>
              <li><a href="{{ route('services.software-development') }}">Software Development</a></li>
              <li><a href="{{ route('services.web-design-development') }}">Web Design &amp; Development</a></li>
              <li><a href="{{ route('services.mobile-app-development') }}">Mobile App Development</a></li>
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
          <div class="wdiag reveal" role="img" aria-label="AI Chat &amp; Voice Agents example: Website message, Incoming call, Booking request → Question answered, Booking requested, Enquiry recorded">
            <div class="wdiag__col wdiag__col--in">
              <span class="wdiag__node"><i class="ic ic-document-text-linear" aria-hidden="true"></i>Website message</span>
              <span class="wdiag__node"><i class="ic ic-letter-linear" aria-hidden="true"></i>Incoming call</span>
              <span class="wdiag__node"><i class="ic ic-database-linear" aria-hidden="true"></i>Booking request</span>
            </div>
            <div class="wdiag__hub"><span><i class="ic ic-chat-round-dots-linear" aria-hidden="true"></i>SaveHours<br>Solution</span></div>
            <div class="wdiag__col wdiag__col--out">
              <span class="wdiag__node"><i class="ic ic-check-circle-linear" aria-hidden="true"></i>Question answered<small>✓</small></span>
              <span class="wdiag__node"><i class="ic ic-database-linear" aria-hidden="true"></i>Booking requested<small>✓</small></span>
              <span class="wdiag__node"><i class="ic ic-bell-linear" aria-hidden="true"></i>Enquiry recorded<small>✓</small></span>
            </div>
          </div>

          <div class="reveal">
            <span class="eyebrow"><i class="ic ic-routing-2-linear" aria-hidden="true"></i>Overview</span>
            <h2>Better conversations, <span class="serif">less waiting</span></h2>
            <p class="lead-text">We create website chatbots and AI voice assistants that answer common questions, capture enquiries and help with bookings. They use your business information and pass more complex requests to your team.</p>
          </div>

          <div class="reveal">
            <h2>What we provide</h2>
            <ul class="checklist">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Website chat assistants<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>AI phone receptionists<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Customer question handling<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Appointment and booking support<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Lead and enquiry capture<span class="auto-switch" aria-hidden="true">Yes</span></li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Human handover and summaries<span class="auto-switch" aria-hidden="true">Yes</span></li>
            </ul>
          </div>

          <div class="reveal">
            <h2>How it works</h2>
            <ol class="arrows">
              <li><span>STEP 01</span>Define conversations</li>
              <li><span>STEP 02</span>Add business knowledge</li>
              <li><span>STEP 03</span>Connect chat and phone</li>
              <li><span>STEP 04</span>Test and launch</li>
            </ol>
          </div>

          <div class="reveal">
            <h2>Key benefits</h2>
            <div class="benefits">
              <div class="benefit"><span class="ico"><i class="ic ic-stopwatch-linear" aria-hidden="true"></i></span><b class="benefit__num">Fast</b><h3>Routine responses</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-bolt-bold" aria-hidden="true"></i></span><b class="benefit__num">More</b><h3>Enquiry coverage</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i></span><b class="benefit__num">Clear</b><h3>Call summaries</h3></div>
              <div class="benefit"><span class="ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><b class="benefit__num">Human</b><h3>Escalation options</h3></div>
            </div>
          </div>

          <div class="reveal">
            <h2>Tools &amp; technologies</h2>
            <ul class="tools">
              <li><i class="ic ic-cpu-linear" aria-hidden="true"></i>Website chat</li>
              <li><i class="ic ic-code-square-linear" aria-hidden="true"></i>Voice platforms</li>
              <li><i class="ic ic-database-linear" aria-hidden="true"></i>CRM</li>
              <li><i class="ic ic-global-linear" aria-hidden="true"></i>Calendar</li>
              <li><i class="ic ic-document-text-linear" aria-hidden="true"></i>Knowledge base</li>
              <li><i class="ic ic-plug-circle-linear" aria-hidden="true"></i>APIs</li>
            </ul>
          </div>

          <div class="reveal">
            <h2>What we aim to achieve</h2>
            <div class="results">
              <div><b>Support</b>Less waiting</div>
              <div><b>Time</b>Fewer routine calls</div>
              <div><b>Access</b>More ways to connect</div>
            </div>
          </div>

          <div class="reveal">
            <h2>Service FAQ</h2>
            <div class="faq faq--cards mt-4">
              <details class="faq__item" open><summary><span class="faq__num">01</span><span class="faq__q">Can it answer calls as well as chats?</span></summary><p>Yes, we can design both capabilities depending on the channels and phone systems you use.</p></details>
              <details class="faq__item"><summary><span class="faq__num">02</span><span class="faq__q">Can I control what it says?</span></summary><p>Yes. We agree the information, limits and handover rules before launch.</p></details>
              <details class="faq__item"><summary><span class="faq__num">03</span><span class="faq__q">Can it make bookings?</span></summary><p>It can request or confirm bookings when connected to a suitable calendar or booking system.</p></details>
              <details class="faq__item"><summary><span class="faq__num">04</span><span class="faq__q">What about sensitive enquiries?</span></summary><p>We design escalation and data handling rules appropriate to your business.</p></details>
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
            <h2>Pairs well with <span class="serif">AI Chat &amp; Voice Agents</span></h2><span class="head-note" aria-hidden="true">better together<svg viewBox="0 0 60 40"><path d="M4 6 C 24 6, 42 14, 52 32"/><path d="M42 29 L52 33 L55 22"/></svg></span>
          </div>
        </div>
        <div class="rel">
          <a class="rel__card reveal" href="{{ route('services.ai-automation') }}"><span class="ico"><i class="ic ic-cpu-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>AI &amp; Automation</h3><p>Make everyday work smarter.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Request understood<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Task completed<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          <a class="rel__card reveal d-1" href="{{ route('services.web-design-development') }}"><span class="ico"><i class="ic ic-global-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>Web Design &amp; Development</h3><p>Modern, professional websites.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Design approved<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Pages developed<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          <a class="rel__card reveal d-2" href="{{ route('services.crm-erp-solutions') }}"><span class="ico"><i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i></span><span class="rel__badge">Example</span><h3>CRM &amp; ERP Solutions</h3><p>Manage customers and operations.</p><ul class="svc9__ui" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Customer updated<b>01</b></li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Order recorded<b>02</b></li></ul><span class="link-x">Learn More <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
        </div>
      </div>
    </section>
    <!-- ===== Related Services Section End ===== -->

    <!-- ===== CTA Section Start ===== -->
    <section class="sec">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">CHAT</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>Let’s talk about your project</span>
            <h2>Ready to discuss ai chat &amp; voice agents?</h2>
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
              <p class="cta2__msg cta2__msg--me">Automate enquiries and calls.</p>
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
