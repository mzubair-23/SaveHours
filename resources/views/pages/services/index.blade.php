@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2 pb2--svc">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">SERVICES</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Our Services</li></ol>
          <h1 class="reveal d-1">Technology that <span class="serif scribble">saves time<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span> while you sleep</h1>
          <p class="pb2__lead reveal d-2">From AI and automation to software, websites, mobile apps and cybersecurity, we build practical solutions that save you time and help your business grow.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="#services">Explore Services<span class="btn-x__icon"><i class="ic ic-arrow-down-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="{{ route('contact') }}">Let's Connect<span class="btn-x__icon"><i class="ic ic-calendar-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="svjump reveal d-3">
            <span>Jump to:</span>
            <a href="#services" data-svc-jump="1"><i class="ic ic-cpu-linear" aria-hidden="true"></i>AI &amp; Automation</a>
            <a href="#services" data-svc-jump="2"><i class="ic ic-routing-2-linear" aria-hidden="true"></i>Workflows</a>
            <a href="#services" data-svc-jump="3"><i class="ic ic-chat-round-dots-linear" aria-hidden="true"></i>Chat &amp; Voice</a>
            <a href="#services" data-svc-jump="4"><i class="ic ic-code-square-linear" aria-hidden="true"></i>Software</a>
            <a class="svjump__more" href="#services">+5 more</a>
          </div>
          <ul class="svstats reveal d-3">
            <li><b>9</b>technology services</li>
            <li><b>UK</b>based company</li>
            <li><b>1</b>clear goal: save time</li>
          </ul>
        </div>
        <div class="pbv pbv--svcol reveal d-2" aria-hidden="true">
          <div class="svcol__card svcol__card--agent">
            <div class="svcol__head"><span class="svcol__ico"><i class="ic ic-cpu-linear"></i></span><b>AI Agent</b><em><span class="dot"></span>Example</em></div>
            <div class="svcol__log">
              <ul>
                <li><i class="ic ic-check-circle-bold"></i>Lead qualified<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>Meeting booked<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>CRM note written<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>Invoice matched<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>Ticket closed<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>Lead qualified<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>Meeting booked<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>CRM note written<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>Invoice matched<b>Done</b></li>
                <li><i class="ic ic-check-circle-bold"></i>Ticket closed<b>Done</b></li>
              </ul>
            </div>
            <div class="svcol__stat"><b>5</b>example tasks</div>
          </div>
          <div class="svcol__card svcol__card--voice">
            <div class="svcol__head"><span class="svcol__ico"><i class="ic ic-microphone-3-linear"></i></span><b>Voice agent</b><em>Demo</em></div>
            <div class="svcol__wave"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
            <small>Booking a table for 4…</small>
            <span class="svcol__done"><i class="ic ic-check-circle-bold"></i>Booked · Sat 8:00 pm</span>
          </div>
          <div class="svcol__card svcol__card--chat">
            <div class="svcol__head"><span class="svcol__ico"><i class="ic ic-chat-round-dots-linear"></i></span><b>Chatbot</b></div>
            <p class="svcol__msg svcol__msg--me">Do you deliver across the UK?</p>
            <p class="svcol__msg">Yes! We deliver across the UK.</p>
            <span class="svcol__typing"><i></i><i></i><i></i></span>
          </div>
          <div class="svcol__card svcol__card--flow">
            <span class="svcol__node"><i class="ic ic-document-text-linear"></i>Form</span>
            <span class="svcol__pipe"></span>
            <span class="svcol__node svcol__node--ai"><i class="ic ic-cpu-linear"></i>AI</span>
            <span class="svcol__pipe"></span>
            <span class="svcol__node"><i class="ic ic-users-group-two-rounded-linear"></i>CRM</span>
            <em><i class="ic ic-check-circle-bold"></i>Synced</em>
          </div>
          <span class="svcol__badge"><svg viewBox="0 0 120 120"><defs><path id="svcRing" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs><text><textPath href="#svcRing">BUILT • RUN • IMPROVED • BY US • </textPath></text></svg><b>9</b><small>services</small></span>
        </div>
      </div>
    </section>
    <!-- ===== Page Banner Section End ===== -->

    <!-- ===== Services Index Section Start ===== -->
    <section class="sec" id="services">
      <div class="wrap">
        <div class="sec-head">
          <div class="reveal">
            <span class="eyebrow">What we do</span>
            <h2>Nine services, one goal: <span class="serif">more time for you</span><span class="head-note" aria-hidden="true">hover to preview<svg viewBox="0 0 60 40"><path d="M4 6 C 24 6, 42 14, 52 32"/><path d="M42 29 L52 33 L55 22"/></svg></span></h2>
          </div>
          <p class="reveal d-1">Choose the service you need or combine several. We build around your requirements, with practical technology and ongoing support options.</p>
        </div>

        <div class="sindex" data-svc-index>
          <div class="sindex__list">
            <a class="sindex__row is-active" href="{{ route('services.ai-automation') }}" data-svc="1"><span class="sindex__num">01</span><span class="sindex__name"><b>AI &amp; Automation</b><small>Make everyday work smarter.</small></span><span class="sindex__tags"><i>AI</i><i>Automation</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.workflow-automation') }}" data-svc="2"><span class="sindex__num">02</span><span class="sindex__name"><b>Workflow Automation</b><small>Connect apps and automate tasks.</small></span><span class="sindex__tags"><i>Apps</i><i>Tasks</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.ai-chat-voice-agents') }}" data-svc="3"><span class="sindex__num">03</span><span class="sindex__name"><b>AI Chat &amp; Voice Agents</b><small>Automate enquiries and calls.</small></span><span class="sindex__tags"><i>Chat</i><i>Voice</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.software-development') }}" data-svc="4"><span class="sindex__num">04</span><span class="sindex__name"><b>Software Development</b><small>Custom software for your business.</small></span><span class="sindex__tags"><i>Custom</i><i>Software</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.web-design-development') }}" data-svc="5"><span class="sindex__num">05</span><span class="sindex__name"><b>Web Design &amp; Development</b><small>Modern, professional websites.</small></span><span class="sindex__tags"><i>Web</i><i>Design</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.mobile-app-development') }}" data-svc="6"><span class="sindex__num">06</span><span class="sindex__name"><b>Mobile App Development</b><small>iOS and Android applications.</small></span><span class="sindex__tags"><i>iOS</i><i>Android</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.cybersecurity') }}" data-svc="7"><span class="sindex__num">07</span><span class="sindex__name"><b>Cybersecurity</b><small>Protect your business and data.</small></span><span class="sindex__tags"><i>Security</i><i>Risk</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.crm-erp-solutions') }}" data-svc="8"><span class="sindex__num">08</span><span class="sindex__name"><b>CRM &amp; ERP Solutions</b><small>Manage customers and operations.</small></span><span class="sindex__tags"><i>CRM</i><i>ERP</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
            <a class="sindex__row" href="{{ route('services.api-system-integration') }}" data-svc="9"><span class="sindex__num">09</span><span class="sindex__name"><b>API &amp; System Integration</b><small>Connect your business systems.</small></span><span class="sindex__tags"><i>APIs</i><i>Data</i></span><span class="sindex__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span></a>
          </div>

          <div class="sindex__view" aria-live="polite">
            <article class="sindex__panel is-active" data-svc-panel="1">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-cpu-linear" aria-hidden="true"></i></span><span class="sindex__pnum">01 / 09</span></div>
              <h3>AI &amp; Automation</h3>
              <p>Intelligent tools that take care of repetitive work, so your team can focus on what matters.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Request understood<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Task completed<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Team notified<b>Done</b></li></ul>
              <div class="sindex__res"><b>Time</b><span>Less repetitive work<br>for your business</span></div>
              <ul class="sindex__inc"><li>AI</li><li>Automation</li><li>AI models</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="2">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span class="sindex__pnum">02 / 09</span></div>
              <h3>Workflow Automation</h3>
              <p>Connect your everyday business tools and let routine tasks move between them without repeated manual work.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Record created<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Reminder sent<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Team notified<b>Done</b></li></ul>
              <div class="sindex__res"><b>Time</b><span>Less duplication<br>for your business</span></div>
              <ul class="sindex__inc"><li>Apps</li><li>Tasks</li><li>CRM</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="3">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-chat-round-dots-linear" aria-hidden="true"></i></span><span class="sindex__pnum">03 / 09</span></div>
              <h3>AI Chat &amp; Voice Agents</h3>
              <p>Give customers helpful answers by chat or phone, even when your team is busy.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Question answered<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Booking requested<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Enquiry recorded<b>Done</b></li></ul>
              <div class="sindex__res"><b>Support</b><span>Less waiting<br>for your business</span></div>
              <ul class="sindex__inc"><li>Chat</li><li>Voice</li><li>Website chat</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="4">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-code-square-linear" aria-hidden="true"></i></span><span class="sindex__pnum">04 / 09</span></div>
              <h3>Software Development</h3>
              <p>Custom software designed to solve real business problems and make work simpler.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Prototype ready<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Features tested<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Application delivered<b>Done</b></li></ul>
              <div class="sindex__res"><b>Fit</b><span>Made for your process<br>for your business</span></div>
              <ul class="sindex__inc"><li>Custom</li><li>Software</li><li>PHP</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="5">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-global-linear" aria-hidden="true"></i></span><span class="sindex__pnum">05 / 09</span></div>
              <h3>Web Design &amp; Development</h3>
              <p>Professional websites that make your business easy to find, understand and contact.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Design approved<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Pages developed<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Website launched<b>Done</b></li></ul>
              <div class="sindex__res"><b>Online</b><span>Professional identity<br>for your business</span></div>
              <ul class="sindex__inc"><li>Web</li><li>Design</li><li>HTML</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="6">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i></span><span class="sindex__pnum">06 / 09</span></div>
              <h3>Mobile App Development</h3>
              <p>User-friendly mobile applications built around your customers, your team and your business goals.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>App screens designed<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Features tested<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Release prepared<b>Done</b></li></ul>
              <div class="sindex__res"><b>Access</b><span>On the go<br>for your business</span></div>
              <ul class="sindex__inc"><li>iOS</li><li>Android</li><li>iOS</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="7">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><span class="sindex__pnum">07 / 09</span></div>
              <h3>Cybersecurity</h3>
              <p>Practical cybersecurity services to help small businesses protect their systems, people and information.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Risks identified<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Controls reviewed<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Action plan prepared<b>Done</b></li></ul>
              <div class="sindex__res"><b>Safety</b><span>Stronger safeguards<br>for your business</span></div>
              <ul class="sindex__inc"><li>Security</li><li>Risk</li><li>MFA</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="8">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i></span><span class="sindex__pnum">08 / 09</span></div>
              <h3>CRM &amp; ERP Solutions</h3>
              <p>Bring customer relationships, sales and everyday operations together in one connected system.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Customer updated<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Order recorded<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Dashboard updated<b>Done</b></li></ul>
              <div class="sindex__res"><b>Clarity</b><span>Connected records<br>for your business</span></div>
              <ul class="sindex__inc"><li>CRM</li><li>ERP</li><li>ERPNext</li></ul>
            </article>
            <article class="sindex__panel" data-svc-panel="9">
              <div class="sindex__ptop"><span class="sindex__pico"><i class="ic ic-plug-circle-linear" aria-hidden="true"></i></span><span class="sindex__pnum">09 / 09</span></div>
              <h3>API &amp; System Integration</h3>
              <p>Make your software work together with secure, reliable connections between your business systems.</p>
              <ul class="sindex__log" aria-hidden="true"><li><i class="ic ic-check-circle-bold"></i>Data validated<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Record synchronised<b>Done</b></li><li><i class="ic ic-check-circle-bold"></i>Status returned<b>Done</b></li></ul>
              <div class="sindex__res"><b>Sync</b><span>Aligned records<br>for your business</span></div>
              <ul class="sindex__inc"><li>APIs</li><li>Data</li><li>REST APIs</li></ul>
            </article>
            <a class="btn-x btn-x--accent sindex__cta" href="{{ route('services.ai-automation') }}">Explore This Service<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Services Index Section End ===== -->

    <!-- ===== Why Choose Us Section Start ===== -->
    <section class="sec sec--surface" id="why">
      <div class="wrap">
        <div class="sec-head sec-head--center reveal">
          <span class="eyebrow">Why SaveHours</span>
          <h2>Why our technology solutions <span class="serif">make sense</span><span class="head-note" aria-hidden="true">our approach<svg viewBox="0 0 60 40"><path d="M4 6 C 24 6, 42 14, 52 32"/><path d="M42 29 L52 33 L55 22"/></svg></span></h2>
          <p>We believe technology should solve real problems, be easy to use and deliver lasting value for your business.</p>
        </div>

        <div class="whyx">
          <!-- 1: built around your process -->
          <article class="whyx__card reveal">
            <div class="whyx__vis whyx__vis--fit" aria-hidden="true">
              <div class="whyx__tools"><span><i class="ic ic-users-group-two-rounded-linear"></i>Your CRM</span><span><i class="ic ic-letter-linear"></i>Your inbox</span><span><i class="ic ic-clipboard-list-linear"></i>Your rules</span></div>
              <svg class="whyx__wires" viewBox="0 0 60 120" preserveAspectRatio="none"><path vector-effect="non-scaling-stroke" d="M0 20 C 30 20, 30 60, 60 60 M0 60 L60 60 M0 100 C 30 100, 30 60, 60 60"/></svg>
              <span class="whyx__agent"><i class="ic ic-cpu-linear"></i>Your solution</span>
            </div>
            <span class="whyx__num">01</span>
            <h3>Built around your process</h3>
            <p>We tailor solutions to the way your team works, not the other way round.</p>
            <span class="whyx__proof"><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Tailored to your business</span>
          </article>

          <!-- 2: delivery -->
          <article class="whyx__card whyx__card--lime reveal d-1">
            <div class="whyx__vis whyx__vis--weeks" aria-hidden="true">
              <span class="whyx__flag">Launch</span>
              <div class="whyx__track"><i></i></div>
              <ol class="whyx__wk"><li>Plan</li><li>Build</li><li>Test</li><li>Live</li></ol>
            </div>
            <span class="whyx__num">02</span>
            <h3>Clear project delivery</h3>
            <p>We agree realistic milestones, communicate progress and test before launch.</p>
            <span class="whyx__proof"><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>Project milestones agreed</span>
          </article>

          <!-- 3: protection -->
          <article class="whyx__card reveal d-2">
            <div class="whyx__vis whyx__vis--seal" aria-hidden="true">
              <span class="whyx__seal"><svg viewBox="0 0 120 120"><defs><path id="whySeal" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs><text><textPath href="#whySeal">SECURITY • PRIVACY • BY DESIGN • </textPath></text></svg><b>UK</b><small>based</small></span>
            </div>
            <span class="whyx__num">03</span>
            <h3>Security-conscious approach</h3>
            <p>We consider data protection, access controls and reliable systems throughout development.</p>
            <span class="whyx__proof"><i class="ic ic-shield-check-linear" aria-hidden="true"></i>Security built into the process</span>
          </article>

          <!-- 4: monitoring -->
          <article class="whyx__card reveal d-3">
            <div class="whyx__vis whyx__vis--up" aria-hidden="true">
              <div class="whyx__uphead"><span><span class="dot"></span>Monitoring example</span><b>Live</b></div>
              <div class="whyx__bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
              <div class="whyx__hours"><span>00:00</span><span>12:00</span><span>Now</span></div>
            </div>
            <span class="whyx__num">04</span>
            <h3>Ongoing support</h3>
            <p>We can agree ongoing maintenance and support to keep your systems running smoothly.</p>
            <span class="whyx__proof"><i class="ic ic-heart-pulse-linear" aria-hidden="true"></i>Support options available</span>
          </article>
        </div>

        <!-- Typical project vs SaveHours -->
        <div class="wvs reveal">
          <div class="wvs__col wvs__col--old">
            <span class="wvs__label">Disconnected tools</span>
            <ul>
              <li><i class="ic ic-close-circle-linear" aria-hidden="true"></i>Repeated manual tasks</li>
              <li><i class="ic ic-close-circle-linear" aria-hidden="true"></i>Separate tools with duplicated data</li>
              <li><i class="ic ic-close-circle-linear" aria-hidden="true"></i>No clear plan for support</li>
            </ul>
          </div>
          <span class="wvs__badge" aria-hidden="true">VS</span>
          <div class="wvs__col wvs__col--new">
            <span class="wvs__label">With SaveHours</span>
            <ul>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Practical solutions to save time</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Built around your business</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Maintenance and support options</li>
            </ul>
          </div>
          <a class="btn-x btn-x--accent wvs__btn" href="{{ route('about') }}">About Us<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
        </div>
      </div>
    </section>
    <!-- ===== Why Choose Us Section End ===== -->

    <!-- ===== Process Section Start ===== -->
    <section class="sec" id="process">
      <div class="wrap">
        <div class="sec-head">
          <div class="reveal">
            <span class="eyebrow"><i class="ic ic-map-arrow-right-linear" aria-hidden="true"></i>Our Process</span>
            <h2>Four steps to your <span class="serif">solution</span></h2><span class="head-note" aria-hidden="true">no surprises<svg viewBox="0 0 60 40"><path d="M4 6 C 24 6, 42 14, 52 32"/><path d="M42 29 L52 33 L55 22"/></svg></span>
          </div>
          <p class="reveal d-1">A clear path from understanding your needs to launching the right solution.</p>
        </div>
        <div class="journey">
          <article class="journey__step reveal"><div class="journey__top"><span class="journey__num">01</span><span class="pill">Discover</span></div><div class="journey__ui" aria-hidden="true"><div class="jv-call"><span class="ico ico--accent"><i class="ic ic-phone-calling-linear"></i></span><span><b>Discovery call</b>Discuss your idea</span><span class="wave"><span class="h-35"></span><span class="h-80"></span><span class="h-50"></span><span class="h-full"></span><span class="h-35"></span></span></div></div><h3>Discovery</h3><p>We learn your business, tools and biggest time drains.</p></article>
          <article class="journey__step reveal d-1"><div class="journey__top"><span class="journey__num">02</span><span class="pill">Plan</span></div><div class="journey__ui" aria-hidden="true"><ul class="jv-bars"><li><span>Needs</span><i class="w-92"></i><b>01</b></li><li><span>Scope</span><i class="w-74"></i><b>02</b></li><li><span>Plan</span><i class="w-48"></i><b>03</b></li></ul></div><h3>Strategy</h3><p>We agree the scope, technology and delivery milestones.</p></article>
          <article class="journey__step reveal d-2"><div class="journey__top"><span class="journey__num">03</span><span class="pill">Develop</span></div><div class="journey__ui" aria-hidden="true"><ul class="jv-checks"><li><i class="ic ic-check-circle-bold"></i>Features developed</li><li><i class="ic ic-check-circle-bold"></i>Systems connected</li><li class="is-run"><i class="ic ic-refresh-circle-linear"></i>Testing solution</li></ul></div><h3>Build</h3><p>We design, develop and test your solution.</p></article>
          <article class="journey__step journey__step--final reveal d-3"><div class="journey__top"><span class="journey__num">04</span><span class="pill">Launch</span></div><div class="journey__ui" aria-hidden="true"><div class="jv-growth"><b >Live</b><span>solution ready</span><svg viewBox="0 0 200 60" preserveAspectRatio="none"><path vector-effect="non-scaling-stroke" d="M0 55 L40 48 L80 50 L120 32 L160 22 L200 4"/></svg></div></div><h3>Launch &amp; Improve</h3><p>We launch your solution and agree ongoing support.</p></article>
        </div>
      </div>
    </section>
    <!-- ===== Process Section End ===== -->

    <!-- ===== CTA Section Start ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">HELP?</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>Let’s talk about your project</span>
            <h2>Not sure which service you need?</h2>
            <p>Get in touch and we'll recommend the right solution.</p>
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
              <p class="cta2__msg cta2__msg--me">I want to save time and simplify our systems.</p>
              <p class="cta2__msg">Let’s discuss your goals and find the right solution.</p>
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
