@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">ABOUT</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">About</a></li><li aria-current="page">About Savehours</li></ol>
          <h1 class="reveal d-1">About <span class="serif scribble">SaveHours<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">We're a UK-based technology company building intelligent products and digital solutions that simplify everyday tasks, save time and help businesses grow.</p>
          <div class="pb2__buttons reveal d-3">
            <!-- <a class="btn-x btn-x--accent" href="{{ route('contact') }}">Let's Connect!<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a> -->
            <a class="btn-x btn-x--ghost" href="{{ route('home') }}#products">Explore Our Products!<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/feedback-1.jpg') }}" alt="Profile illustration" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/feedback-2.jpg') }}" alt="Profile illustration" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/feedback-3.jpg') }}" alt="Profile illustration" width="256" height="256" loading="lazy"></span><span><span class="stars" aria-hidden="true">★★★★★</span> <b>4.8/5</b> from 20+ businesses</span></div>
        </div>
        <div class="pbv pbv--album reveal d-2" aria-hidden="true">

  <figure class="album__pic album__pic--a">
    <img src="{{ asset('assets/images/about-origin.webp') }}" alt="Technology startup workspace" width="1000" height="667">
    <figcaption>Where it began · 2026</figcaption>
  </figure>

  <figure class="album__pic album__pic--b">
    <img src="{{ asset('assets/images/about-collaboration.webp') }}" alt="Technology professionals collaborating" width="1000" height="667">
    <figcaption>Building smarter solutions</figcaption>
  </figure>

  <figure class="album__pic album__pic--c">
    <img src="{{ asset('assets/images/about-innovation.webp') }}" alt="Software development workspace" width="1000" height="667">
    <figcaption>Bringing ideas to life</figcaption>
  </figure>

  <span class="album__stamp">
    <svg viewBox="0 0 120 120">
      <defs>
        <path id="albumRing" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/>
      </defs>
      <text>
        <textPath href="#albumRing">EST. 2026 • UK-BASED • </textPath>
      </text>
    </svg>
    <b>1</b>
    <small>mission</small>
  </span>

  <div class="album__note">
    <b>More time</b>
    for what matters most
  </div>

  <span class="pbv__note pbv__note--album">
    <svg viewBox="0 0 60 40">
      <path d="M4 30 C 20 34, 40 26, 52 8"/>
      <path d="M42 10 L52 7 L54 18"/>
    </svg>
    our journey so far
  </span>

</div>
      </div>
    </section>    <!-- ===== Page Banner Section End ===== -->

    <!-- ===== Our Story Section Start ===== -->
  <section class="sec" id="story">
  <div class="wrap story2">
    <div class="story2__media reveal">

      <img src="{{ asset('assets/images/who-we-are-workspace.webp') }}" alt="Software development workspace" loading="lazy" width="750" height="1000">

      <img src="{{ asset('assets/images/who-we-are-team.webp') }}" alt="Technology professionals collaborating" loading="lazy" width="750" height="1000">

      <div class="story2__since">
        <b>2025</b>Our journey began as Hybreathe Ltd
      </div>

      <div class="story2__chip" aria-hidden="true">
        <span class="ico">
          <i class="ic ic-routing-2-linear"></i>
        </span>
        <span><b>Smarter workflows</b>More time for people</span>
      </div>

    </div>

    <div class="reveal d-1">

      <span class="eyebrow">
        <i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i>Who We Are
      </span>

      <h2>Built to help businesses
        <span class="serif">work smarter</span>
        <span class="head-note" aria-hidden="true">
          since day one
          <svg viewBox="0 0 60 40">
            <path d="M4 6 C 24 6, 42 14, 52 32"/>
            <path d="M42 29 L52 33 L55 22"/>
          </svg>
        </span>
      </h2>

      <p class="lead-text">Our journey began in 2025 as Hybreathe Ltd and continued in 2026 with SaveHours UK LTD. We create innovative products and deliver AI, automation, software development, cybersecurity and business solutions that help individuals and businesses simplify everyday tasks, save valuable time and achieve more.</p>

      <div class="story2__stats">

        <div>
          <i class="ic ic-calendar-linear" aria-hidden="true"></i>
          <b>2026</b>A new chapter
        </div>

        <div>
          <i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i>
          <b>4</b>Core service areas
        </div>

        <div>
          <i class="ic ic-global-linear" aria-hidden="true"></i>
          <b>UK</b>Based in the UK
        </div>

      </div>
    </div>
  </div>
</section>
    <!-- ===== Our Story Section End ===== -->

   <!-- ===== Mission & Vision Section Start ===== -->
<section class="sec pt-0" id="mission">
  <div class="wrap">

    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow">
        <i class="ic ic-rocket-2-linear" aria-hidden="true"></i>Why We Exist
      </span>
      <h2>Our mission &amp; <span class="serif">vision</span></h2>
    </div>

    <div class="mvx">

      <article class="mvx__card reveal">
        <div class="mvx__top">
          <span class="tag-num">01</span>
          <h3 class="mvx__label m-0">Our Mission</h3>
        </div>

        <p class="mvx__text">To give people their time back through technology that is <span class="serif">simple, affordable and useful</span> for everyone.</p>

        <ul class="mvx__pillars">

          <li>
            <span class="ico">
              <i class="ic ic-magic-stick-3-linear" aria-hidden="true"></i>
            </span>
            <span><b>Simple</b>Technology made easy, without unnecessary complexity.</span>
          </li>

          <li>
            <span class="ico">
              <i class="ic ic-tag-price-linear" aria-hidden="true"></i>
            </span>
            <span><b>Affordable</b>Practical solutions built around your needs and budget.</span>
          </li>

          <li>
            <span class="ico">
              <i class="ic ic-graph-up-linear" aria-hidden="true"></i>
            </span>
            <span><b>Useful</b>Focused on saving time and improving everyday work.</span>
          </li>

        </ul>
      </article>

      <div class="mvx__media reveal d-1">
        <img src="{{ asset('assets/images/engineer-at-work.webp') }}" alt="Technology professional working on a laptop" loading="lazy" width="1024" height="1536">

        <span class="mvx__est" aria-hidden="true">
          <b>2025</b>Our roots
        </span>

        <p class="mvx__quote">
          “Technology should give people time back, not take more away.”
          <span>SaveHours UK LTD</span>
        </p>
      </div>

      <article class="mvx__card mvx__card--dark reveal d-2">

        <div class="mvx__top">
          <span class="tag-num">02</span>
          <h3 class="mvx__label m-0">Our Vision</h3>
        </div>

        <p class="mvx__text">A world where technology gives people <span class="serif">more time for what matters</span> and helps businesses grow.</p>

        <div class="mvx__donuts">

          <div class="mvx__donut">
            <span class="mvx__ring mvx__ring--before">
              <b>60%</b>
            </span>
            <span>Example weekly admin time<br>
              <em>Before automation</em>
            </span>
          </div>

          <div class="mvx__donut">
            <span class="mvx__ring mvx__ring--after">
              <b>15%</b>
            </span>
            <span>Example weekly admin time<br>
              <em>After automation</em>
            </span>
          </div>

        </div>

      </article>

    </div>
  </div>
</section>
<!-- ===== Mission & Vision Section End ===== -->
  
    <!-- ===== Core Values Section Start ===== -->
    <section class="sec" id="values">
      <div class="wrap">
        <div class="sec-head sec-head--center reveal">
          <span class="eyebrow"><i class="ic ic-medal-ribbons-star-linear" aria-hidden="true"></i>Core Values</span>
          <h2>What we <span class="serif">stand for</span></h2><span class="head-note" aria-hidden="true">no fine print<svg viewBox="0 0 60 40"><path d="M4 6 C 24 6, 42 14, 52 32"/><path d="M42 29 L52 33 L55 22"/></svg></span>
        </div>
        <div class="values">
          <article class="value reveal" data-num="01"><div class="value__top"><span class="ico"><i class="ic ic-graph-up-linear" aria-hidden="true"></i></span><span class="tag-num">01</span></div><h3>Results First</h3><p>We measure success by your ROI.</p></article>
          <article class="value reveal d-1" data-num="02"><div class="value__top"><span class="ico"><i class="ic ic-check-read-linear" aria-hidden="true"></i></span><span class="tag-num">02</span></div><h3>Transparency</h3><p>Clear pricing, honest timelines, no surprises.</p></article>
          <article class="value reveal d-2" data-num="03"><div class="value__top"><span class="ico"><i class="ic ic-lightbulb-bolt-linear" aria-hidden="true"></i></span><span class="tag-num">03</span></div><h3>Innovation</h3><p>We use the latest AI technology.</p></article>
          <article class="value reveal" data-num="04"><div class="value__top"><span class="ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><span class="tag-num">04</span></div><h3>Security</h3><p>Your data is always protected.</p></article>
          <article class="value reveal d-1" data-num="05"><div class="value__top"><span class="ico"><i class="ic ic-users-group-two-rounded-linear" aria-hidden="true"></i></span><span class="tag-num">05</span></div><h3>Partnership</h3><p>We grow when you grow.</p></article>
          <article class="value reveal d-2" data-num="06"><div class="value__top"><span class="ico"><i class="ic ic-magic-stick-3-linear" aria-hidden="true"></i></span><span class="tag-num">06</span></div><h3>Simplicity</h3><p>We make complex AI easy to use.</p></article>
        </div>
      </div>
    </section>
    <!-- ===== Core Values Section End ===== -->

    <!-- ===== CTA Section Start ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">TOGETHER</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>2 strategists available this week</span>
            <h2>Let's build something smart together</h2>
            <p>Tell us where your team loses time and we'll show you what AI can take over.</p>
            <div class="cta2__actions">
              <a class="btn-x btn-x--accent" href="{{ route('contact') }}">Book a Free Call<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
              <a class="cta2__link" href="tel:+447985712766"><i class="ic ic-phone-bold" aria-hidden="true"></i>+44 (7985) 712766</a>
            </div>
            <ul class="cta2__perks">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>100% free</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>No commitment</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Reply within 30 minutes</li>
            </ul>
          </div>
          <div class="cta2__side">
            <div class="cta2__chat" aria-hidden="true">
              <div class="cta2__chat-head"><span class="person__av av-b">DC</span><span><b>David · Automation strategist</b><span class="cta2__online"><span class="dot"></span>Online · replies in 2h</span></span></div>
              <p class="cta2__msg">Hi! Where does your team lose the most time each week?</p>
              <p class="cta2__msg cta2__msg--me">Lead follow-ups and invoices 😩</p>
              <p class="cta2__msg">We can automate both. Let's map it out on a free 30-min call.</p>
              <span class="cta2__typing"><i></i><i></i><i></i></span>
            </div>
            <a class="spin-badge cta2__badge" href="{{ route('contact') }}" aria-label="Book a free call">
              <svg viewBox="0 0 128 128" aria-hidden="true"><defs><path id="ctaBadge" d="M64,64 m-48,0 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/></defs><text><textPath href="#ctaBadge">BOOK A FREE CALL • BOOK A FREE CALL • </textPath></text></svg>
              <i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== CTA Section End ===== -->
    <!-- ===== Big Marquee Start ===== -->
    <a class="big-marquee" href="{{ route('contact') }}" aria-label="Book a free strategy call">
      <span class="marquee" aria-hidden="true">
        <span class="marquee__track"><span>Let's automate your business</span><i class="ic ic-star-shine-bold"></i><span>Book a free call</span><i class="ic ic-star-shine-bold"></i></span>
        <span class="marquee__track"><span>Let's automate your business</span><i class="ic ic-star-shine-bold"></i><span>Book a free call</span><i class="ic ic-star-shine-bold"></i></span>
      </span>
    </a>
    <!-- ===== Big Marquee End ===== -->
  </main>
@endsection
