<?php include 'header.php'; ?>
  <!-- ===== Header End ===== -->

  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">30 MIN</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="index.html">Home</a></li><li aria-current="page">Book a Consultation</li></ol>
          <h1 class="reveal d-1">Book your free <span class="serif scribble">consultation<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Spend 30 minutes with our team to discuss your ideas, understand your business needs and explore technology solutions that save time and support growth.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="#booking">Request a Call<span class="btn-x__icon"><i class="ic ic-arrow-down-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="how-it-works.html">See Our Process<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="assets/images/team-2.jpg" alt="Team member portrait"><img src="assets/images/team-3.jpg" alt="Team member portrait"><img src="assets/images/team-4.jpg" alt="Team member portrait"></span><span><span class="stars" aria-hidden="true">✦</span> <b>Free consultation</b> with no obligation</span></div>
        </div>
        <div class="pbv pbv--cal reveal d-2" aria-hidden="true">
          <div class="dcal">
            <div class="dcal__rings"><i></i><i></i><i></i><i></i></div>
            <div class="dcal__head"><span>Your free consultation</span><b>30 min · Video</b></div>
            <div class="dcal__day"><b>30</b><span>Minutes<small>Example times · UK</small></span></div>
            <ul class="dcal__slots"><li>9:00</li><li class="is-pick">10:00</li><li>11:30</li><li>14:00</li><li class="is-taken">15:30</li><li>16:30</li></ul>
            <div class="dcal__who"><span class="hero-s__faces"><img src="assets/images/team-1.jpg" alt="Team member portrait"><img src="assets/images/team-5.jpg" alt="Team member portrait"></span><span>You + SaveHours Team</span></div>
          </div>
          <div class="clock"><span class="clock__h"></span><span class="clock__m"></span></div>
          <span class="dcal__ok"><i class="ic ic-check-circle-bold"></i>By confirmation</span>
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
              <img src="assets/images/team-1.jpg" alt="Illustrative portrait" width="64" height="64">
              <div>
                <b>Your call with SaveHours</b>
                <span>Technology &amp; Business Solutions</span>
              </div>
              <span class="booker__live"><span class="dot" aria-hidden="true"></span>Free</span>
            </div>
            <ul class="booker__facts">
              <li><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>30 minutes</li>
              <li><i class="ic ic-videocamera-record-linear" aria-hidden="true"></i>Video call</li>
              <li><i class="ic ic-shield-check-linear" aria-hidden="true"></i>No obligation</li>
            </ul>
            <h2>What happens on the call</h2>
            <ol class="booker__steps">
              <li><span>0–5<small>min</small></span><div><b>Your business goals</b>We understand your business, ideas and what you want to achieve.</div></li>
              <li><span>5–20<small>min</small></span><div><b>Explore solutions</b>We discuss your requirements and explore suitable technology solutions.</div></li>
              <li><span>20–30<small>min</small></span><div><b>Plan your next steps</b>We discuss your priorities, potential solutions and the best way forward.</div></li>
            </ol>
            <div class="booker__take">
              <b>You leave with</b>
              <ul>
                <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>A clearer understanding of your options</li>
                <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Personalised technology recommendations</li>
                <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Practical next steps for your project</li>
              </ul>
            </div>
            <figure class="booker__quote">
              <blockquote>“We believe technology should simplify your work, solve real problems and give you more time for what matters.”</blockquote>
              <figcaption><span class="person__av av-a" aria-hidden="true">SH</span><span><b>SaveHours</b>Our Philosophy</span></figcaption>
            </figure>
          </aside>

          <!-- Right: booking wizard -->
          <div class="wizard-card booker__card reveal d-1">
            <ol class="booker__track" data-wizard-track>
              <li class="is-active"><span>1</span>About you</li>
              <li><span>2</span>Business</li>
              <li><span>3</span>Requirements</li>
              <li><span>4</span>Date &amp; time</li>
            </ol>
            <form action="contact.php" method="post" data-wizard novalidate>
              <input type="hidden" name="form_name" value="Strategy Call Booking">
              <input type="hidden" id="selectedBookingDate" name="booking_date" value="">
              <input type="hidden" id="selectedBookingTime" name="booking_time" value="10:00 AM">

              <!-- Step 1: About you -->
              <fieldset class="wizard-step is-active">
                <legend class="booker__legend">Tell us about yourself</legend>
                <p class="booker__hint">We’ll use these details to contact you about your consultation.</p>
                <div class="form-row">
                  <div class="form-group">
                    <label for="wizName">Full name *</label>
                    <input class="form-control" type="text" id="wizName" name="name" placeholder="Your full name" autocomplete="name" required>
                  </div>
                  <div class="form-group">
                    <label for="wizEmail">Email address *</label>
                    <input class="form-control" type="email" id="wizEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label for="wizCompany">Company *</label>
                    <input class="form-control" type="text" id="wizCompany" name="company" placeholder="Your company name" autocomplete="organization" required>
                  </div>
                  <div class="form-group">
                    <label for="wizWebsite">Website</label>
                    <input class="form-control" type="url" id="wizWebsite" name="website" placeholder="https://yourcompany.co.uk">
                  </div>
                </div>
                <div class="booker__nav">
                  <button class="btn-x btn-x--accent" type="button" data-wizard-next>Next: Your Business<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>

              <!-- Step 2: Business -->
              <fieldset class="wizard-step">
                <legend class="booker__legend">About your business</legend>
                <p class="booker__hint">Help us understand your business so we can recommend the right solutions.</p>
                <div class="form-group">
                  <label for="wizIndustry">Industry *</label>
                  <select class="form-select" id="wizIndustry" name="industry" required>
                    <option value="" selected disabled>Choose your industry</option>
                    <option value="Software">Technology &amp; software</option>
                    <option value="E-commerce">E-commerce &amp; retail</option>
                    <option value="Healthcare">Healthcare &amp; medical</option>
                    <option value="Real estate">Property &amp; real estate</option>
                    <option value="Finance and legal">Finance, accounting &amp; legal</option>
                    <option value="Agency">Professional services</option>
                    <option value="Logistics">Logistics &amp; manufacturing</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
                <fieldset class="choice choice--sm">
                  <legend>Company size *</legend>
                  <div class="choice__list">
                    <label><input type="radio" name="team_size" value="1-10" required><span>1–10</span></label>
                    <label><input type="radio" name="team_size" value="11-50"><span>11–50</span></label>
                    <label><input type="radio" name="team_size" value="51-200"><span>51–200</span></label>
                    <label><input type="radio" name="team_size" value="200+"><span>200+</span></label>
                  </div>
                </fieldset>
                <fieldset class="choice choice--sm">
                  <legend>Estimated project budget</legend>
                  <div class="choice__list">
                    <label><input type="radio" name="budget" value="Under £1k"><span>Under £1k</span></label>
                    <label><input type="radio" name="budget" value="£1k-£5k"><span>£1k–£5k</span></label>
                    <label><input type="radio" name="budget" value="£5k-£10k"><span>£5k–£10k</span></label>
                    <label><input type="radio" name="budget" value="£10k+"><span>£10k+</span></label>
                  </div>
                </fieldset>
                <div class="booker__nav">
                  <button class="btn-x btn-x--ghost booker__back" type="button" data-wizard-prev><span class="btn-x__icon"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i></span>Back</button>
                  <button class="btn-x btn-x--accent" type="button" data-wizard-next>Next: Your Requirements<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>

              <!-- Step 3: Goals -->
              <fieldset class="wizard-step">
                <legend class="booker__legend">What can we help you with?</legend>
                <p class="booker__hint">Select the services you are interested in.</p>
                <fieldset class="choice">
                  <legend>Our services</legend>
                  <div class="choice__list">
                    <label><input type="checkbox" name="goals[]" value="AI &amp; Automation"><span><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>AI &amp; Automation</span></label>
                    <label><input type="checkbox" name="goals[]" value="Software Development"><span><i class="ic ic-wallet-money-linear" aria-hidden="true"></i>Software Development</span></label>
                    <label><input type="checkbox" name="goals[]" value="Cybersecurity"><span><i class="ic ic-headphones-round-linear" aria-hidden="true"></i>Cybersecurity</span></label>
                    <label><input type="checkbox" name="goals[]" value="CRM &amp; ERP"><span><i class="ic ic-user-plus-linear" aria-hidden="true"></i>CRM &amp; ERP</span></label>
                  </div>
                </fieldset>
                <div class="form-group">
                  <label for="wizChallenge">Tell us about your project or requirements *</label>
                  <textarea class="form-control" id="wizChallenge" name="biggest_task" rows="3" placeholder="For example: we need a new website, a mobile application or a solution to automate our daily tasks." required></textarea>
                </div>
                <div class="booker__nav">
                  <button class="btn-x btn-x--ghost booker__back" type="button" data-wizard-prev><span class="btn-x__icon"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i></span>Back</button>
                  <button class="btn-x btn-x--accent" type="button" data-wizard-next>Next: Pick a Time<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>

              <!-- Step 4: Date and time -->
              <fieldset class="wizard-step">
                <legend class="booker__legend">Choose your preferred date and time</legend>
                <p class="booker__hint"><i class="ic ic-global-linear" aria-hidden="true"></i>Requested times are in UK time, subject to confirmation.</p>
                <div class="booker__cal">
                  <div class="booker__cal-head"><b data-cal-label>Next two weeks</b><span>Weekdays only</span></div>
                  <div class="booker__days" aria-hidden="true"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                  <div class="booker__dates" data-cal role="group" aria-label="Preferred dates"></div>
                </div>
                <div class="booker__slots" role="group" aria-label="Preferred times">
                  <button class="time-slot" type="button" data-time="9:00 AM" aria-pressed="false">9:00 AM</button>
                  <button class="time-slot is-active" type="button" data-time="10:00 AM" aria-pressed="true">10:00 AM</button>
                  <button class="time-slot" type="button" data-time="11:30 AM" aria-pressed="false">11:30 AM</button>
                  <button class="time-slot" type="button" data-time="2:00 PM" aria-pressed="false">2:00 PM</button>
                  <button class="time-slot" type="button" data-time="3:30 PM" aria-pressed="false">3:30 PM</button>
                  <button class="time-slot" type="button" data-time="4:30 PM" aria-pressed="false">4:30 PM</button>
                </div>
                <p class="booker__summary"><i class="ic ic-calendar-mark-linear" aria-hidden="true"></i><span>Preferred time: <b data-wizard-summary>Choose a date</b> UK</span></p>
                <div class="booker__nav">
                  <button class="btn-x btn-x--ghost booker__back" type="button" data-wizard-prev><span class="btn-x__icon"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i></span>Back</button>
                  <button class="btn-x btn-x--accent" type="submit">Request Consultation<span class="btn-x__icon"><i class="ic ic-check-read-linear" aria-hidden="true"></i></span></button>
                </div>
              </fieldset>
              <p class="form-msg" data-form-msg aria-live="polite"></p>
            </form>

            <!-- Shown after a successful booking -->
            <div class="booking-success-box booker__done" tabindex="-1" aria-live="polite">
              <span class="booker__done-ico"><i class="ic ic-check-read-linear" aria-hidden="true"></i></span>
              <h3>Thank you for your request!</h3>
              <p>Our SaveHours team will review your requirements and contact you by email to confirm your consultation. For any questions, email contact@savehours.co.uk.</p>
              <a class="btn-x btn-x--ghost" href="index.html">Back to Home<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Booking Section End ===== -->

    
    <!-- ===== Big Marquee Start ===== -->
    <a class="big-marquee" href="#booking" aria-label="Pick a time for your free call">
      <span class="marquee" aria-hidden="true">
        <span class="marquee__track"><span>Free 30-min strategy call</span><i class="ic ic-star-shine-bold"></i><span>Your top 3 automations</span><i class="ic ic-star-shine-bold"></i><span>No sales pitch</span><i class="ic ic-star-shine-bold"></i></span>
        <span class="marquee__track"><span>Free 30-min strategy call</span><i class="ic ic-star-shine-bold"></i><span>Your top 3 automations</span><i class="ic ic-star-shine-bold"></i><span>No sales pitch</span><i class="ic ic-star-shine-bold"></i></span>
      </span>
    </a>
    <!-- ===== Big Marquee End ===== -->
  </main>

  <!-- ===== Footer Start ===== -->
<?php include 'footer.php'; ?>