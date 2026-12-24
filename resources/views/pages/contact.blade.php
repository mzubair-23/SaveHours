@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
<section class="pb2">
  <div class="pb2__frame">
    <span class="pb2__word" aria-hidden="true">HELLO</span>
    <div class="pb2__text">
      <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Contact Us</li></ol>
      <h1 class="reveal d-1">Let’s <span class="serif scribble">connect<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
      <p class="pb2__lead reveal d-2">Have a project in mind or a question about our products and services? Let’s explore how technology can save you time, simplify your work and grow your business.</p>
      <div class="pb2__buttons reveal d-3">
        <a class="btn-x btn-x--accent" href="#contact-form">Send a Message<span class="btn-x__icon"><i class="ic ic-arrow-down-linear" aria-hidden="true"></i></span></a>
        <a class="btn-x btn-x--ghost" href="{{ route('book-call') }}">Book a Free Call<span class="btn-x__icon"><i class="ic ic-calendar-linear" aria-hidden="true"></i></span></a>
      </div>
      <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/essential-profile-1.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/essential-profile-2.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/essential-profile-3.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"></span><span><b>Real people</b> · Here to help</span></div>
    </div>
    <div class="pbv pbv--mail reveal d-2" aria-hidden="true">
      <div class="mail">
        <div class="mail__bar"><span class="mail__dots"><i></i><i></i><i></i></span><b>New message</b></div>
        <div class="mail__row"><span>To</span><b>contact@savehours.co.uk</b></div>
        <div class="mail__row"><span>Subject</span><b>Let’s discuss a new project</b></div>
        <div class="mail__body">
          <span class="mail__line mail__line--1">Hi SaveHours, we have a business idea</span>
          <span class="mail__line mail__line--2">and need the right technology to bring</span>
          <span class="mail__line mail__line--3">it to life. Can you help us get started?</span>
        </div>
        <div class="mail__foot"><span class="mail__send">Send<i class="ic ic-plain-3-bold"></i></span><i class="ic ic-paperclip-linear"></i></div>
      </div>
      <span class="mail__plane"><i class="ic ic-plain-3-bold"></i></span>
      <div class="mail__reply"><span class="person__av av-c">SH</span><span><b>SaveHours Team</b>Here to help</span><i class="ic ic-check-read-linear"></i></div>
    </div>
  </div>
</section>
<!-- ===== Page Banner Section End ===== -->

    
<!-- ===== Contact Form Section Start ===== -->
    <section class="sec" id="contact-form">
      <div class="wrap">
        <div class="reach">
          <!-- Left: ways to reach us -->
          <aside class="reach__side reveal">
            <span class="eyebrow">Get in Touch</span>
            <h2>We’re here to <span class="serif">help you</span></h2>
            <p>Whether you have a new project, a question about our products or need technical support, our team is here to help.</p>
            <ul class="reach__ways">
              <li><a href="mailto:contact@savehours.co.uk"><span class="reach__ico"><i class="ic ic-letter-linear" aria-hidden="true"></i></span><span><small>Email us</small><b>contact@savehours.co.uk</b></span><i class="ic ic-arrow-right-up-linear reach__go" aria-hidden="true"></i></a></li>
              <li><a href="tel:+447985712766"><span class="reach__ico"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i></span><span><small>Call us</small><b>+44 (7985) 712766</b></span><i class="ic ic-arrow-right-up-linear reach__go" aria-hidden="true"></i></a></li>
              <li><a href="{{ route('book-call') }}"><span class="reach__ico"><i class="ic ic-videocamera-record-linear" aria-hidden="true"></i></span><span><small>Video call, 30 min</small><b>Book a free consultation</b></span><i class="ic ic-arrow-right-up-linear reach__go" aria-hidden="true"></i></a></li>
            </ul>
            <div class="reach__reply">
              <div class="reach__reply-top"><span>Business enquiries</span><b>Welcome</b></div>
              <div class="reach__days" aria-hidden="true"><span><i class="h-60"></i>Mon</span><span><i class="h-40"></i>Tue</span><span><i class="h-50"></i>Wed</span><span><i class="h-30"></i>Thu</span><span class="is-now"><i class="h-20"></i>Fri</span></div>
              <p class="reach__team"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/team-2.jpg') }}" alt="Team member portrait" width="200" height="200" loading="lazy"><img src="{{ asset('assets/images/team-1.jpg') }}" alt="Team member portrait" width="200" height="200" loading="lazy"><img src="{{ asset('assets/images/team-5.jpg') }}" alt="Team member portrait" width="800" height="1000" loading="lazy"></span><span><span class="dot" aria-hidden="true"></span>Our team is here to help</span></p>
            </div>
          </aside>

          <!-- Right: form -->
          <div class="form-card reach__form reveal d-1">
            <div class="reach__head">
              <h2>Send us a message</h2>
              <span class="reach__note" aria-hidden="true">let’s work together<svg viewBox="0 0 60 40"><path d="M4 30 C 20 34, 40 26, 52 8"/><path d="M42 10 L52 7 L54 18"/></svg></span>
            </div>
            <form action="{{ route('enquiries.store') }}" method="post" data-ajax novalidate>
              @include('partials.form-guard')
              <input type="hidden" name="form_name" value="Contact">
              <fieldset class="choice">
                <legend>What can we help with? *</legend>
                <div class="choice__list">
                  <label><input type="radio" name="topic" value="AI &amp; Automation" required><span><i class="ic ic-magic-stick-3-linear" aria-hidden="true"></i>AI &amp; Automation</span></label>
                  <label><input type="radio" name="topic" value="Software Development"><span><i class="ic ic-microphone-3-linear" aria-hidden="true"></i>Software Development</span></label>
                  <label><input type="radio" name="topic" value="Cybersecurity"><span><i class="ic ic-hand-heart-linear" aria-hidden="true"></i>Cybersecurity</span></label>
                  <label><input type="radio" name="topic" value="CRM &amp; ERP"><span><i class="ic ic-headphones-round-linear" aria-hidden="true"></i>CRM &amp; ERP</span></label>
                </div>
              </fieldset>
              <div class="form-row">
                <div class="form-group">
                  <label for="contactName">Full name *</label>
                  <input class="form-control" type="text" id="contactName" name="name" placeholder="Your full name" autocomplete="name" required>
                </div>
                <div class="form-group">
                  <label for="contactEmail">Email address *</label>
                  <input class="form-control" type="email" id="contactEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="contactCompany">Company</label>
                  <input class="form-control" type="text" id="contactCompany" name="company" placeholder="Your company name" autocomplete="organization">
                </div>
                <div class="form-group">
                  <label for="contactSize">Company size</label>
                  <select class="form-select" id="contactSize" name="team_size">
                    <option value="" selected disabled>Select company size</option>
                    <option value="1-10">1–10 people</option>
                    <option value="11-50">11–50 people</option>
                    <option value="51-200">51–200 people</option>
                    <option value="200+">200+ people</option>
                  </select>
                </div>
              </div>
              <fieldset class="choice choice--sm">
                <legend>Estimated project budget</legend>
                <div class="choice__list">
                  <label><input type="radio" name="budget" value="Under £1k"><span>Under £1k</span></label>
                  <label><input type="radio" name="budget" value="£1k-£5k"><span>£1k–£5k</span></label>
                  <label><input type="radio" name="budget" value="£5k-£10k"><span>£5k–£10k</span></label>
                  <label><input type="radio" name="budget" value="£10k+"><span>£10k+</span></label>
                </div>
              </fieldset>
              <div class="form-group">
                <label for="contactMessage">Tell us about your project or enquiry *</label>
                <textarea class="form-control" id="contactMessage" name="message" rows="4" placeholder="Tell us about your business, your ideas and how we can help." required></textarea>
              </div>
              <div class="form-check">
                <input type="checkbox" id="contactPrivacy" name="privacy_agree" required>
                <label for="contactPrivacy">I agree to the <a href="{{ route('privacy') }}">Privacy Policy</a>.</label>
              </div>
              <button class="btn-x btn-x--accent" type="submit">Send Message<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></button>
              <p class="form-msg" data-form-msg aria-live="polite"></p>
            </form>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Contact Form Section End ===== -->

 <!-- ===== Shared CTA Section Start ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">LET’S TALK</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>Have a project in mind?</span>
            <h2>Skip the emails, book a 30-minute call</h2>
            <p>Book a free consultation to discuss your business needs, explore the right technology solutions and discover how SaveHours can help you move forward.</p>
            <div class="cta2__actions">
              <a class="btn-x btn-x--accent" href="{{ route('book-call') }}">Book a Free Call<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
              <!-- <a class="cta2__link" href="{{ route('contact') }}"><i class="ic ic-tag-price-linear" aria-hidden="true"></i>See pricing</a> -->
            </div>
            <ul class="cta2__perks">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>30-minute consultation</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Personalised advice</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>No obligation</li>
            </ul>
          </div>
          <div class="cta2__side">
            <div class="cta2__chat" aria-hidden="true">
              <div class="cta2__chat-head"><span class="person__av av-b">SH</span><span><b>SaveHours · Technology Team</b><span class="cta2__online"><span class="dot"></span>Here to help</span></span></div>
              <p class="cta2__msg">Hi! How can we help your business today?</p>
              <p class="cta2__msg cta2__msg--me">We want to use technology to save time and improve our business.</p>
              <p class="cta2__msg">Absolutely! Let’s find the right solution together.</p>
              <span class="cta2__typing"><i></i><i></i><i></i></span>
            </div>
            <a class="spin-badge cta2__badge" href="{{ route('book-call') }}" aria-label="Book a free call">
              <svg viewBox="0 0 128 128" aria-hidden="true"><defs><path id="ctaBadge" d="M64,64 m-48,0 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/></defs><text><textPath href="#ctaBadge">LET’S CONNECT • LET’S CONNECT • </textPath></text></svg>
              <i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Shared CTA Section End ===== -->

    <!-- ===== Big Marquee Start ===== -->
    <a class="big-marquee" href="{{ route('book-call') }}" aria-label="Book a free strategy call">
      <span class="marquee" aria-hidden="true">
        <span class="marquee__track"><span>Let’s build smart automation</span><i class="ic ic-star-shine-bold"></i><span>San Francisco · London · Dubai</span><i class="ic ic-star-shine-bold"></i><span>Reply within 30 minutes</span><i class="ic ic-star-shine-bold"></i></span>
        <span class="marquee__track"><span>Let’s build smart automation</span><i class="ic ic-star-shine-bold"></i><span>San Francisco · London · Dubai</span><i class="ic ic-star-shine-bold"></i><span>Reply within 30 minutes</span><i class="ic ic-star-shine-bold"></i></span>
      </span>
    </a>
    <!-- ===== Big Marquee End ===== -->
  </main>
@endsection
