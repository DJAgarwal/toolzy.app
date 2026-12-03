<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Shubham &amp; Harsha · Shubh Vivah · 26 November 2026</title>
  <meta name="description" content="Wedding invitation of Shubham and Harsha, Thursday 26 November 2026, Jaipur.">
  <meta name="robots" content="noindex, nofollow, noarchive">
  <meta name="theme-color" content="#FBE3EC">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Shubham &amp; Harsha · Shubh Vivah · 26 November 2026">
  <meta property="og:description" content="Wedding invitation of Shubham and Harsha, Thursday 26 November 2026, Jaipur.">
  <meta property="og:image" content="{{ asset('invites/assets/caricatures/welcome.jpeg') }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Jost:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('invites/pastel.css') }}">
  <script nonce="{{ $cspNonce ?? '' }}">
    document.documentElement.classList.add('js');
    window.INVITE_ASSET_BASE = @json(asset('invites') . '/');
  </script>
</head>

<body class="locked">

  <!-- ===== Opening: pastel doors that swing open ===== -->
  <div class="opener" id="opener" role="dialog" aria-modal="true" aria-labelledby="openerNames">
    <div class="door door-left" aria-hidden="true"></div>
    <div class="door door-right" aria-hidden="true"></div>
    <div class="petals" data-petals="16"></div>
    <div class="opener-card">
      <img class="opener-ganesh"
        src="{{ asset('invites/assets/images/lord-ganesha-indian-god-with-elephant-head-hinduism-animal-crown-lotus_1284-43432.avif') }}"
        alt="Lord Ganesha" width="120" height="120">
      <p class="opener-blessing" data-bind="blessing"></p>
      <p class="opener-kicker">Together with their families</p>
      <h1 class="opener-names" id="openerNames" data-bind="names"></h1>
      <p class="opener-date" data-bind="dateLong"></p>
      <button class="btn-open" id="openBtn" type="button">Open the invitation</button>
      <p class="opener-hint">Turn your sound on for music</p>
    </div>
  </div>


  <noscript>
    <div class="noscript">
      <p><strong>Shubham &amp; Harsha</strong> · Wedding on Thursday, 26 November 2026 at Gyanjee’s Advaita, Sirsi Road,
        Jaipur. Please enable JavaScript to view the full invitation.</p>
    </div>
  </noscript>

  <main>
    <!-- ===== Hero ===== -->
    <section class="hero" id="home">
      <div class="petals" data-petals="10"></div>
      <div class="hero-grid">
        <div class="hero-frame" id="heroArch">
          <div class="arch" id="heroArt"></div>
        </div>
        <div class="hero-text">
          <p class="hero-blessing" data-bind="blessing"></p>
          <p class="kicker">You are invited to the wedding of</p>
          <h2 class="hero-names" data-bind="namesStacked"></h2>
          <p class="hero-date" data-bind="dateLong"></p>
          <p class="hero-venue" data-bind="cityLine"></p>
          <div class="countdown" id="countdown" aria-live="off"></div>
        </div>
      </div>
    </section>

    <!-- ===== Formal invitation ===== -->
    <section class="invitation" id="invitation">
      <div class="container narrow">
        <header class="section-head fade-in">
          <span class="kicker">By the boundless grace of God</span>
          <h2 class="title">You are invited to</h2>
        </header>
        <article class="invite-card fade-in" id="inviteCard"></article>
      </div>
    </section>

    <!-- ===== Bride & groom (appears once their caricatures are added) ===== -->
    <section id="couple">
      <div class="container">
        <header class="section-head fade-in">
          <span class="kicker">Meet</span>
          <h2 class="title">The Couple</h2>
        </header>
        <div class="couple-grid" id="coupleGrid"></div>
      </div>
    </section>

    <!-- ===== Celebrations ===== -->
    <section class="celebrations" id="celebrations">
      <div class="container">
        <header class="section-head fade-in">
          <span class="kicker">Six days of rituals and festivities</span>
          <h2 class="title">Celebrations</h2>
          <p class="lede">In Jaipur, 20 to 26 November.</p>
        </header>
        <div class="events" id="events"></div>
      </div>
    </section>

    <!-- ===== Schedule & venues ===== -->
    <section class="schedule" id="schedule">
      <div class="container">
        <header class="section-head fade-in">
          <span class="kicker">At a glance</span>
          <h2 class="title">Schedule &amp; Venues</h2>
        </header>
        <ol class="timeline" id="timeline"></ol>
        <h3 class="sub-head fade-in">Venues</h3>
        <div class="venues" id="venues"></div>
        <div id="travelNotes"></div>
      </div>
    </section>

    <!-- ===== Family ===== -->
    <section class="family" id="family">
      <div class="container">
        <header class="section-head fade-in">
          <span class="kicker">Awaiting your presence</span>
          <h2 class="title">Our Families</h2>
        </header>
        <div class="family-grid" id="familyGrid"></div>
        <p class="kids-note" id="kidsNote"></p>
        <div class="business" id="business"></div>
      </div>
    </section>

    <!-- ===== Closing illustration ===== -->
    <section class="closing-section" id="welcome">
      <figure class="event-art closing-art art-reveal" data-from="up" id="closingArt"></figure>
    </section>

    <!-- ===== Share ===== -->
    <section class="share-section" id="share">
      <div class="share-row">
        <button class="btn" type="button" id="shareBtn"><svg data-icon="share"></svg>Share invitation</button>
        <button class="btn" type="button" id="copyBtn"><svg data-icon="link"></svg>Copy link</button>
      </div>
    </section>
  </main>

  <footer>
    <p class="footer-names" data-bind="names"></p>
    <p class="closing" data-bind="closing"></p>
    <div class="sender" id="sender"></div>
  </footer>

  <!-- Floating controls -->
  <div class="fab-stack">
    <button class="fab fab-top" id="topBtn" type="button" aria-label="Back to top"><svg data-icon="up"></svg></button>
    <button class="fab fab-music" id="musicBtn" type="button" aria-label="Play music" aria-pressed="false">
      <span class="eq" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
    </button>
  </div>

  <!-- Full-screen illustration viewer -->
  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Illustration viewer">
    <img id="lbImg" alt="">
    <button class="lb-btn lb-close" id="lbClose" type="button" aria-label="Close">×</button>
    <button class="lb-btn lb-prev" id="lbPrev" type="button" aria-label="Previous illustration">‹</button>
    <button class="lb-btn lb-next" id="lbNext" type="button" aria-label="Next illustration">›</button>
    <p class="lb-count" id="lbCount"></p>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('invites/script.js') }}"></script>
</body>

</html>
