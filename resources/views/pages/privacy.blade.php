@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Banner Section Start ===== -->
    <section class="pb2 pb2--compact">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">PRIVACY</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Privacy Policy</li></ol>
          <h1 class="reveal d-1">Privacy <span class="serif scribble">Policy<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Your privacy matters. Learn how we collect, use and protect your personal information.</p>
          <ul class="legal__meta reveal d-3">
            <li><i class="ic ic-calendar-linear" aria-hidden="true"></i>Updated 22 December 2026</li>
            <li><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>6 min read</li>
          </ul>
        </div>
      </div>
    </section>
    <!-- ===== Banner Section End ===== -->

    <!-- ===== Summary Section Start ===== -->
    <section class="sec sec--tight">
      <div class="wrap">
        <div class="legal-sum">
          <div class="legal-sum__head reveal">
            <span class="eyebrow">The short version</span>
            <h2>Three principles we <span class="serif">follow</span></h2>
          </div>
          <article class="legal-sum__card reveal d-1">
            <span class="legal-sum__ico"><i class="ic ic-shield-check-linear" aria-hidden="true"></i></span>
            <h3>Your privacy comes first</h3>
            <p>We aim to keep your personal information secure and handle it responsibly.</p>
          </article>
          <article class="legal-sum__card legal-sum__card--dark reveal d-2">
            <span class="legal-sum__ico"><i class="ic ic-cpu-linear" aria-hidden="true"></i></span>
            <h3>Responsible use of AI</h3>
            <p>We consider privacy and data protection when developing intelligent solutions.</p>
          </article>
          <article class="legal-sum__card reveal d-3">
            <span class="legal-sum__ico"><i class="ic ic-refresh-linear" aria-hidden="true"></i></span>
            <h3>You control your data</h3>
            <p>You can request access, correction or deletion of your personal information.</p>
          </article>
        </div>
      </div>
    </section>
    <!-- ===== Summary Section End ===== -->

    <!-- ===== Policy Section Start ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="legal">
          <aside class="legal__side">
            <nav class="legal__tabs" aria-label="Legal pages">
              <a class="is-active" href="{{ route('privacy') }}" aria-current="page">Privacy</a>
              <a href="{{ route('terms') }}">Terms</a>
            </nav>
            <nav class="legal__toc" aria-label="On this page" data-toc>
              <b>On this page</b>
              <a href="#who">Who we are</a>
              <a href="#collect">What we collect</a>
              <a href="#use">How we use it</a>
              <a href="#ai">AI and your data</a>
              <a href="#share">Who we share it with</a>
              <a href="#security">How we protect it</a>
              <a href="#keep">How long we keep it</a>
              <a href="#rights">Your rights</a>
              <a href="#cookies">Cookies</a>
              <a href="#contact">Contact us</a>
            </nav>
          </aside>

          <article class="legal__body">
            <section id="who">
              <h2><span>01</span>Who we are</h2>
              <p>SaveHours UK LTD (“SaveHours”, “we”, “us” or “our”) is a UK-based technology company focused on developing innovative digital products and delivering AI, automation, software development, cybersecurity, CRM and ERP solutions.</p>
              <p>We are responsible for the personal information we collect through our company website, enquiries and business activities. This policy explains how we handle that information under the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018.</p>
              <p>Our individual digital products may have additional privacy notices explaining how personal information is processed within those products.</p>
            </section>
            <section id="collect">
              <h2><span>02</span>What we collect</h2>
              <p>We collect personal information when you interact with our website, contact our team, apply for a vacancy or use our services. This may include:</p>
              <ul class="legal__list">
                <li><b>Contact information:</b> Your name, email address, telephone number and company details.</li>
                <li><b>Project information:</b> Business requirements, project budgets, technical requirements and information you provide during consultations.</li>
                <li><b>Recruitment information:</b> Your CV, qualifications, employment history and other information you provide when applying for a position.</li>
                <li><b>Technical information:</b> IP address, browser type, device information and website access logs.</li>
                <li><b>Communication information:</b> Enquiries, correspondence, feedback and newsletter preferences.</li>
              </ul>
            </section>
            <section id="use">
              <h2><span>03</span>How we use it</h2>
              <p>We use personal information to respond to enquiries, arrange consultations, develop and deliver technology solutions, provide customer support, process job applications, manage business relationships and maintain the security of our website.</p>
              <p>Our lawful bases for processing information include performing contracts, taking steps towards a contract at your request, complying with legal obligations and pursuing legitimate business interests such as responding to enquiries and maintaining secure systems.</p>
              <p>Where consent is required, including for certain marketing communications, we will ask for it. You can withdraw your consent or unsubscribe from marketing communications at any time.</p>
            </section>
            <section id="ai">
              <h2><span>04</span>AI and your data</h2>
              <div class="legal__note">
                <i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i>
                <p><b>Responsible AI development.</b> We aim to develop AI-powered products and services that respect personal privacy, minimise unnecessary data collection and protect confidential information.</p>
              </div>
              <p>Where our solutions use third-party AI providers, data processing, storage and retention arrangements depend on the provider and the agreed service requirements.</p>
              <p>When processing personal information on behalf of a business customer, we follow the agreed contractual instructions and applicable data protection requirements.</p>
            </section>
            <section id="share">
              <h2><span>05</span>Who we share it with</h2>
              <p>We may share relevant information with trusted third-party providers that support our business, including website hosting, cloud infrastructure, email services, software platforms, payment providers and professional advisers.</p>
              <p>Information may also be disclosed where necessary to comply with legal or regulatory obligations.</p>
              <p>Where personal information is transferred outside the United Kingdom, we must ensure that appropriate safeguards are in place as required by applicable data protection legislation. You may contact us for further information about these safeguards.</p>
            </section>
            <section id="security">
              <h2><span>06</span>How we protect it</h2>
              <p>We take appropriate technical and organisational measures to protect personal information against unauthorised access, misuse, loss, disclosure or alteration.</p>
              <p>Our approach includes secure system configuration, access controls and appropriate security measures based on the nature of the information being processed. However, no online system can guarantee absolute security.</p>
            </section>
            <section id="keep">
              <h2><span>07</span>How long we keep it</h2>
              <p>We retain personal information only for as long as reasonably necessary for the purposes for which it was collected.</p>
              <p>Enquiry information is retained according to the nature of the business relationship. Recruitment information is retained for recruitment and necessary record-keeping purposes. Project information is retained according to contractual requirements, while financial records are retained in accordance with applicable legal obligations.</p>
              <p>Information that is no longer required will be securely deleted or anonymised, subject to any applicable legal requirements.</p>
            </section>
            <section id="rights">
              <h2><span>08</span>Your rights</h2>
              <p>Under UK data protection legislation, you have certain rights regarding your personal information, subject to applicable conditions and exceptions:</p>
              <ul class="legal__chips">
                <li>Access your data</li>
                <li>Correct your data</li>
                <li>Request deletion</li>
                <li>Data portability</li>
                <li>Restrict processing</li>
                <li>Object to processing</li>
                <li>Withdraw consent</li>
                <li>Stop marketing</li>
              </ul>
              <p>You can exercise your rights by contacting us using the email address below. We aim to respond within the applicable statutory time limits.</p>
              <p>You also have the right to raise a complaint with the Information Commissioner's Office (ICO), the UK's data protection regulator, at <a href="https://ico.org.uk/" target="_blank" rel="noopener">www.ico.org.uk</a>.</p>
            </section>
            <section id="cookies">
              <h2><span>09</span>Cookies</h2>
              <p>Our website may use cookies and similar technologies to support essential website functionality, security and performance.</p>
              <p>Where we use cookies or similar technologies that require consent, we will provide information about their purpose and request your consent before using them.</p>
              <p>You can manage or disable cookies through your browser settings. Disabling certain cookies may affect website functionality.</p>
            </section>
            <section id="contact">
              <h2><span>10</span>Contact us</h2>
              <p>If you have questions about this Privacy Policy, wish to exercise your data protection rights or have concerns about how your information is handled, please contact us.</p>
              <div class="legal__contact">
                <span class="person__av av-c" aria-hidden="true">SH</span>
                <div><b>SaveHours UK LTD</b><span>Privacy &amp; Data Protection</span></div>
                <a class="btn-x btn-x--accent" href="mailto:contact@savehours.co.uk">contact@savehours.co.uk<span class="btn-x__icon"><i class="ic ic-letter-linear" aria-hidden="true"></i></span></a>
              </div>
            </section>
          </article>
        </div>
      </div>
    </section>
    <!-- ===== Policy Section End ===== -->
  </main>
@endsection
