  <!-- ===== Header Start ===== -->
  <header class="site-header">
    <div class="site-header__inner">
      <a class="brand" href="{{ route('home') }}" aria-label="SaveHours home">
        <span class="brand__mark">@include('partials.logo-mark')</span>
        SaveHours
      </a>

      <nav class="menu" id="mainMenu" aria-label="Main navigation">
        <ul class="menu__list">

          <li><a class="menu__link{{ request()->routeIs('home') ? ' is-active' : '' }}" href="{{ route('home') }}">Home</a></li>

          <li><a class="menu__link{{ request()->routeIs('about') ? ' is-active' : '' }}" href="{{ route('about') }}">About</a></li>

          <li class="menu__drop">
            <a class="menu__link{{ request()->routeIs('services.*') ? ' is-active' : '' }}" href="{{ route('services.index') }}">Services <i class="ic ic-alt-arrow-down-linear" aria-hidden="true"></i></a>
            <div class="menu__sub menu__sub--list">
              <a href="{{ route('services.ai-automation') }}"><span class="menu__ico"><i class="ic ic-cpu-linear" aria-hidden="true"></i></span><span><b>AI &amp; Automation</b>Make everyday work smarter</span></a>
              <a href="{{ route('services.workflow-automation') }}"><span class="menu__ico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span><b>Workflow Automation</b>Connect apps and automate tasks</span></a>
              <a href="{{ route('services.ai-chat-voice-agents') }}"><span class="menu__ico"><i class="ic ic-chat-round-dots-linear" aria-hidden="true"></i></span><span><b>AI Chat &amp; Voice Agents</b>Automate enquiries and calls</span></a>
              <a href="{{ route('services.software-development') }}"><span class="menu__ico"><i class="ic ic-code-square-linear" aria-hidden="true"></i></span><span><b>Software Development</b>Custom software for your business</span></a>
              <a href="{{ route('services.web-design-development') }}"><span class="menu__ico"><i class="ic ic-pen-new-square-linear" aria-hidden="true"></i></span><span><b>Web Design &amp; Development</b>Modern, professional websites</span></a>
              <a href="{{ route('services.mobile-app-development') }}"><span class="menu__ico"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i></span><span><b>Mobile App Development</b>iOS and Android applications</span></a>
              <a href="{{ route('services.cybersecurity') }}"><span class="menu__ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><span><b>Cybersecurity</b>Protect your business and data</span></a>
              <a href="{{ route('services.crm-erp-solutions') }}"><span class="menu__ico"><i class="ic ic-graph-up-linear" aria-hidden="true"></i></span><span><b>CRM &amp; ERP Solutions</b>Manage customers and operations</span></a>
              <a href="{{ route('services.api-system-integration') }}"><span class="menu__ico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span><b>API &amp; System Integration</b>Connect your business systems</span></a>
              <a href="{{ route('services.index') }}"><span class="menu__ico"><i class="ic ic-layers-linear" aria-hidden="true"></i></span><span><b>All Services</b>Explore everything we offer</span></a>
            </div>
          </li>

          <li><a class="menu__link{{ request()->routeIs('integrations') ? ' is-active' : '' }}" href="{{ route('integrations') }}">Integrations</a></li>

          <li><a class="menu__link{{ request()->routeIs('careers.*') ? ' is-active' : '' }}" href="{{ route('careers.index') }}">Careers</a></li>

          <li><a class="menu__link{{ request()->routeIs('contact', 'book-call') ? ' is-active' : '' }}" href="{{ route('contact') }}">Contact Us</a></li>

        </ul>
      </nav>

      <div class="site-header__actions">
        <a class="btn-x btn-x--accent site-header__cta" href="{{ route('contact') }}">Let's &nbsp; Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
        <button class="menu-toggle" type="button" aria-label="Open menu" aria-controls="mainMenu" aria-expanded="false"><i class="ic ic-hamburger-menu-linear"></i></button>
      </div>
    </div>
  </header>
  <!-- ===== Header End ===== -->
