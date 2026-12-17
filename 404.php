

  <main id="main">
    <!-- ===== 404 Section Start ===== -->
    <section class="lost">
      <div class="lost__frame">
        <span class="lost__word" aria-hidden="true">OOPS</span>
        <div class="lost__text">
          <span class="lost__tag reveal"><i class="ic ic-danger-triangle-linear" aria-hidden="true"></i>Error 404</span>
          <h1 class="reveal d-1">This page took the <span class="serif scribble">day off<svg viewBox="0 0 200 70" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M14 42 C 8 14, 186 4, 192 34 C 198 62, 36 72, 12 46 C 2 34, 44 12, 124 10"/></svg></span></h1>
          <p class="reveal d-2">The page you are looking for has moved, been renamed or never existed. Our agents looked everywhere. Try a search or pick a page below.</p>
          <form class="lost__search reveal d-2" action="blog.html" method="get" role="search">
            <label class="visually-hidden" for="lostSearch">Search the site</label>
            <i class="ic ic-magnifer-linear" aria-hidden="true"></i>
            <input type="search" id="lostSearch" name="q" placeholder="Search articles, services, answers…">
            <button class="btn-x btn-x--accent" type="submit">Search<span class="btn-x__icon"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></span></button>
          </form> 
          <div class="lost__links reveal d-3">
            <span>Popular pages:</span>
            <a href="services.html">Services</a>
            <a href="case-studies.html">Case Studies</a>
            <a href="pricing.html">Pricing</a>
            <a href="contact.html">Contact</a>
          </div>
          <a class="btn-x btn-x--ghost lost__home reveal d-3" href="index.html">Back to Home<span class="btn-x__icon"><i class="ic ic-home-2-linear" aria-hidden="true"></i></span></a>
        </div>

        <div class="lost__visual reveal d-2" aria-hidden="true">
          <div class="lost__code">
            <span>4</span>
            <span class="lost__zero"><i class="ic ic-link-broken-linear"></i></span>
            <span>4</span>
          </div>
          <div class="lost__log">
            <div class="lost__log-head"><i></i><i></i><i></i><span>agent.log</span></div>
            <p><i class="ic ic-check-circle-bold"></i>Request received<b>0.01s</b></p>
            <p><i class="ic ic-check-circle-bold"></i>Searched 128 pages<b>0.24s</b></p>
            <p class="is-fail"><i class="ic ic-close-circle-linear"></i>Page not found<b>404</b></p>
            <p class="is-next"><i class="ic ic-refresh-linear"></i>Suggesting the homepage<span class="lost__cursor"></span></p>
          </div>
          <span class="lost__note"><svg viewBox="0 0 60 40"><path d="M4 30 C 20 34, 40 26, 52 8"/><path d="M42 10 L52 7 L54 18"/></svg>even robots<br>get lost</span>
        </div>
      </div>
    </section>
    <!-- ===== 404 Section End ===== -->
  </main>

  <?php include 'footer.php'; ?>