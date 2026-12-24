@extends('layouts.app')

@section('content')
  <main id="main">
    <!-- ===== Page Banner Section Start ===== -->
    <section class="pb2">
      <div class="pb2__frame">
        <span class="pb2__word" aria-hidden="true">CAREERS</span>
        <div class="pb2__text">
          <ol class="pbanner__crumbs reveal"><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Careers</li></ol>
          <h1 class="reveal d-1">Help us build the <span class="serif scribble">future of work<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="pb2__lead reveal d-2">We build intelligent products and digital solutions that give people time back. Explore opportunities to help us create useful technology and deliver successful projects.</p>
          <div class="pb2__buttons reveal d-3">
            <a class="btn-x btn-x--accent" href="#roles">Explore Roles<span class="btn-x__icon"><i class="ic ic-arrow-down-linear" aria-hidden="true"></i></span></a>
            <a class="btn-x btn-x--ghost" href="{{ route('about') }}">About SaveHours<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></a>
          </div>
          <div class="pb2__trust reveal d-3"><span class="hero-s__faces" aria-hidden="true"><img src="{{ asset('assets/images/careers-profile-1.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/careers-profile-2.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"><img src="{{ asset('assets/images/careers-profile-3.jpg') }}" alt="Illustrative portrait" width="256" height="256" loading="lazy"></span><span><b>UK-based</b> · Building technology that matters</span></div>
        </div>
        <div class="pbv pbv--pass reveal d-2" aria-hidden="true">
          <div class="pass__route"><span class="pass__end">YOU</span><span class="pass__path"><i class="ic ic-plain-3-bold"></i></span><span class="pass__end">SH</span></div>
          <div class="pass">
            <div class="pass__main">
              <div class="pass__top"><span>Your next step</span><b>SAVEHOURS</b></div>
              <div class="pass__cities"><span><small>From</small><b>YOU</b>Anywhere</span><i class="ic ic-plain-2-linear"></i><span><small>To</small><b>SAVEHOURS</b>United Kingdom</span></div>
              <dl class="pass__grid"><div><dt>Focus</dt><dd>Technology</dd></div><div><dt>Based in</dt><dd>UK</dd></div><div><dt>Path</dt><dd>Careers</dd></div><div><dt>Explore</dt><dd>Two roles</dd></div></dl>
            </div>
            <div class="pass__stub"><span>Skills</span><b>Grow</b><span>Ideas</span><b>Build</b><span class="pass__code"></span></div>
          </div>
          <span class="pass__stamp">Build the<b>future</b></span>
          <span class="pbv__note pbv__note--pass"><svg viewBox="0 0 60 40"><path d="M4 30 C 20 34, 40 26, 52 8"/><path d="M42 10 L52 7 L54 18"/></svg>bring your<br>ideas</span>
        </div>
      </div>
    </section>
    <!-- ===== Page Banner Section End ===== -->

    <!-- ===== Career Roles Section Start ===== -->
    <section class="sec" id="roles">
      <div class="wrap">
        <div class="sec-head">
          <div class="reveal">
            <span class="eyebrow">Careers at SaveHours</span>
            <h2>Explore our <span class="serif">job opportunities</span></h2>
          </div>
          <p class="reveal d-1">Explore the Project Manager and Software Engineer roles at SaveHours. Select a role to view the responsibilities, skills and application details.</p>
        </div>
        <div class="jobs-bar reveal" data-filters="#jobList">
          <button class="cat-tab is-active" type="button" data-filter="all" aria-pressed="true">All roles <span>2</span></button>
          <button class="cat-tab" type="button" data-filter="management" aria-pressed="false">Project Management <span>1</span></button>
          <button class="cat-tab" type="button" data-filter="engineering" aria-pressed="false">Engineering <span>1</span></button>
        </div>
        <div class="jobs" id="jobList">
          <a class="job reveal" href="{{ route('careers.project-manager') }}" data-tags="management">
            <span class="job__team">Project Management</span>
            <span class="job__title"><b>Project Manager</b><small>Plan and coordinate technology projects, manage timelines and communicate with clients and development teams.</small></span>
            <span class="job__meta"><span><i class="ic ic-map-point-linear" aria-hidden="true"></i>UK-based company</span><span><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>Enquire for details</span></span>
            <span class="job__pay">View role</span>
            <span class="job__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span>
          </a>
          <a class="job reveal" href="{{ route('careers.software-engineer') }}" data-tags="engineering">
            <span class="job__team">Engineering</span>
            <span class="job__title"><b>Software Engineer</b><small>Design, develop, test and maintain software, web applications and AI-powered business solutions.</small></span>
            <span class="job__meta"><span><i class="ic ic-map-point-linear" aria-hidden="true"></i>UK-based company</span><span><i class="ic ic-clock-circle-linear" aria-hidden="true"></i>Enquire for details</span></span>
            <span class="job__pay">View role</span>
            <span class="job__go" aria-hidden="true"><i class="ic ic-arrow-right-up-linear"></i></span>
          </a>
        </div>
      </div>
    </section>
    <!-- ===== Career Roles Section End ===== -->


  </main>
@endsection
