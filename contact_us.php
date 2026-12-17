<?php include 'header.php'; ?>

  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">HELLO</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="index.html">Home</a></li><li aria-current="page">Contact Us</li></ol>
          <h1 class="reveal d-1">Let’s talk <span class="serif scribble">automation<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Tell us what eats your team’s week. A real automation specialist (not a bot) reads every message and replies within one business day.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="#contact-form">Send a Message<span class="btn-x__icon"><i class="ic ic-arrow-down-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="book-call.html">Book a Free Call<span class="btn-x__icon"><i class="ic ic-calendar-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="assets/images/team-2.jpg" alt="Team member portrait"><img src="assets/images/team-3.jpg" alt="Team member portrait"><img src="assets/images/team-4.jpg" alt="Team member portrait"></span><span><span class="stars" aria-hidden="true">★★★★★</span> <b>2h 14m</b> average first reply</span></div>
        </div>
        <div class="pbv pbv--mail reveal d-2" aria-hidden="true">
          <div class="mail">
            <div class="mail__bar"><span class="mail__dots"><i></i><i></i><i></i></span><b>New message</b></div>
            <div class="mail__row"><span>To</span><b>hello@automara.com</b></div>
            <div class="mail__row"><span>Subject</span><b>Can you automate our invoices?</b></div>
            <div class="mail__body">
              <span class="mail__line mail__line--1">Hi team, we send 200 invoices a week</span>
              <span class="mail__line mail__line--2">and chase late ones by hand. Could an</span>
              <span class="mail__line mail__line--3">agent take this over? Thanks, Jo</span>
            </div>
            <div class="mail__foot"><span class="mail__send">Send<i class="ic ic-plain-3-bold"></i></span><i class="ic ic-paperclip-linear"></i></div>
          </div>
          <span class="mail__plane"><i class="ic ic-plain-3-bold"></i></span>
          <div class="mail__reply"><span class="person__av av-c">SL</span><span><b>Sophie replied</b>in 1h 52m</span><i class="ic ic-check-read-linear"></i></div>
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
            <span class="eyebrow">Talk to a human</span>
            <h2>Pick the way that suits <span class="serif">you best</span></h2>
            <p>No call centres, no ticket numbers. Every channel below lands with the same small team of automation specialists.</p>
            <ul class="reach__ways">
              <li><a href="mailto:hello@automara.com"><span class="reach__ico"><i class="ic ic-letter-linear" aria-hidden="true"></i></span><span><small>Email us</small><b>hello@automara.com</b></span><i class="ic ic-arrow-right-up-linear reach__go" aria-hidden="true"></i></a></li>
              <li><a href="tel:+15551234567"><span class="reach__ico"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i></span><span><small>Call us, Mon–Fri</small><b>+1 (555) 123-4567</b></span><i class="ic ic-arrow-right-up-linear reach__go" aria-hidden="true"></i></a></li>
              <li><a href="book-call.html"><span class="reach__ico"><i class="ic ic-videocamera-record-linear" aria-hidden="true"></i></span><span><small>Video call, 30 min</small><b>Book a free strategy call</b></span><i class="ic ic-arrow-right-up-linear reach__go" aria-hidden="true"></i></a></li>
            </ul>
            <div class="reach__reply">
              <div class="reach__reply-top"><span>Average first reply</span><b>2h 14m</b></div>
              <div class="reach__days" aria-hidden="true"><span><i class="h-60"></i>Mon</span><span><i class="h-40"></i>Tue</span><span><i class="h-50"></i>Wed</span><span><i class="h-30"></i>Thu</span><span class="is-now"><i class="h-20"></i>Fri</span></div>
              <p class="reach__team"><span class="hero-s__faces" aria-hidden="true"><img src="assets/images/team-2.jpg" alt="Team member portrait"><img src="assets/images/team-1.jpg" alt="Team member portrait"><img src="assets/images/team-5.jpg" alt="Team member portrait"></span><span><span class="dot" aria-hidden="true"></span>Sarah, David &amp; Sophie are online</span></p>
            </div>
          </aside>

          <!-- Right: form -->
          <div class="form-card reach__form reveal d-1">
            <div class="reach__head">
              <h2>Send us a message</h2>
              <span class="reach__note" aria-hidden="true">we read every one<svg viewBox="0 0 60 40"><path d="M4 30 C 20 34, 40 26, 52 8"/><path d="M42 10 L52 7 L54 18"/></svg></span>
            </div>
            <form action="contact.php" method="post" data-ajax novalidate>
              <input type="hidden" name="form_name" value="Contact">
              <fieldset class="choice">
                <legend>What can we help with? *</legend>
                <div class="choice__list">
                  <label><input type="radio" name="topic" value="New automation" required><span><i class="ic ic-magic-stick-3-linear" aria-hidden="true"></i>New automation</span></label>
                  <label><input type="radio" name="topic" value="Chatbot or voice agent"><span><i class="ic ic-microphone-3-linear" aria-hidden="true"></i>Chat / voice agent</span></label>
                  <label><input type="radio" name="topic" value="Partnership"><span><i class="ic ic-hand-heart-linear" aria-hidden="true"></i>Partnership</span></label>
                  <label><input type="radio" name="topic" value="Support"><span><i class="ic ic-headphones-round-linear" aria-hidden="true"></i>Client support</span></label>
                </div>
              </fieldset>
              <div class="form-row">
                <div class="form-group">
                  <label for="contactName">Full name *</label>
                  <input class="form-control" type="text" id="contactName" name="name" placeholder="Alex Morgan" autocomplete="name" required>
                </div>
                <div class="form-group">
                  <label for="contactEmail">Work email *</label>
                  <input class="form-control" type="email" id="contactEmail" name="email" placeholder="alex@company.com" autocomplete="email" required>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="contactCompany">Company</label>
                  <input class="form-control" type="text" id="contactCompany" name="company" placeholder="Acme Inc." autocomplete="organization">
                </div>
                <div class="form-group">
                  <label for="contactSize">Team size</label>
                  <select class="form-select" id="contactSize" name="team_size">
                    <option value="" selected disabled>Choose team size</option>
                    <option value="1-10">1–10 people</option>
                    <option value="11-50">11–50 people</option>
                    <option value="51-200">51–200 people</option>
                    <option value="200+">200+ people</option>
                  </select>
                </div>
              </div>
              <fieldset class="choice choice--sm">
                <legend>Monthly budget</legend>
                <div class="choice__list">
                  <label><input type="radio" name="budget" value="Under $1k"><span>Under $1k</span></label>
                  <label><input type="radio" name="budget" value="$1k-$5k"><span>$1k–$5k</span></label>
                  <label><input type="radio" name="budget" value="$5k-$10k"><span>$5k–$10k</span></label>
                  <label><input type="radio" name="budget" value="$10k+"><span>$10k+</span></label>
                </div>
              </fieldset>
              <div class="form-group">
                <label for="contactMessage">Tell us about the task you want to automate *</label>
                <textarea class="form-control" id="contactMessage" name="message" rows="4" placeholder="For example: we copy 200 invoices a week from email into our accounting tool." required></textarea>
              </div>
              <div class="form-check">
                <input type="checkbox" id="contactPrivacy" name="privacy_agree" required>
                <label for="contactPrivacy">I agree to the <a href="privacy.html">Privacy Policy</a>.</label>
              </div>
              <button class="btn-x btn-x--accent" type="submit">Send Message<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></button>
              <p class="form-msg" data-form-msg aria-live="polite"></p>
            </form>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Contact Form Section End ===== -->

    <!-- ===== Offices Section Start ===== -->
    <section class="sec sec--surface" id="offices">
      <div class="wrap">
        <div class="sec-head">
          <div class="reveal">
            <span class="eyebrow">Our Offices</span>
            <h2>Three hubs, <span class="serif">one team</span></h2>
          </div>
          <p class="reveal d-1">Between San Francisco, London and Dubai, someone at Automara is awake for almost every working hour of your week.</p>
        </div>
        <div class="offices">
          <article class="office reveal">
            <div class="office__img">
              <img src="assets/images/workspace.jpg" alt="Bright desk space in the San Francisco office" loading="lazy">
              <span class="office__time"><i class="ic ic-clock-circle-linear" aria-hidden="true"></i><b data-tz="America/Los_Angeles">09:00</b>local time</span>
              <span class="office__tag">Global HQ</span>
            </div>
            <div class="office__body">
              <h3>San Francisco</h3>
              <p>245 Innovation Drive, Suite 400<br>San Francisco, CA 94105, USA</p>
              <div class="office__foot">
                <a href="tel:+15551234567"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i>+1 (555) 123-4567</a>
                <span class="office__status" data-tz-status="America/Los_Angeles">Open now</span>
              </div>
            </div>
          </article>
          <article class="office reveal d-1">
            <div class="office__img">
              <img src="assets/images/case-office.jpg" alt="Team meeting room in the London office" loading="lazy">
              <span class="office__time"><i class="ic ic-clock-circle-linear" aria-hidden="true"></i><b data-tz="Europe/London">17:00</b>local time</span>
              <span class="office__tag">Europe</span>
            </div>
            <div class="office__body">
              <h3>London</h3>
              <p>88 Old Street, Level 4<br>London EC1V 9AX, United Kingdom</p>
              <div class="office__foot">
                <a href="tel:+442079460991"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i>+44 20 7946 0991</a>
                <span class="office__status" data-tz-status="Europe/London">Open now</span>
              </div>
            </div>
          </article>
          <article class="office reveal d-2">
            <div class="office__img">
              <img src="assets/images/meeting.jpg" alt="Two colleagues celebrating in the Dubai office" loading="lazy">
              <span class="office__time"><i class="ic ic-clock-circle-linear" aria-hidden="true"></i><b data-tz="Asia/Dubai">20:00</b>local time</span>
              <span class="office__tag">Middle East</span>
            </div>
            <div class="office__body">
              <h3>Dubai</h3>
              <p>Gate Village 4, Level 5, DIFC<br>Dubai, United Arab Emirates</p>
              <div class="office__foot">
                <a href="tel:+97143120000"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i>+971 4 312 0000</a>
                <span class="office__status" data-tz-status="Asia/Dubai">Open now</span>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>
    <!-- ===== Offices Section End ===== -->

    <!-- ===== FAQ Section Start ===== -->
    <section class="sec" id="faq">
      <div class="wrap">
        <div class="faq-grid">
          <div class="reveal">
            <span class="eyebrow">Before you write</span>
            <h2>Quick <span class="serif">answers</span></h2>
            <p>The three things people ask us most before they get in touch.</p>
            <div class="help-card">
              <div class="help-card__top">
                <span class="help-card__avatars" aria-hidden="true"><span class="person__av av-a">SM</span><span class="person__av av-b">DC</span><span class="person__av av-c">SL</span></span>
                <span class="help-card__status"><span class="dot"></span>Online now</span>
              </div>
              <h3>More questions?</h3>
              <p>Our full FAQ covers pricing, security, setup and support.</p>
              <a class="btn-x btn-x--accent" href="faq.html">Read the FAQ<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            </div>
          </div>
          <div class="faq faq--cards reveal d-1">
            <details class="faq__item" open><summary><span class="faq__num">01</span><span class="faq__q">How fast will I get a reply?</span></summary><p>Within one business day, usually much sooner. Our average first reply this quarter is 2 hours 14 minutes.</p></details>
            <details class="faq__item"><summary><span class="faq__num">02</span><span class="faq__q">Can we sign an NDA first?</span></summary><p>Yes. Mention it in your message and we will send our mutual NDA before you share any workflows, data or documents.</p></details>
            <details class="faq__item"><summary><span class="faq__num">03</span><span class="faq__q">Do you run a pilot before a full project?</span></summary><p>Yes. Our 2-week pilot puts one real workflow live with your tools, so you can measure the time saved before you commit.</p></details>
            <details class="faq__item"><summary><span class="faq__num">04</span><span class="faq__q">Do you work with small businesses?</span></summary><p>Absolutely. About half of our clients have fewer than 50 people. Small teams often see the biggest relief.</p></details>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== FAQ Section End ===== -->

    <!-- ===== Shared CTA Section Start ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">LET’S TALK</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>Prefer to talk it through?</span>
            <h2>Skip the emails, book a 30-minute call</h2>
            <p>Pick a time that suits you. We will look at your workflows together and point out the three tasks worth automating first.</p>
            <div class="cta2__actions">
              <a class="btn-x btn-x--accent" href="book-call.html">Book a Free Call<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
              <a class="cta2__link" href="pricing.html"><i class="ic ic-tag-price-linear" aria-hidden="true"></i>See pricing</a>
            </div>
            <ul class="cta2__perks">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>30-minute video call</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Free automation roadmap</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>No sales pressure</li>
            </ul>
          </div>
          <div class="cta2__side">
            <div class="cta2__chat" aria-hidden="true">
              <div class="cta2__chat-head"><span class="person__av av-b">SL</span><span><b>Sophie Laurent · AI Strategist</b><span class="cta2__online"><span class="dot"></span>Online · Automara Team</span></span></div>
              <p class="cta2__msg">Hi! What would you like to automate first?</p>
              <p class="cta2__msg cta2__msg--me">Our invoice follow-ups. They take two people all of Friday.</p>
              <p class="cta2__msg">That one is a classic. Let’s map it on a quick call.</p>
              <span class="cta2__typing"><i></i><i></i><i></i></span>
            </div>
            <a class="spin-badge cta2__badge" href="book-call.html" aria-label="Book a free call">
              <svg viewBox="0 0 128 128" aria-hidden="true"><defs><path id="ctaBadge" d="M64,64 m-48,0 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/></defs><text><textPath href="#ctaBadge">BOOK A CALL • BOOK A CALL • </textPath></text></svg>
              <i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Shared CTA Section End ===== -->

    <!-- ===== Big Marquee Start ===== -->
    <a class="big-marquee" href="book-call.html" aria-label="Book a free strategy call">
      <span class="marquee" aria-hidden="true">
        <span class="marquee__track"><span>Let’s build smart automation</span><i class="ic ic-star-shine-bold"></i><span>San Francisco · London · Dubai</span><i class="ic ic-star-shine-bold"></i><span>Reply within 24 hours</span><i class="ic ic-star-shine-bold"></i></span>
        <span class="marquee__track"><span>Let’s build smart automation</span><i class="ic ic-star-shine-bold"></i><span>San Francisco · London · Dubai</span><i class="ic ic-star-shine-bold"></i><span>Reply within 24 hours</span><i class="ic ic-star-shine-bold"></i></span>
      </span>
    </a>
    <!-- ===== Big Marquee End ===== -->
  </main>

 <?php include 'footer.php'; ?>
