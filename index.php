<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>POPRIOT — Break The Boring</title>
  <meta name="description" content="Meet POPRIOT. Bold Indian soda with flavours that refuse to be boring." />

  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>
  <!-- NAVBAR -->
  <header class="navbar" id="top">
    <nav class="nav-container">
      <a href="#" class="brand-logo">
        POP<span>RIOT</span><small>®</small>
      </a>

      <div class="nav-links" id="navLinks">
        <a href="#flavours">Flavours</a>
        <a href="#story">Our Story</a>
        <a href="order.php">Get Your Soda</a>
      </div>

      <a href="order.php" class="nav-cta">
        GRAB THE GOOD STUFF <span>↗</span>
      </a>

      <button class="mobile-menu" id="mobileMenu" aria-label="Toggle navigation" aria-expanded="false">
        ☰
      </button>
    </nav>
  </header>

  <!-- HERO SECTION -->
  <main>
    <section class="hero-section">
      <div class="hero-noise"></div>

      <div class="hero-content">
        <div class="hero-label">
          <span class="live-dot"></span>
          NOT YOUR REGULAR SODA
        </div>

        <h1>
          BREAK<br />
          THE <span class="outline-text">BORING.</span>
        </h1>

        <p class="hero-description">
          Life's too short for boring drinks. Meet your new favourite
          obsession. Big flavour. Bigger attitude.
        </p>

        <div class="hero-buttons">
          <a href="#flavours" class="primary-button">
            EXPLORE FLAVOURS <span>↘</span>
          </a>

          <a href="#story" class="secondary-button"> OUR VIBE </a>
        </div>

        <div class="hero-social-proof">
          <div class="avatar-stack">
            <span>🍊</span>
            <span>🍇</span>
            <span>🍋</span>
          </div>

          <p>
            MADE FOR THE<br />
            <strong>FLAVOUR GENERATION.</strong>
          </p>
        </div>
      </div>

      <!-- HERO SODA CAN -->
      <div class="hero-visual">
        <div class="hero-circle"></div>

        <div class="floating-text floating-one">GOOD VIBES ONLY ✳</div>

        <div class="soda-can hero-can orange-can">
          <div class="can-top"></div>

          <div class="can-brand">POP<br /><span>RIOT.</span></div>

          <div class="can-fruit">🍊</div>

          <div class="can-flavour">MANGO<br />BLAST</div>

          <div class="can-bottom">FIZZ YOUR WAY</div>
        </div>

        <div class="floating-text floating-two">
          100% MAIN CHARACTER ENERGY
        </div>

        <div class="hero-star">✳</div>
      </div>

      <div class="hero-bottom">
        <span>EST. FOR THE BOLD</span>
        <span>INDIA • MADE FOR EVERY MOOD</span>
        <span>SCROLL TO EXPLORE ↓</span>
      </div>
    </section>

    <!-- TICKER -->
    <section class="ticker-section">
      <div class="ticker-track">
        <span>BIG FLAVOUR</span> ✳ <span>ZERO BORING</span> ✳
        <span>GOOD VIBES</span> ✳ <span>STAY FIZZY</span> ✳
        <span>BIG FLAVOUR</span> ✳ <span>ZERO BORING</span> ✳
        <span>GOOD VIBES</span> ✳ <span>STAY FIZZY</span> ✳
      </div>
    </section>

    <!-- FLAVOURS -->
    <section class="flavours-section section-padding" id="flavours">
      <div class="section-heading">
        <div>
          <span class="eyebrow">01 / THE LINEUP</span>

          <h2>
            PICK YOUR<br />
            <span>PERSONALITY.</span>
          </h2>
        </div>

        <p>Three flavours. Three moods. One very good decision.</p>
      </div>

      <div class="flavour-grid">
        <!-- MANGO -->
        <article class="flavour-card mango-card">
          <div class="card-top">
            <span>01 — THE HAPPY ONE</span>
            <span>✳</span>
          </div>

          <div class="card-can-area">
            <div class="soda-can orange-can">
              <div class="can-top"></div>

              <div class="can-brand">POP<br /><span>RIOT.</span></div>

              <div class="can-fruit">🥭</div>

              <div class="can-flavour">MANGO<br />BLAST</div>

              <div class="can-bottom">FIZZ YOUR WAY</div>
            </div>
          </div>

          <div class="card-details">
            <h3>MANGO BLAST</h3>
            <p>Sweet, juicy and unapologetically bold.</p>

            <button class="flavour-select" data-flavour="Mango Blast">
              CHOOSE THIS <span>↗</span>
            </button>
          </div>
        </article>

        <!-- BERRY -->
        <article class="flavour-card berry-card">
          <div class="card-top">
            <span>02 — THE WILD ONE</span>
            <span>✳</span>
          </div>

          <div class="card-can-area">
            <div class="soda-can purple-can">
              <div class="can-top"></div>

              <div class="can-brand">POP<br /><span>RIOT.</span></div>

              <div class="can-fruit">🫐</div>

              <div class="can-flavour">BERRY<br />RIOT</div>

              <div class="can-bottom">FIZZ YOUR WAY</div>
            </div>
          </div>

          <div class="card-details">
            <h3>BERRY RIOT</h3>
            <p>A juicy berry explosion with attitude.</p>

            <button class="flavour-select" data-flavour="Berry Riot">
              CHOOSE THIS <span>↗</span>
            </button>
          </div>
        </article>

        <!-- LIME -->
        <article class="flavour-card lime-card">
          <div class="card-top">
            <span>03 — THE FRESH ONE</span>
            <span>✳</span>
          </div>

          <div class="card-can-area">
            <div class="soda-can lime-can">
              <div class="can-top"></div>

              <div class="can-brand">POP<br /><span>RIOT.</span></div>

              <div class="can-fruit">🍋</div>

              <div class="can-flavour">LIME<br />RUSH</div>

              <div class="can-bottom">FIZZ YOUR WAY</div>
            </div>
          </div>

          <div class="card-details">
            <h3>LIME RUSH</h3>
            <p>Crisp citrus energy with a refreshing twist.</p>

            <button class="flavour-select" data-flavour="Lime Rush">
              CHOOSE THIS <span>↗</span>
            </button>
          </div>
        </article>
      </div>
    </section>

    <!-- STORY -->
    <section class="story-section section-padding" id="story">
      <div class="story-left">
        <span class="eyebrow">02 / THE POPRIOT WAY</span>
        <h2>NORMAL IS<br /><span>OVERRATED.</span></h2>
      </div>

      <div class="story-right">
        <div class="story-icon">✳</div>

        <p class="story-main">
          We're not here to fit in. We're here to add a little more flavour to
          everything.
        </p>

        <p class="story-description">
          POPRIOT is a fictional new-age soda brand imagined for India's next
          generation. Different flavours, bold personalities and a whole lot
          of fizz.
        </p>

        <a href="#order" class="text-link"> FIND YOUR FLAVOUR ↗ </a>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-top">
      <a href="#" class="brand-logo footer-logo">
        POP<span>RIOT</span><small>®</small>
      </a>

      <h2>STAY FIZZY.<br />STAY DIFFERENT.</h2>

      <a href="#top" class="back-top">BACK TO TOP ↑</a>
    </div>

    <div class="footer-bottom">
      <span>© 2026 POPRIOT. CONCEPT BRAND.</span>
      <span>MADE WITH A LITTLE EXTRA FIZZ ✳</span>
    </div>
    <a href="admin/login.php" class="admin-portal-link">
      <i class="fas fa-lock"></i>
      Admin Portal
    </a>
  </footer>

  <script src="assets/js/script.js"></script>
</body>

</html>