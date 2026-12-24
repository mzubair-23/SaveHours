@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">CONNECT</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Integrations</li></ol>
          <h1 class="reveal d-1">Connect your <span class="serif scribble">business tools<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">Connect your existing applications, automate everyday tasks and keep your business systems working together.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="#directory">Explore Integrations<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="#request-form">Request an Integration<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/essential-profile-2.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/essential-profile-4.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/essential-profile-6.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"></span><span><span class="stars" aria-hidden="true">✦</span> <b>UK-based</b> · Here to help</span></div>
        </div>
        <div class="pbv pbv--plug reveal d-2" aria-hidden="true">
          <svg class="plug__wires" viewBox="0 0 300 300"><path d="M150 150 L50 50 M150 150 L150 50 M150 150 L250 50 M150 150 L50 150 M150 150 L250 150 M150 150 L50 250 M150 150 L150 250 M150 150 L250 250"/></svg>
          <div class="plug">
            <span class="plug__tile"><i class="ic ic-users-group-two-rounded-linear"></i><small>CRM</small></span>
            <span class="plug__tile"><i class="ic ic-letter-linear"></i><small>Email</small></span>
            <span class="plug__tile"><i class="ic ic-card-linear"></i><small>Payments</small></span>
            <span class="plug__tile"><i class="ic ic-calendar-linear"></i><small>Calendar</small></span>
            <span class="plug__core"><i class="ic ic-cpu-linear"></i><b>SaveHours</b></span>
            <span class="plug__tile"><i class="ic ic-chat-round-dots-linear"></i><small>Chat</small></span>
            <span class="plug__tile"><i class="ic ic-database-linear"></i><small>Database</small></span>
            <span class="plug__tile"><i class="ic ic-cart-large-2-linear"></i><small>Store</small></span>
            <span class="plug__tile"><i class="ic ic-document-text-linear"></i><small>Docs</small></span>
          </div>
          <div class="plug__count"><b>8</b>example connection types</div>
        </div>
      </div>
    </section>
    <!-- ===== Page Banner Section End ===== -->

    <!-- ===== Integration Directory Section Start ===== -->
    <section class="sec" id="directory">
      <div class="wrap">
        <div class="sec-head">
          <div class="reveal">
            <span class="eyebrow">Integration Directory</span>
            <h2>Explore <span class="serif">your tools</span></h2>
          </div>
          <p class="reveal d-1">Explore platforms we can assess for custom integration projects. Availability depends on your requirements, account access and supported APIs.</p>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="integ-bar reveal">
          <div class="search-box">
            <label class="visually-hidden" for="integSearch">Search integrations</label>
            <i class="ic ic-magnifer-linear" aria-hidden="true"></i>
            <input type="search" id="integSearch" placeholder="Search integrations by name or category...">
          </div>

          <div class="cat-tabs" data-filters="#integGrid" role="tablist" aria-label="Filter integrations by category">
            <button class="cat-tab is-active" type="button" data-filter="all" aria-pressed="true">All</button>
            <button class="cat-tab" type="button" data-filter="crm" aria-pressed="false">CRM</button>
            <button class="cat-tab" type="button" data-filter="email" aria-pressed="false">Email</button>
            <button class="cat-tab" type="button" data-filter="comm" aria-pressed="false">Communication</button>
            <button class="cat-tab" type="button" data-filter="payments" aria-pressed="false">Finance</button>
            <button class="cat-tab" type="button" data-filter="productivity" aria-pressed="false">Productivity &amp; AI</button>
            <button class="cat-tab" type="button" data-filter="databases" aria-pressed="false">Data &amp; Cloud</button>
            <button class="cat-tab" type="button" data-filter="ecommerce" aria-pressed="false">E-commerce</button>
          </div>
        </div>

        <!-- 16 Integration Cards Grid -->
        <div class="integ-grid" id="integGrid">
          <!-- 1. ERPNext -->
          <article class="icard reveal" data-tags="crm">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-buildings-2-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">CRM &amp; ERP</span>
            </div>
            <h3>ERPNext</h3>
            <p>Connect customer records, invoices, stock and orders with your existing business tools.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> CRM &amp; ERP</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 2. Gmail &amp; Outlook -->
          <article class="icard reveal d-1" data-tags="email">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-letter-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Email</span>
            </div>
            <h3>Gmail &amp; Outlook</h3>
            <p>Link business email with enquiry management, reminders and customer follow-ups.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Email workflows</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 3. Slack &amp; Microsoft Teams -->
          <article class="icard reveal d-2" data-tags="comm">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-chat-round-dots-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Communication</span>
            </div>
            <h3>Slack &amp; Microsoft Teams</h3>
            <p>Send useful business updates, alerts and task notifications to your team channels.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Team alerts</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 4. Stripe &amp; PayPal -->
          <article class="icard reveal d-3" data-tags="payments">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-card-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Finance</span>
            </div>
            <h3>Stripe &amp; PayPal</h3>
            <p>Connect supported payment events with your order, accounting and customer systems.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Payments</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 5. Xero &amp; QuickBooks -->
          <article class="icard reveal" data-tags="payments">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-chart-square-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Finance</span>
            </div>
            <h3>Xero &amp; QuickBooks</h3>
            <p>Explore connections for invoices, customer records and finance workflows.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Accounting</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 6. Google Workspace &amp; Microsoft 365 -->
          <article class="icard reveal d-1" data-tags="productivity">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-clipboard-list-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Productivity</span>
            </div>
            <h3>Google Workspace &amp; Microsoft 365</h3>
            <p>Connect documents, spreadsheets and business productivity tools to everyday workflows.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Office tools</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 7. MySQL &amp; PostgreSQL -->
          <article class="icard reveal d-2" data-tags="databases">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-database-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Databases</span>
            </div>
            <h3>MySQL &amp; PostgreSQL</h3>
            <p>Develop authorised data connections between your applications and business databases.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Data integration</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 8. Shopify &amp; WooCommerce -->
          <article class="icard reveal d-3" data-tags="ecommerce">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-bag-4-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">E-commerce</span>
            </div>
            <h3>Shopify &amp; WooCommerce</h3>
            <p>Link online shop workflows with stock, orders and customer management systems.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Online stores</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 9. n8n, Zapier &amp; Make -->
          <article class="icard reveal" data-tags="productivity">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Automation</span>
            </div>
            <h3>n8n, Zapier &amp; Make</h3>
            <p>Connect compatible applications and automate routine tasks across your business.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Workflows</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 10. Google Drive &amp; OneDrive -->
          <article class="icard reveal d-1" data-tags="databases">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-cloud-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Cloud storage</span>
            </div>
            <h3>Google Drive &amp; OneDrive</h3>
            <p>Explore approved file transfers, document organisation and connected business workflows.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> File sharing</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 11. WhatsApp &amp; SMS -->
          <article class="icard reveal d-2" data-tags="comm">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-chat-line-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Communication</span>
            </div>
            <h3>WhatsApp &amp; SMS</h3>
            <p>Plan messaging integrations for customer enquiries, updates and appointment reminders.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Messaging</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 12. REST APIs &amp; Webhooks -->
          <article class="icard reveal d-3" data-tags="databases">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-code-square-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">APIs</span>
            </div>
            <h3>REST APIs &amp; Webhooks</h3>
            <p>Build tailored connections for compatible software through APIs and event notifications.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Custom integration</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 13. HubSpot &amp; Salesforce -->
          <article class="icard reveal" data-tags="crm">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-users-group-two-rounded-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">CRM</span>
            </div>
            <h3>HubSpot &amp; Salesforce</h3>
            <p>Connect lead and customer workflows with the other applications your business uses.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Sales workflows</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 14. OpenAI, Claude &amp; Gemini -->
          <article class="icard reveal d-1" data-tags="productivity">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-cpu-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Artificial intelligence</span>
            </div>
            <h3>OpenAI, Claude &amp; Gemini</h3>
            <p>Explore AI-powered features for business assistants, document processing and automation.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> AI solutions</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 15. Google &amp; Outlook Calendar -->
          <article class="icard reveal d-2" data-tags="productivity">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-calendar-date-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Productivity</span>
            </div>
            <h3>Google &amp; Outlook Calendar</h3>
            <p>Connect suitable calendars with bookings, reminders and appointment workflows.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Scheduling</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>

          <!-- 16. AWS &amp; Microsoft Azure -->
          <article class="icard reveal d-3" data-tags="databases">
            <div class="icard__top">
              <span class="icard__icon"><i class="ic ic-cloud-linear" aria-hidden="true"></i></span>
              <span class="icard__cat">Cloud platforms</span>
            </div>
            <h3>AWS &amp; Microsoft Azure</h3>
            <p>Plan cloud connections and infrastructure for your business applications and integrations.</p>
            <div class="icard__foot">
              <span class="icard__status"><span class="dot"></span> Cloud services</span>
              <a class="link-x" href="#request-form">Request Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
            </div>
          </article>
        </div>
      </div>
    </section>
    <!-- ===== Integration Directory Section End ===== -->

    <!-- ===== Custom Integration Section Start ===== -->
    <section class="sec pt-0" id="request-form">
      <div class="wrap">
        <div class="devband reveal">
          <div class="devband__text">
            <span class="eyebrow">Custom connectors</span>
            <h2>Ready to <span class="serif">connect your tools?</span></h2>
            <p>Tell us which systems you want to connect and the task you want to simplify. We’ll review the requirements and suggest the next steps.</p>
            <a class="link-x" href="{{ route('services.api-system-integration') }}">API &amp; System Integration <i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>
          </div>
          <div class="form-card devband__form">
            <h3>Request an integration</h3>
            <p>Tell us which tools you use and what you would like to connect. We’ll review your requirements.</p>
            <form action="{{ route('enquiries.store') }}" method="post" data-ajax>
              @include('partials.form-guard')
              <input type="hidden" name="form_name" value="Integration Request">
              <div class="form-row">
                <div class="form-group">
                  <label for="reqName">Full name *</label>
                  <input class="form-control" type="text" id="reqName" name="name" placeholder="Your name" autocomplete="name" maxlength="120" required>
                </div>
                <div class="form-group">
                  <label for="reqEmail">Email address *</label>
                  <input class="form-control" type="email" id="reqEmail" name="email" placeholder="you@example.com" autocomplete="email" maxlength="254" required>
                </div>
              </div>
              <div class="form-group">
                <label for="reqTool">Which tools do you want to connect? *</label>
                <input class="form-control" type="text" id="reqTool" name="tool_name" placeholder="e.g. ERPNext and Stripe" maxlength="250" required>
              </div>
              <div class="form-group">
                <label for="reqDesc">What should the integration do? *</label>
                <textarea class="form-control" id="reqDesc" name="message" rows="3" placeholder="For example: update stock when an order is placed." maxlength="3000" required></textarea>
              </div>
              <div class="form-check">
                <input type="checkbox" id="integrationPrivacy" name="privacy_agree" value="1" required>
                <label for="integrationPrivacy">I have read the <a href="{{ route('privacy') }}">Privacy Policy</a>.</label>
              </div>
              <button class="btn-x btn-x--accent" type="submit">Send Request<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></button>
              <p class="form-msg" data-form-msg aria-live="polite"></p>
            </form>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Custom Integration Section End ===== -->

  </main>
@endsection
