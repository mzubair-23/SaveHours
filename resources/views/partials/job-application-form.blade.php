<h3>Apply for {{ $role }}</h3>
<p>Fill in your details and attach your CV. Our SaveHours team will reply by email.</p>
<form action="{{ route('enquiries.store') }}" method="post" enctype="multipart/form-data" data-ajax novalidate>
  @include('partials.form-guard')
  <input type="hidden" name="form_name" value="Job Application: {{ $role }}">
  <div class="form-row">
    <div class="form-group">
      <label for="applyName">Full name *</label>
      <input class="form-control" type="text" id="applyName" name="name" placeholder="Your full name" autocomplete="name" maxlength="120" required>
    </div>
    <div class="form-group">
      <label for="applyEmail">Email address *</label>
      <input class="form-control" type="email" id="applyEmail" name="email" placeholder="you@example.com" autocomplete="email" maxlength="254" required>
    </div>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label for="applyPhone">Phone</label>
      <input class="form-control" type="tel" id="applyPhone" name="phone" placeholder="Your phone number" autocomplete="tel" maxlength="40">
    </div>
    <div class="form-group">
      <label for="applyLink">LinkedIn or portfolio</label>
      <input class="form-control" type="url" id="applyLink" name="portfolio" placeholder="https://" maxlength="255">
    </div>
  </div>
  <div class="form-group">
    <label for="applyCv">CV (PDF or Word, up to 5 MB) *</label>
    <input class="form-control" type="file" id="applyCv" name="cv" accept=".pdf,.doc,.docx" required>
  </div>
  <div class="form-group">
    <label for="applyWhy">Short introduction *</label>
    <textarea class="form-control" id="applyWhy" name="message" rows="4" placeholder="Tell us about your experience and why this role interests you." maxlength="5000" required></textarea>
  </div>
  <div class="form-check">
    <input type="checkbox" id="applyPrivacy" name="privacy_agree" required>
    <label for="applyPrivacy">I agree to the <a href="{{ route('privacy') }}">Privacy Policy</a>.</label>
  </div>
  <button class="btn-x btn-x--accent" type="submit">Send Application<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></button>
  <p class="form-msg" data-form-msg aria-live="polite"></p>
</form>
