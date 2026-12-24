@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">ANSWERS</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">FAQ</li></ol>
          <h1 class="reveal d-1">Frequently Asked <span class="serif scribble">Questions<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Everything you need to know about SaveHours. Real answers on how we build, deploy, price, and secure your automated business systems.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="#questions">Browse Answers<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="{{ route('contact') }}">Ask Us Directly<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/team-2.jpg') }}" alt="Team member portrait" width="200" height="200" loading="lazy"><img src="{{ asset('assets/images/team-3.jpg') }}" alt="Team member portrait" width="200" height="200" loading="lazy"><img src="{{ asset('assets/images/team-4.jpg') }}" alt="Team member portrait" width="1000" height="1500" loading="lazy"></span><span><span class="stars" aria-hidden="true">★★★★★</span> <b>100%</b> transparency on security &amp; pricing</span></div>
        </div>
        <div class="pbv pbv--ask reveal d-2" aria-hidden="true">
          <span class="ask2__mark">?</span>
          <div class="ask2">
            <div class="ask2__search"><i class="ic ic-magnifer-linear"></i><div class="ask2__ticker"><ul><li>How fast can we start?</li><li>Is my data safe?</li><li>Do I need technical skills?</li><li>Can I cancel any time?</li><li>How fast can we start?</li></ul></div><span class="ask2__kbd">Enter</span></div>
            <div class="ask2__answer"><span class="ask2__badge"><i class="ic ic-check-circle-bold"></i>Answered in plain English</span><div class="ask2__answers"><ul><li>Most clients go live in <b>2–4 weeks</b>. We do the setup for you.</li><li>Yes. It’s encrypted and <b>never used</b> to train public AI models.</li><li><b>None needed.</b> We build it, you just review the results.</li><li>Yes. Monthly plans end with <b>30 days’ notice</b>, no lock-in.</li><li>Most clients go live in <b>2–4 weeks</b>. We do the setup for you.</li></ul></div><span class="ask2__meta"><i class="ic ic-chat-round-like-linear"></i>Helpful for 1,240 people</span></div>
            <ul class="ask2__chips"><li>Pricing</li><li>Security</li><li>Setup</li><li>Support</li></ul>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Page Banner Section End ===== -->

    <!-- ===== FAQ Section Start ===== -->
    <section class="sec" id="questions">
      <div class="wrap">
        <div class="faqx">
          <aside class="faqx__side">
            <div class="faqx__search">
              <label class="visually-hidden" for="faqSearch">Search questions</label>
              <i class="ic ic-magnifer-linear" aria-hidden="true"></i>
              <input type="search" id="faqSearch" placeholder="Search questions…" autocomplete="off">
            </div>
            <nav class="faqx__nav" aria-label="Question topics" data-toc>
              <a href="#general"><i class="ic ic-stars-minimalistic-linear" aria-hidden="true"></i>General<span>4</span></a>
              <a href="#services-faq"><i class="ic ic-widget-4-linear" aria-hidden="true"></i>Services<span>4</span></a>
              <a href="#pricing-faq"><i class="ic ic-tag-price-linear" aria-hidden="true"></i>Pricing &amp; billing<span>4</span></a>
              <a href="#security-faq"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i>Security &amp; data<span>4</span></a>
            </nav>
            <div class="help-card faqx__help">
              <div class="help-card__top">
                <span class="help-card__avatars" aria-hidden="true"><span class="person__av av-a">SM</span><span class="person__av av-b">DC</span><span class="person__av av-c">SL</span></span>
                <span class="help-card__status"><span class="dot"></span>Online now</span>
              </div>
              <h2 class="help-card__title">Can’t find it?</h2>
              <p>Ask a real person. Average reply: 30 minutes.</p>
              <a class="btn-x btn-x--accent" href="{{ route('contact') }}">Ask a Question<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            </div>
          </aside>

          <div class="faqx__main">
            <div class="faqx__group" id="general">
              <div class="faqx__head"><span class="faqx__ico"><i class="ic ic-stars-minimalistic-linear" aria-hidden="true"></i></span><h2>General</h2></div>
              <div class="faq faq--cards">
                <details class="faq__item" open><summary><span class="faq__num">01</span><span class="faq__q">What is AI automation?</span></summary><p>It is software that does repetitive work for you. Unlike simple scripts, AI agents can read messy inputs such as emails, invoices and chats, decide what to do, and act in your tools.</p></details>
                <details class="faq__item"><summary><span class="faq__num">02</span><span class="faq__q">Who is SaveHours for?</span></summary><p>Small and mid-sized businesses, agencies and growing teams that want to get more done without hiring for every repetitive task.</p></details>
                <details class="faq__item"><summary><span class="faq__num">03</span><span class="faq__q">Do I need technical skills?</span></summary><p>No. We handle the setup, testing and monitoring. Your team simply sees the results in a clear dashboard and approves anything important.</p></details>
                <details class="faq__item"><summary><span class="faq__num">04</span><span class="faq__q">How fast can we start?</span></summary><p>Most clients have their first automation live within two to four weeks of the strategy call.</p></details>
              </div>
            </div>

            <div class="faqx__group" id="services-faq">
              <div class="faqx__head"><span class="faqx__ico"><i class="ic ic-widget-4-linear" aria-hidden="true"></i></span><h2>Services</h2></div>
              <div class="faq faq--cards">
                <details class="faq__item"><summary><span class="faq__num">05</span><span class="faq__q">What is the difference between a chatbot and an AI agent?</span></summary><p>A chatbot answers questions. An agent takes action: it can check your CRM, book a meeting, update a record or send an invoice.</p></details>
                <details class="faq__item"><summary><span class="faq__num">06</span><span class="faq__q">Can you build something custom for us?</span></summary><p>Yes, that is most of our work. If you have special software, terms or rules, we build agents around the way you already work.</p></details>
                <details class="faq__item"><summary><span class="faq__num">07</span><span class="faq__q">Which tools do you work with?</span></summary><p>More than 100: popular CRMs, help desks, accounting tools, online stores, spreadsheets, databases, and anything with a modern API.</p></details>
                <details class="faq__item"><summary><span class="faq__num">08</span><span class="faq__q">Do you offer voice agents?</span></summary><p>Yes. Our voice agents answer calls, book appointments and pass tricky calls to your team, day and night.</p></details>
              </div>
            </div>

            <div class="faqx__group" id="pricing-faq">
              <div class="faqx__head"><span class="faqx__ico"><i class="ic ic-tag-price-linear" aria-hidden="true"></i></span><h2>Pricing &amp; billing</h2></div>
              <div class="faq faq--cards">
                <details class="faq__item"><summary><span class="faq__num">09</span><span class="faq__q">Is there a free trial?</span></summary><p>We start with a free 30-minute strategy call. After launch, every plan has a 30-day money-back guarantee.</p></details>
                <details class="faq__item"><summary><span class="faq__num">10</span><span class="faq__q">Is there a setup fee?</span></summary><p>Not on the Starter and Growth plans. Setup is included in your monthly price.</p></details>
                <details class="faq__item"><summary><span class="faq__num">11</span><span class="faq__q">How can I pay?</span></summary><p>By card, bank transfer, or invoice for yearly and enterprise plans.</p></details>
                <details class="faq__item"><summary><span class="faq__num">12</span><span class="faq__q">Can I cancel or change plans?</span></summary><p>Yes. Monthly plans have no long contracts. Upgrade, downgrade or cancel with 30 days’ notice.</p></details>
              </div>
            </div>

            <div class="faqx__group" id="security-faq">
              <div class="faqx__head"><span class="faqx__ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><h2>Security &amp; data</h2></div>
              <div class="faq faq--cards">
                <details class="faq__item"><summary><span class="faq__num">13</span><span class="faq__q">Is my business data safe?</span></summary><p>Yes. Data is encrypted in transit and at rest, access is limited and logged, and we are audited every year.</p></details>
                <details class="faq__item"><summary><span class="faq__num">14</span><span class="faq__q">Is my data used to train AI models?</span></summary><p>Never. We use business AI accounts with zero data retention, so your data is not stored or reused by the provider.</p></details>
                <details class="faq__item"><summary><span class="faq__num">15</span><span class="faq__q">What if something breaks?</span></summary><p>We monitor every workflow around the clock. If a tool changes or goes down, our engineers are alerted right away and fix it.</p></details>
                <details class="faq__item"><summary><span class="faq__num">16</span><span class="faq__q">Can you connect to old or in-house software?</span></summary><p>Yes. We connect to in-house databases, older systems and private portals through secure, permission-controlled links.</p></details>
              </div>
            </div>

            <div class="faqx__empty" data-faq-empty hidden>
              <span class="faqx__ico"><i class="ic ic-magnifer-linear" aria-hidden="true"></i></span>
              <div><b>No questions match your search.</b>Try another word, or <a href="{{ route('contact') }}">ask us directly</a>.</div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== FAQ Section End ===== -->

    <!-- ===== Shared CTA Section Start ===== -->
    <section class="sec pt-0">
      <div class="wrap">
        <div class="cta2 reveal">
          <span class="cta2__word" aria-hidden="true">ASK US</span>
          <div class="cta2__main">
            <span class="cta2__kicker"><span class="dot" aria-hidden="true"></span>Still curious?</span>
            <h2>Get answers for your own business</h2>
            <p>Every business is different. On a free 30-minute call we answer your questions with your tools and your numbers in front of us.</p>
            <div class="cta2__actions">
              <a class="btn-x btn-x--accent" href="{{ route('book-call') }}">Book a Free Call<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
              <a class="cta2__link" href="{{ route('contact') }}"><i class="ic ic-letter-linear" aria-hidden="true"></i>Send a message</a>
            </div>
            <ul class="cta2__perks">
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Plain answers</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>Real engineers</li>
              <li><i class="ic ic-check-circle-bold" aria-hidden="true"></i>No sales pressure</li>
            </ul>
          </div>
          <div class="cta2__side">
            <div class="cta2__chat" aria-hidden="true">
              <div class="cta2__chat-head"><span class="person__av av-b">SM</span><span><b>Sarah Mitchell · Head of AI</b><span class="cta2__online"><span class="dot"></span>Online · SaveHours Team</span></span></div>
              <p class="cta2__msg">Any question we can answer for you?</p>
              <p class="cta2__msg cta2__msg--me">Will an agent work with our old order system?</p>
              <p class="cta2__msg">Most likely, yes. Show me on a call and I’ll tell you in 10 minutes.</p>
              <span class="cta2__typing"><i></i><i></i><i></i></span>
            </div>
            <a class="spin-badge cta2__badge" href="{{ route('book-call') }}" aria-label="Book a free call">
              <svg viewBox="0 0 128 128" aria-hidden="true"><defs><path id="ctaBadge" d="M64,64 m-48,0 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/></defs><text><textPath href="#ctaBadge">ASK AN EXPERT • ASK AN EXPERT • </textPath></text></svg>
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
        <span class="marquee__track"><span>Clear answers</span><i class="ic ic-star-shine-bold"></i><span>Zero jargon</span><i class="ic ic-star-shine-bold"></i><span>100% data privacy</span><i class="ic ic-star-shine-bold"></i></span>
        <span class="marquee__track"><span>Clear answers</span><i class="ic ic-star-shine-bold"></i><span>Zero jargon</span><i class="ic ic-star-shine-bold"></i><span>100% data privacy</span><i class="ic ic-star-shine-bold"></i></span>
      </span>
    </a>
    <!-- ===== Big Marquee End ===== -->
  </main>
@endsection
