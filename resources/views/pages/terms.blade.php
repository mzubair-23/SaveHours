@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Banner Section Start ===== -->
    <section class="pb2 pb2--compact">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">TERMS</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Terms of Service</li></ol>
          <h1 class="reveal d-1">Terms of <span class="serif scribble">Service<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Clear and transparent terms for using SaveHours products, services and digital solutions.</p>
          <ul class="legal__meta reveal d-3">
            <li><i class="ic ic-calendar-linear" aria-hidden="true"></i>Updated 22 December 2026</li>
            <li><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>5 min read</li>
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
            <h2>What you can <span class="serif">count on</span></h2>
          </div>
          <article class="legal-sum__card reveal d-1">
            <span class="legal-sum__ico"><i class="ic ic-code-square-linear" aria-hidden="true"></i></span>
            <h3>Clear ownership</h3>
            <p>Ownership and licensing arrangements are agreed before your project begins.</p>
          </article>
          <article class="legal-sum__card legal-sum__card--dark reveal d-2">
            <span class="legal-sum__ico"><i class="ic ic-shield-check-linear" aria-hidden="true"></i></span>
            <h3>Transparent pricing</h3>
            <p>Project costs, deliverables and payment terms are clearly communicated.</p>
          </article>
          <article class="legal-sum__card reveal d-3">
            <span class="legal-sum__ico"><i class="ic ic-close-circle-linear" aria-hidden="true"></i></span>
            <h3>Flexible agreements</h3>
            <p>Service agreements are tailored to your requirements and business needs.</p>
          </article>
        </div>
      </div>
    </section>
    <!-- ===== Summary Section End ===== -->

    <!-- ===== Terms Section Start ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="legal">
          <aside class="legal__side">
            <nav class="legal__tabs" aria-label="Legal pages">
              <a href="{{ route('privacy') }}">Privacy</a>
              <a class="is-active" href="{{ route('terms') }}" aria-current="page">Terms</a>
            </nav>
            <nav class="legal__toc" aria-label="On this page" data-toc>
              <b>On this page</b>
              <a href="#agreement">The agreement</a>
              <a href="#services">Our services</a>
              <a href="#payment">Fees and payment</a>
              <a href="#ownership">Who owns what</a>
              <a href="#your-part">Your responsibilities</a>
              <a href="#guarantee">Service commitments</a>
              <a href="#liability">Limits of liability</a>
              <a href="#ending">Ending the agreement</a>
              <a href="#law">Governing law</a>
            </nav>
          </aside>

          <article class="legal__body">
            <section id="agreement">
              <h2><span>01</span>The agreement</h2>
              <p>These Terms of Service apply to the use of the SaveHours UK LTD website and provide general information about our products and services.</p>
              <p>Submitting an enquiry or requesting a consultation does not create an obligation to purchase our services. Commercial projects are subject to an agreed proposal, quotation or service agreement.</p>
              <p>Individual products and services may have additional terms. Where a separately agreed contract differs from these general terms, that contract will take precedence, subject to applicable law.</p>
            </section>
            <section id="services">
              <h2><span>02</span>Our services</h2>
              <p>SaveHours UK LTD provides technology solutions designed to save time, simplify everyday tasks and support business growth.</p>
              <ul class="legal__list">
                <li><b>AI &amp; Automation:</b> Artificial intelligence solutions, workflow automation, AI chatbots and voice assistants.</li>
                <li><b>Software Development:</b> Custom software, website development, mobile applications and API integrations.</li>
                <li><b>Cybersecurity:</b> Security assessments, system protection and cybersecurity solutions within an agreed scope.</li>
                <li><b>CRM &amp; ERP Solutions:</b> Business management systems, customer relationship management and operational integrations.</li>
                <li><b>Digital Products:</b> Software applications and online tools designed for individuals and businesses.</li>
              </ul>
              <p>Project requirements, deliverables, timescales and support arrangements will be agreed before work begins. Any additional requirements or changes to the project scope must be agreed in writing.</p>
            </section>
            <section id="payment">
              <h2><span>03</span>Fees and payment</h2>
              <ul class="legal__list">
                <li><b>Project fees</b> are determined by the agreed scope, complexity and requirements of each project.</li>
                <li><b>Payment schedules</b> may include an initial deposit, milestone payments or recurring subscription fees, as agreed.</li>
                <li><b>Invoices</b> must be paid within the payment period stated in the agreed contract or invoice.</li>
                <li><b>Additional work</b> outside the agreed scope may incur extra charges, subject to prior approval.</li>
                <li><b>Third-party costs</b> such as hosting, software licences and API usage will be identified where applicable.</li>
                <li><b>Taxes</b> including VAT will be applied where legally required. Consumer prices will include applicable taxes and unavoidable charges.</li>
              </ul>
            </section>
            <section id="ownership">
              <h2><span>04</span>Who owns what</h2>
              <div class="legal__note">
                <i class="ic ic-code-square-linear" aria-hidden="true"></i>
                <p><b>Clear intellectual property arrangements.</b> Ownership of custom-developed software, source code, designs and other project deliverables will be defined in the relevant written agreement.</p>
              </div>
              <p>SaveHours retains ownership of its existing software, proprietary products, reusable components, frameworks, tools, branding and general technical knowledge, unless otherwise agreed in writing.</p>
              <p>Clients retain their rights in the information, materials and intellectual property they provide. Third-party software and open-source components remain subject to their respective licence conditions.</p>
              <p>Content, branding and materials published on the SaveHours website may not be reproduced or commercially distributed without appropriate permission, except where permitted by law.</p>
            </section>
            <section id="your-part">
              <h2><span>05</span>Your responsibilities</h2>
              <p>Clients are responsible for providing accurate information, timely feedback and authorised access to the systems and resources necessary to complete agreed work.</p>
              <p>You must ensure that you have the necessary permissions to share information, data and materials with us.</p>
              <p>Our website, products and services must not be used for unlawful activities, unauthorised access, fraud, harassment, distribution of malicious software or infringement of third-party rights.</p>
              <p>Users should review AI-generated outputs before relying on them for important business, financial or personal decisions.</p>
            </section>
            <section id="guarantee">
              <h2><span>06</span>Service commitments</h2>
              <p>We are committed to providing professional technology solutions with reasonable care and skill, in accordance with agreed project requirements.</p>
              <p>While our solutions are designed to improve efficiency, productivity and business operations, specific financial returns, cost savings, performance improvements or business outcomes cannot be guaranteed unless expressly agreed in writing.</p>
              <p>Maintenance, warranties, technical support and service availability commitments will be defined in the applicable service agreement. Nothing in these terms limits your statutory consumer rights.</p>
            </section>
            <section id="liability">
              <h2><span>07</span>Limits of liability</h2>
              <p>Technology systems, software and third-party platforms may experience interruptions, errors or unexpected changes. SaveHours takes reasonable steps to minimise these risks when delivering its services.</p>
              <p>Any applicable limitations of liability for commercial projects will be defined within the relevant service agreement, subject to applicable law.</p>
              <p>Nothing in these terms excludes liability for fraud, death or personal injury caused by negligence, or any other liability that cannot lawfully be excluded or restricted.</p>
              <p>If you are a consumer, your statutory rights under applicable UK consumer protection legislation remain unaffected.</p>
            </section>
            <section id="ending">
              <h2><span>08</span>Ending the agreement</h2>
              <p>Cancellation, termination, refunds and notice periods will be governed by the terms of the relevant project, subscription or service agreement.</p>
              <p>Where an agreement ends, outstanding payments, completed deliverables, account access and the return or deletion of information will be handled in accordance with the agreed contract and applicable law.</p>
              <p>Consumers may have a statutory 14-day cancellation period for qualifying distance contracts, subject to applicable conditions and exceptions. Any applicable cancellation arrangements will be communicated before purchase.</p>
              <p>Personal information will be handled in accordance with our <a href="{{ route('privacy') }}">Privacy Policy</a>.</p>
            </section>
            <section id="law">
              <h2><span>09</span>Governing law</h2>
              <p>These website terms are governed by the law of the United Kingdom jurisdiction in which SaveHours UK LTD has its registered office. Individual commercial agreements may specify their applicable governing law and jurisdiction.</p>
              <p>Where you are a consumer, nothing in these terms prevents you from exercising the mandatory legal protections available to you.</p>
              <p>We aim to resolve concerns professionally and fairly. If you have any questions regarding these Terms of Service, please contact us.</p>
              <div class="legal__contact">
                <span class="person__av av-a" aria-hidden="true">SH</span>
                <div><b>SaveHours UK LTD</b><span>Legal &amp; Business Enquiries</span></div>
                <a class="btn-x btn-x--accent" href="mailto:contact@savehours.co.uk">contact@savehours.co.uk<span class="btn-x__icon"><i class="ic ic-letter-linear" aria-hidden="true"></i></span></a>
              </div>
            </section>
          </article>
        </div>
      </div>
    </section>
    <!-- ===== Terms Section End ===== -->
  </main>
@endsection
