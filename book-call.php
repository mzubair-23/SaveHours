<?php include 'header.php'; ?>

  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">30 MIN</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="index.html">Home</a></li><li aria-current="page">Book a Strategy Call</li></ol>
          <h1 class="reveal d-1">Book your free <span class="serif scribble">strategy call<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">30 minutes with an automation specialist. You leave with your top three automation wins, the hours they save and a clear next step.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="#booking">Pick a Time<span class="btn-x__icon"><i class="ic ic-arrow-down-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="how-it-works.html">See Our Process<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="assets/images/team-2.jpg" alt="Team member portrait"><img src="assets/images/team-3.jpg" alt="Team member portrait"><img src="assets/images/team-4.jpg" alt="Team member portrait"></span><span><span class="stars" aria-hidden="true">★★★★★</span> <b>1,200+</b> calls held, rated 4.9/5</span></div>
        </div>
        <div class="pbv pbv--cal reveal d-2" aria-hidden="true">
          <div class="dcal">
            <div class="dcal__rings"><i></i><i></i><i></i><i></i></div>
            <div class="dcal__head"><span>Your free call</span><b>30 min · Video</b></div>
            <div class="dcal__day"><b>14</b><span>Thursday<small>Next week</small></span></div>
            <ul class="dcal__slots"><li>9:00</li><li class="is-pick">10:00</li><li>11:30</li><li>14:00</li><li class="is-taken">15:30</li><li>16:30</li></ul>
            <div class="dcal__who"><span class="hero-s__faces"><img src="assets/images/team-1.jpg" alt="Team member portrait"><img src="assets/images/team-5.jpg" alt="Team member portrait"></span><span>You + David Chen</span></div>
          </div>
          <div class="clock"><span class="clock__h"></span><span class="clock__m"></span></div>
          <span class="dcal__ok"><i class="ic ic-check-circle-bold"></i>Booked</span>
        </div>
      </div>
    </section>
    <!-- ===== Page Banner Section End ===== -->

    <!-- ===== Booking Section Start ===== -->
    <section class="sec" id="booking">
      <div class="wrap">
        <div class="booker">
          <!-- Left: what happens on the call -->
          <aside class="booker__agenda reveal">
            <div class="booker__host">
              <img src="assets/images/team-1.jpg" alt="David Chen, Founder of Automara" width="64" height="64">
              <div>
                <b>Your call with David</b>
                <span>Founder &amp; Automation Lead</span>
              </div>
              <span class="booker__live"><span class="dot" aria-hidden="true"></span>Free</span>
            </div>
            <ul class="booker__facts">
              <li><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>30 minutes</li>
              <li><i class="ic ic-videocamera-record-linear" aria-hidden="true"></i>Video call</li>
              <li><i class="ic ic-shield-check-linear" aria-hidden="true"></i>NDA on request</li>
            </ul>
            <h2>What happens on the call</h2>
            <ol class="booker__steps">
              <li><span>0–5<small>min</small></span><div><b>Your goals</b>Where the hours go today and what “done” looks like for you.</div></li>
              <li><span>5–20<small>min</small></span><div><b>Live workflow audit</b>We walk through your tools together and spot the repetitive steps.</div></li>
              <li><span>20–30<small>min</small></span><div><b>Your top 3 wins</b>The three automations worth doing first, with hours saved and rough cost.</div></li>
            </ol>
            <div class="booker__take">
              <b>You leave with</b>
              <ul>
                <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>A one-page automation roadmap</li>
                <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>A time and cost saving estimate</li>
                <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Clear next steps, even if you build it yourself</li>
              </ul>
            </div>
            <figure class="booker__quote">
              <blockquote>“We found 18 hours a week on the first call. Two weeks later our onboarding ran by itself.”</blockquote>
              <figcaption><span class="person__av av-a" aria-hidden="true">SJ</span><span><b>Sarah Jenkins</b>COO, Nexora</span></figcaption>
            </figure>
          </aside>

          <!-- Right: booking wizard -->
          <div class="wizard-card booker__card reveal d-1">
            <ol class="booker__track" data-wizard-track>
              <li class="is-active"><span>1</span>About you</li>
              <li><span>2</span>Business</li>
              <li><span>3</span>Goals</li>
              <li><span>4</span>Date &amp; time</li>
            </ol>
            <form action="contact.php" method="post" data-wizard novalidate>
              <input type="hidden" name="form_name" value="Strategy Call Booking">
              <input type="hidden" id="selectedBookingDate" name="booking_date" value="">
              <input type="hidden" id="selectedBookingTime" name="booking_time" value="10:00 AM">

              <!-- Step 1: About you -->
              <fieldset class="wizard-step is-active">
                <legend class="booker__legend">Tell us who you are</legend>
                <p class="booker__hint">We use this to send your calendar invite.</p>
                <div class="form-row">
                  <div class="form-group">
                    <label for="wizName">Full name *</label>
                    <input class="form-control" type="text" id="wizName" name="name" placeholder="Alex Morgan" autocomplete="name" required>
                  </div>
                  <div class="form-group">
                    <label for="wizEmail">Work email *</label>
                    <input class="form-control" type="email" id="wizEmail" name="email" placeholder="alex@company.com" autocomplete="email" required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label for="wizCompany">Company *</label>
                    <input class="form-control" type="text" id="wizCompany" name="company" placeholder="Acme Inc." autocomplete="organization" required>
                  </div>
                  <div class="form-group">
                    <label for="wizWebsite">Website</label>
                    <input class="form-control" type="url" id="wizWebsite" name="website" placeholder="https://acme.com">
                  </div>
                </div>
                <div class="booker__nav">
                  <button class="btn-x btn-x--accent" type="button" data-wizard-next>Next: Your Business<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>

              <!-- Step 2: Business -->
              <fieldset class="wizard-step">
                <legend class="booker__legend">About your business</legend>
                <p class="booker__hint">So we can bring examples from your industry.</p>
                <div class="form-group">
                  <label for="wizIndustry">Industry *</label>
                  <select class="form-select" id="wizIndustry" name="industry" required>
                    <option value="" selected disabled>Choose your industry</option>
                    <option value="Software">Software &amp; SaaS</option>
                    <option value="E-commerce">E-commerce &amp; retail</option>
                    <option value="Healthcare">Healthcare &amp; clinics</option>
                    <option value="Real estate">Real estate</option>
                    <option value="Finance and legal">Finance, insurance &amp; legal</option>
                    <option value="Agency">Agencies &amp; professional services</option>
                    <option value="Logistics">Logistics &amp; operations</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
                <fieldset class="choice choice--sm">
                  <legend>Team size *</legend>
                  <div class="choice__list">
                    <label><input type="radio" name="team_size" value="1-10" required><span>1–10</span></label>
                    <label><input type="radio" name="team_size" value="11-50"><span>11–50</span></label>
                    <label><input type="radio" name="team_size" value="51-200"><span>51–200</span></label>
                    <label><input type="radio" name="team_size" value="200+"><span>200+</span></label>
                  </div>
                </fieldset>
                <fieldset class="choice choice--sm">
                  <legend>Monthly budget</legend>
                  <div class="choice__list">
                    <label><input type="radio" name="budget" value="Under $1k"><span>Under $1k</span></label>
                    <label><input type="radio" name="budget" value="$1k-$5k"><span>$1k–$5k</span></label>
                    <label><input type="radio" name="budget" value="$5k-$10k"><span>$5k–$10k</span></label>
                    <label><input type="radio" name="budget" value="$10k+"><span>$10k+</span></label>
                  </div>
                </fieldset>
                <div class="booker__nav">
                  <button class="btn-x btn-x--ghost booker__back" type="button" data-wizard-prev><span class="btn-x__icon"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i></span>Back</button>
                  <button class="btn-x btn-x--accent" type="button" data-wizard-next>Next: Your Goals<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>

              <!-- Step 3: Goals -->
              <fieldset class="wizard-step">
                <legend class="booker__legend">What do you want to fix?</legend>
                <p class="booker__hint">Pick everything that applies.</p>
                <fieldset class="choice">
                  <legend>Goals</legend>
                  <div class="choice__list">
                    <label><input type="checkbox" name="goals[]" value="Save team time"><span><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>Save team time</span></label>
                    <label><input type="checkbox" name="goals[]" value="Cut costs"><span><i class="ic ic-wallet-money-linear" aria-hidden="true"></i>Cut costs</span></label>
                    <label><input type="checkbox" name="goals[]" value="24/7 support"><span><i class="ic ic-headphones-round-linear" aria-hidden="true"></i>24/7 support</span></label>
                    <label><input type="checkbox" name="goals[]" value="Faster lead response"><span><i class="ic ic-user-plus-linear" aria-hidden="true"></i>Faster lead replies</span></label>
                  </div>
                </fieldset>
                <div class="form-group">
                  <label for="wizChallenge">Your biggest manual task right now *</label>
                  <textarea class="form-control" id="wizChallenge" name="biggest_task" rows="3" placeholder="For example: invoicing takes 6 hours every Friday." required></textarea>
                </div>
                <div class="booker__nav">
                  <button class="btn-x btn-x--ghost booker__back" type="button" data-wizard-prev><span class="btn-x__icon"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i></span>Back</button>
                  <button class="btn-x btn-x--accent" type="button" data-wizard-next>Next: Pick a Time<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>

              <!-- Step 4: Date and time -->
              <fieldset class="wizard-step">
                <legend class="booker__legend">Pick a date and time</legend>
                <p class="booker__hint"><i class="ic ic-global-linear" aria-hidden="true"></i>Times shown in Pacific Time (PT).</p>
                <div class="booker__cal">
                  <div class="booker__cal-head"><b data-cal-label>Next two weeks</b><span>Weekdays only</span></div>
                  <div class="booker__days" aria-hidden="true"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                  <div class="booker__dates" data-cal role="group" aria-label="Available dates"></div>
                </div>
                <div class="booker__slots" role="group" aria-label="Available times">
                  <button class="time-slot" type="button" data-time="9:00 AM" aria-pressed="false">9:00 AM</button>
                  <button class="time-slot is-active" type="button" data-time="10:00 AM" aria-pressed="true">10:00 AM</button>
                  <button class="time-slot" type="button" data-time="11:30 AM" aria-pressed="false">11:30 AM</button>
                  <button class="time-slot" type="button" data-time="2:00 PM" aria-pressed="false">2:00 PM</button>
                  <button class="time-slot" type="button" data-time="3:30 PM" aria-pressed="false">3:30 PM</button>
                  <button class="time-slot" type="button" data-time="4:30 PM" aria-pressed="false">4:30 PM</button>
                </div>
                <p class="booker__summary"><i class="ic ic-calendar-mark-linear" aria-hidden="true"></i><span>Your call: <b data-wizard-summary>Choose a date</b> PT</span></p>
                <div class="booker__nav">
                  <button class="btn-x btn-x--ghost booker__back" type="button" data-wizard-prev><span class="btn-x__icon"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i></span>Back</button>
                  <button class="btn-x btn-x--accent" type="submit">Confirm Booking<span class="btn-x__icon"><i class="ic ic-check-read-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>
              <p class="form-msg" data-form-msg aria-live="polite"></p>
            </form>

            <!-- Shown after a successful booking -->
            <div class="booking-success-box booker__done" tabindex="-1" aria-live="polite">
              <span class="booker__done-ico"><i class="ic ic-check-read-linear" aria-hidden="true"></i></span>
              <h3>You’re booked in!</h3>
              <p>Your calendar invite and video link are on their way to your inbox. David will look at your answers before the call.</p>
              <a class="btn-x btn-x--ghost" href="index.html">Back to Home<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Booking Section End ===== -->

    <!-- ===== Results Section Start ===== -->
    <section class="sec sec--surface" id="results">
      <div class="wrap">
        <div class="sec-head">
          <div class="reveal">
            <span class="eyebrow">After the call</span>
            <h2>One call, <span class="serif">real results</span></h2>
          </div>
          <p class="reveal d-1">Most clients go from strategy call to their first live automation in about two weeks.</p>
        </div>
        <div class="callwins">
          <figure class="callwin reveal">
            <span class="callwin__num"><s>3 days</s><i class="ic ic-arrow-right-linear" aria-hidden="true"></i><b>45 min</b></span>
            <span class="callwin__what">Customer onboarding time</span>
            <blockquote>“The call gave us the exact plan we needed. Onboarding now takes 45 minutes instead of three days.”</blockquote>
            <figcaption><span class="person__av av-b" aria-hidden="true">TW</span><span><b>Tom Walsh</b>Founder, Quantix</span></figcaption>
          </figure>
          <figure class="callwin callwin--dark reveal d-1">
            <span class="callwin__num"><s>0%</s><i class="ic ic-arrow-right-linear" aria-hidden="true"></i><b>40%</b></span>
            <span class="callwin__what">Inbound calls handled by AI</span>
            <blockquote>“Two weeks after our session the voice agent was live. It now answers four in ten calls on its own.”</blockquote>
            <figcaption><span class="person__av av-a" aria-hidden="true">RM</span><span><b>Rachel Moore</b>VP Operations, Orbita</span></figcaption>
          </figure>
          <figure class="callwin reveal d-2">
            <span class="callwin__num"><s>6h</s><i class="ic ic-arrow-right-linear" aria-hidden="true"></i><b>20 min</b></span>
            <span class="callwin__what">Weekly invoice chasing</span>
            <blockquote>“We came in with one painful task and left with a roadmap for five. The first paid for itself in a month.”</blockquote>
            <figcaption><span class="person__av av-c" aria-hidden="true">NP</span><span><b>Nina Patel</b>Finance Lead, Brightlane</span></figcaption>
          </figure>
        </div>
      </div>
    </section>
    <!-- ===== Results Section End ===== -->

    <!-- ===== FAQ Section Start ===== -->
    <section class="sec" id="faq">
      <div class="wrap">
        <div class="faq-grid">
          <div class="reveal">
            <span class="eyebrow">Good to know</span>
            <h2>About the <span class="serif">call</span></h2>
            <p>Still unsure? These are the questions people ask before booking.</p>
            <div class="help-card">
              <div class="help-card__top">
                <span class="help-card__avatars" aria-hidden="true"><span class="person__av av-a">DC</span><span class="person__av av-b">SM</span><span class="person__av av-c">SL</span></span>
                <span class="help-card__status"><span class="dot"></span>Online now</span>
              </div>
              <h3>Rather write to us?</h3>
              <p>Send a message and we will reply within one business day.</p>
              <a class="btn-x btn-x--accent" href="contact.html">Contact Us<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            </div>
          </div>
          <div class="faq faq--cards reveal d-1">
            <details class="faq__item" open><summary><span class="faq__num">01</span><span class="faq__q">Is the call really free, with no sales pitch?</span></summary><p>Yes. We spend the 30 minutes on your workflows. You keep the roadmap whether you build it with us, in-house or not at all.</p></details>
            <details class="faq__item"><summary><span class="faq__num">02</span><span class="faq__q">Who will I talk to?</span></summary><p>A senior automation specialist who builds live systems every week, never a script-reading salesperson.</p></details>
            <details class="faq__item"><summary><span class="faq__num">03</span><span class="faq__q">How should I prepare?</span></summary><p>Bring your two or three most repetitive weekly tasks and a list of the tools your team uses. That is all.</p></details>
            <details class="faq__item"><summary><span class="faq__num">04</span><span class="faq__q">Can I reschedule?</span></summary><p>Of course. Every invite has a reschedule link, and you can move the call up to an hour before it starts.</p></details>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== FAQ Section End ===== -->

    <!-- ===== Big Marquee Start ===== -->
    <a class="big-marquee" href="#booking" aria-label="Pick a time for your free call">
      <span class="marquee" aria-hidden="true">
        <span class="marquee__track"><span>Free 30-min strategy call</span><i class="ic ic-star-shine-bold"></i><span>Your top 3 automations</span><i class="ic ic-star-shine-bold"></i><span>No sales pitch</span><i class="ic ic-star-shine-bold"></i></span>
        <span class="marquee__track"><span>Free 30-min strategy call</span><i class="ic ic-star-shine-bold"></i><span>Your top 3 automations</span><i class="ic ic-star-shine-bold"></i><span>No sales pitch</span><i class="ic ic-star-shine-bold"></i></span>
      </span>
    </a>
    <!-- ===== Big Marquee End ===== -->
  </main>

  <?php include 'footer.php'; ?>