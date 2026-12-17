<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="SaveHours - AI Automation Agency php Template. Custom AI agents and automated workflows for growing businesses.">
  <title>SaveHours - AI Automation Agency php Template</title>
  <link rel="icon" href="assets/images/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <!-- ===== Header Start ===== -->
  <header class="site-header">
    <div class="site-header__inner">
      <a class="brand" href="index.php" aria-label="SaveHours home">
        <span class="brand__mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="5" cy="12" r="2.5"/><circle cx="19" cy="5" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M7.5 12h4l5-5.5M11.5 12l5 5.5"/></svg></span>
        SaveHours
      </a>
      <nav class="menu" id="mainMenu" aria-label="Main navigation">
        <ul class="menu__list">
          <!-- <li class="menu__drop"> -->
            <a class="menu__link is-active" href="index.php" aria-current="page">Home </a>
            <!-- <div class="menu__sub menu__sub--demos">
              <a class="demo-pick" href="index.php"><span class="demo-pick__thumb demo-pick__thumb--1" aria-hidden="true"><i></i><i></i><i></i></span><b>Home 1</b><span>Automation Agency</span></a>
              <a class="demo-pick" href="index-2.php"><span class="demo-pick__thumb demo-pick__thumb--2" aria-hidden="true"><i></i><i></i><i></i></span><b>Home 2</b><span>Chat &amp; Voice Agents</span></a>
              <a class="demo-pick" href="index-3.php"><span class="demo-pick__thumb demo-pick__thumb--3" aria-hidden="true"><i></i><i></i><i></i></span><b>Home 3</b><span>AI Consulting</span></a>
            </div> -->
          <!-- </li> -->
          <li><a class="menu__link" href="about.php">About</a></li>
          <li class="menu__drop">
            <a class="menu__link" href="services.php">Services <i class="ic ic-alt-arrow-down-linear" aria-hidden="true"></i></a>
            <div class="menu__sub menu__sub--list">
              <a href="service-custom-ai-agents.php"><span class="menu__ico"><i class="ic ic-cpu-linear" aria-hidden="true"></i></span><span><b>Custom AI Agents</b>Agents that act inside your tools</span></a>
              <a href="service-details.php"><span class="menu__ico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span><b>Workflow Automation</b>Connect apps, remove copy-paste</span></a>
              <a href="service-ai-chatbots.php"><span class="menu__ico"><i class="ic ic-chat-round-dots-linear" aria-hidden="true"></i></span><span><b>AI Chatbots</b>Turn visitors into leads</span></a>
              <a href="service-ai-voice-agents.php"><span class="menu__ico"><i class="ic ic-microphone-3-linear" aria-hidden="true"></i></span><span><b>AI Voice Agents</b>Phone calls, bookings, support</span></a>
              <a href="service-crm-sales-automation.php"><span class="menu__ico"><i class="ic ic-graph-up-linear" aria-hidden="true"></i></span><span><b>CRM &amp; Sales Automation</b>Score leads and follow up</span></a>
              <a href="service-marketing-automation.php"><span class="menu__ico"><i class="ic ic-pen-new-square-linear" aria-hidden="true"></i></span><span><b>Marketing Automation</b>Content, emails and campaigns</span></a>
              <a href="service-document-processing.php"><span class="menu__ico"><i class="ic ic-document-text-linear" aria-hidden="true"></i></span><span><b>Document Processing</b>Invoices, forms and PDFs</span></a>
              <a href="service-ai-analytics-reporting.php"><span class="menu__ico"><i class="ic ic-pie-chart-2-linear" aria-hidden="true"></i></span><span><b>AI Analytics &amp; Reporting</b>Reports that write themselves</span></a>
              <a href="service-custom-ai-development.php"><span class="menu__ico"><i class="ic ic-code-square-linear" aria-hidden="true"></i></span><span><b>Custom AI Development</b>Tailor-made AI tools</span></a>
              <a href="services.php"><span class="menu__ico"><i class="ic ic-layers-linear" aria-hidden="true"></i></span><span><b>All Services</b>See the full service list</span></a>
            </div>
          </li>
          <!-- <li><a class="menu__link" href="use-cases.php">Use Cases</a></li>
          <li><a class="menu__link" href="case-studies.php">Case Studies</a></li>
          <li><a class="menu__link" href="pricing.php">Pricing</a></li> -->
          <!-- <li class="menu__drop">
            <a class="menu__link" href="team.php">Pages <i class="ic ic-alt-arrow-down-linear" aria-hidden="true"></i></a>
            <div class="menu__sub menu__sub--list">
              <a href="team.php"><span class="menu__ico"><i class="ic ic-users-group-rounded-linear" aria-hidden="true"></i></span><span><b>Our Team</b>Meet the people behind SaveHours</span></a>
              <a href="how-it-works.php"><span class="menu__ico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span><b>How It Works</b>5-step journey to automation</span></a>
              <a href="integrations.php"><span class="menu__ico"><i class="ic ic-plug-circle-linear" aria-hidden="true"></i></span><span><b>Integrations</b>100+ tools connected</span></a>
              <a href="book-call.php"><span class="menu__ico"><i class="ic ic-calendar-linear" aria-hidden="true"></i></span><span><b>Book Strategy Call</b>Free 30-min consultation</span></a>
              <a href="faq.php"><span class="menu__ico"><i class="ic ic-question-circle-linear" aria-hidden="true"></i></span><span><b>FAQ</b>Answers to common questions</span></a>
              
              <a href="login.php"><span class="menu__ico"><i class="ic ic-login-3-linear" aria-hidden="true"></i></span><span><b>Login &amp; Sign Up</b>Client portal access</span></a>
              <a href="coming-soon.php"><span class="menu__ico"><i class="ic ic-hourglass-linear" aria-hidden="true"></i></span><span><b>Coming Soon</b>Launch countdown page</span></a>
              <a href="404.php"><span class="menu__ico"><i class="ic ic-danger-circle-linear" aria-hidden="true"></i></span><span><b>404 Page</b>A friendly lost-page design</span></a>
              <a href="privacy.php"><span class="menu__ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><span><b>Privacy &amp; Terms</b>Legal pages</span></a>
            </div>
          </li> -->
          
          <li><a class="menu__link" href="Integrations.php">Integrations</a></li>
          <li><a class="menu__link" href="careers.php">Careers</a></li>
          
          <!-- <li><a class="menu__link" href="blog.php">Blog</a></li> -->
          
          <li><a class="menu__link" href="contact_us.php">Contact Us</a></li>
        </ul>
      </nav>
      <div class="site-header__actions">
        <a class="btn-x btn-x--accent site-header__cta" href="contact_us.php">Let's &nbsp Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
        <button class="menu-toggle" type="button" aria-label="Open menu" aria-controls="mainMenu" aria-expanded="false"><i class="ic ic-hamburger-menu-linear"></i></button>
      </div>
    </div>
  </header>
  <!-- ===== Header End ===== -->