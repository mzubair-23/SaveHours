<?php
$currentPage = strtolower(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$activeMenu = $currentPage;

if (strpos($currentPage, 'service-') === 0) {
    $activeMenu = 'services.php';
}

if (strpos($currentPage, 'job-') === 0) {
    $activeMenu = 'careers.php';
}

if ($currentPage === 'book-call.php') {
    $activeMenu = 'contact_us.php';
}

function menuActive($page, $activeMenu) {
    return $page === $activeMenu ? ' is-active' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="SaveHours - AI, automation, software development and digital solutions that save you time.">
  <title>SaveHours - Save Time. Work Smarter.</title>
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

          <li><a class="menu__link<?= menuActive('index.php', $activeMenu) ?>" href="index.php">Home</a></li>

          <li><a class="menu__link<?= menuActive('about.php', $activeMenu) ?>" href="about.php">About</a></li>

          <li class="menu__drop">
            <a class="menu__link<?= menuActive('services.php', $activeMenu) ?>" href="services.php">Services <i class="ic ic-alt-arrow-down-linear" aria-hidden="true"></i></a>
            <div class="menu__sub menu__sub--list">
              <a href="service-custom-ai-agents.php"><span class="menu__ico"><i class="ic ic-cpu-linear" aria-hidden="true"></i></span><span><b>AI &amp; Automation</b>Make everyday work smarter</span></a>
              <a href="service-details.php"><span class="menu__ico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span><b>Workflow Automation</b>Connect apps and automate tasks</span></a>
              <a href="service-ai-chatbots.php"><span class="menu__ico"><i class="ic ic-chat-round-dots-linear" aria-hidden="true"></i></span><span><b>AI Chat &amp; Voice Agents</b>Automate enquiries and calls</span></a>
              <a href="service-custom-ai-development.php"><span class="menu__ico"><i class="ic ic-code-square-linear" aria-hidden="true"></i></span><span><b>Software Development</b>Custom software for your business</span></a>
              <a href="service-marketing-automation.php"><span class="menu__ico"><i class="ic ic-pen-new-square-linear" aria-hidden="true"></i></span><span><b>Web Design &amp; Development</b>Modern, professional websites</span></a>
              <a href="service-ai-voice-agents.php"><span class="menu__ico"><i class="ic ic-phone-calling-linear" aria-hidden="true"></i></span><span><b>Mobile App Development</b>iOS and Android applications</span></a>
              <a href="service-document-processing.php"><span class="menu__ico"><i class="ic ic-shield-keyhole-linear" aria-hidden="true"></i></span><span><b>Cybersecurity</b>Protect your business and data</span></a>
              <a href="service-crm-sales-automation.php"><span class="menu__ico"><i class="ic ic-graph-up-linear" aria-hidden="true"></i></span><span><b>CRM &amp; ERP Solutions</b>Manage customers and operations</span></a>
              <a href="service-ai-analytics-reporting.php"><span class="menu__ico"><i class="ic ic-routing-2-linear" aria-hidden="true"></i></span><span><b>API &amp; System Integration</b>Connect your business systems</span></a>
              <a href="services.php"><span class="menu__ico"><i class="ic ic-layers-linear" aria-hidden="true"></i></span><span><b>All Services</b>Explore everything we offer</span></a>
            </div>
          </li>

          <li><a class="menu__link<?= menuActive('integrations.php', $activeMenu) ?>" href="integrations.php">Integrations</a></li>

          <li><a class="menu__link<?= menuActive('careers.php', $activeMenu) ?>" href="careers.php">Careers</a></li>

          <li><a class="menu__link<?= menuActive('contact_us.php', $activeMenu) ?>" href="contact_us.php">Contact Us</a></li>

        </ul>
      </nav>

      <div class="site-header__actions">
        <a class="btn-x btn-x--accent site-header__cta" href="contact_us.php">Let's &nbsp; Connect<span class="btn-x__icon"><i class="ic ic-arrow-right-up-linear" aria-hidden="true"></i></span></a>
        <button class="menu-toggle" type="button" aria-label="Open menu" aria-controls="mainMenu" aria-expanded="false"><i class="ic ic-hamburger-menu-linear"></i></button>
      </div>
    </div>
  </header>
  <!-- ===== Header End ===== -->