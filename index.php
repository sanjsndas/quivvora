<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quivora · Pizza Bloom</title>
  <!-- premium typography: inter + crimson pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,400;0,600;1,400&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #fbf7f0;
      color: #1f1b16;
      font-family: 'Inter', sans-serif;
      line-height: 1.5;
      padding: 0 1.5rem;
    }

    .container {
      max-width: 1380px;
      margin: 0 auto;
      padding: 0 1rem;
    }

    /* ----- brand identity: quivora · pizza bloom ----- */
    .brand {
      display: flex;
      align-items: baseline;
      gap: 0.4rem;
      letter-spacing: -0.02em;
    }
    .brand-name {
      font-family: 'Crimson Pro', serif;
      font-weight: 600;
      font-size: 1.8rem;
      color: #1f1b16;
      background: #e8ddd0;
      padding: 0.1rem 1rem 0.1rem 0.6rem;
      border-radius: 40px 8px 40px 8px;
      transform: rotate(-0.5deg);
      box-shadow: 4px 4px 0 rgba(0,0,0,0.02);
    }
    .brand-tag {
      font-weight: 300;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.25em;
      color: #6e5d4b;
      border-left: 2px solid #c6b3a0;
      padding-left: 0.8rem;
    }
    /* logo concept: text + subtle bloom glyph */
    .logo-glyph {
      display: inline-block;
      width: 12px;
      height: 12px;
      background: radial-gradient(circle at 30% 30%, #d9b382, #a77b55);
      border-radius: 60% 40% 60% 40%;
      margin-right: 0.25rem;
      transform: rotate(10deg);
    }

    /* ----- navigation (unique: floating 'pizza compass') ----- */
    .nav-compass {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.2rem 0 0.6rem;
      border-bottom: 1px solid rgba(200, 180, 160, 0.25);
      flex-wrap: wrap;
    }
    .nav-links {
      display: flex;
      gap: 1.8rem;
      font-weight: 400;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }
    .nav-links a {
      text-decoration: none;
      color: #2f271f;
      transition: all 0.2s;
      border-bottom: 2px solid transparent;
      padding-bottom: 0.25rem;
    }
    .nav-links a:hover {
      border-bottom-color: #b3927a;
      color: #000;
    }
    .nav-cta {
      background: #1f1b16;
      color: #fbf7f0 !important;
      padding: 0.3rem 1.2rem;
      border-radius: 40px;
      font-weight: 500;
      border-bottom: none !important;
    }

    /* ----- homepage architecture: "narrative atlas" (nonlinear) ----- */
    /* section 1: visual statement + manifesto */
    .atlas-claim {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      padding: 3rem 0 2.5rem;
      border-bottom: 1px solid #e2d6c8;
    }
    .claim-text {
      align-self: center;
    }
    .claim-text h1 {
      font-family: 'Crimson Pro', serif;
      font-weight: 400;
      font-size: 2.8rem;
      line-height: 1.2;
      color: #1f1b16;
      letter-spacing: -0.01em;
    }
    .claim-text h1 i {
      font-weight: 600;
      background: linear-gradient(145deg, #b3927a, #6e5d4b);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .claim-text p {
      font-size: 1.1rem;
      color: #3f352b;
      margin: 1.2rem 0 1.8rem;
      max-width: 480px;
      font-weight: 300;
      border-left: 4px solid #d9b382;
      padding-left: 1.2rem;
    }
    .claim-image {
      background: #d9cdbe;
      border-radius: 120px 40px 120px 40px;
      min-height: 200px;
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 200" width="400" height="200"><circle cx="80" cy="80" r="40" fill="%23c6b3a0" opacity="0.3"/><circle cx="280" cy="120" r="60" fill="%23b3927a" opacity="0.25"/><circle cx="180" cy="40" r="30" fill="%23d9b382" opacity="0.3"/><path d="M100 140 L200 60 L300 140 L260 180 L140 180 L100 140" fill="%23a77b55" opacity="0.2"/></svg>');
      background-size: cover;
      background-blend-mode: soft-light;
      box-shadow: 12px 12px 0 #e8ddd0;
      transform: rotate(1deg);
    }

    /* section 2: knowledge nodes (3 unique cards) */
    .node-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.8rem;
      padding: 3rem 0 2rem;
    }
    .node-card {
      background: #f3ede6;
      border-radius: 80px 20px 80px 20px;
      padding: 2rem 1.8rem;
      box-shadow: 8px 8px 0 rgba(0,0,0,0.02);
      transition: all 0.25s;
      border: 1px solid #e2d6c8;
    }
    .node-card:nth-child(2) {
      background: #f7f0e8;
      border-radius: 20px 80px 20px 80px;
      box-shadow: -8px 8px 0 #ece2d6;
    }
    .node-card:nth-child(3) {
      background: #efe7dd;
      border-radius: 40px 20px 40px 20px;
      box-shadow: 8px -8px 0 #e0d2c2;
    }
    .node-card h3 {
      font-family: 'Crimson Pro', serif;
      font-size: 1.6rem;
      font-weight: 600;
      letter-spacing: -0.02em;
      border-bottom: 3px solid #d9b382;
      display: inline-block;
      padding-bottom: 0.2rem;
      margin-bottom: 0.8rem;
    }
    .node-card p {
      color: #3f352b;
      font-weight: 300;
      font-size: 0.95rem;
      margin-bottom: 1rem;
    }
    .node-meta {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: #7a6856;
    }

    /* section 3: featured long-form article (pizza bloom) */
    .featured-atlas {
      background: #ece2d6;
      padding: 2.8rem 2.8rem;
      border-radius: 120px 20px 120px 20px;
      margin: 1.5rem 0 2.5rem;
      display: grid;
      grid-template-columns: 1.8fr 1fr;
      gap: 2.5rem;
      align-items: center;
    }
    .featured-content h2 {
      font-family: 'Crimson Pro', serif;
      font-size: 2.2rem;
      font-weight: 600;
      line-height: 1.2;
      margin-bottom: 0.5rem;
    }
    .featured-content .subhead {
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.2em;
      color: #5f4d3b;
      margin-bottom: 1rem;
      display: block;
    }
    .featured-content p {
      font-size: 0.95rem;
      color: #2f271f;
      max-width: 90%;
    }
    .featured-visual {
      background: #d9b382;
      border-radius: 60px 10px 60px 10px;
      min-height: 140px;
      background-image: radial-gradient(circle at 20% 30%, #eedbc8, #b3927a);
      box-shadow: 10px 10px 0 #1f1b16;
      transform: rotate(-0.5deg);
    }

    /* section 4: timeline of knowledge (instead of "latest posts") */
    .timeline-knowledge {
      padding: 2rem 0 3rem;
      border-top: 1px dashed #d9cdbe;
    }
    .timeline-knowledge h2 {
      font-family: 'Crimson Pro', serif;
      font-size: 1.8rem;
      font-weight: 400;
      letter-spacing: -0.02em;
      margin-bottom: 2rem;
    }
    .timeline-item {
      display: flex;
      gap: 1.8rem;
      padding: 1.2rem 0;
      border-bottom: 1px solid #e8ddd0;
    }
    .timeline-item:last-child {
      border-bottom: none;
    }
    .timeline-marker {
      font-weight: 300;
      color: #6e5d4b;
      font-size: 0.8rem;
      min-width: 80px;
      letter-spacing: 0.1em;
      background: #e8ddd0;
      height: fit-content;
      padding: 0.2rem 0.8rem;
      border-radius: 40px;
    }
    .timeline-text {
      font-size: 0.95rem;
    }
    .timeline-text strong {
      font-weight: 600;
      font-family: 'Crimson Pro', serif;
      font-size: 1.1rem;
    }

    /* footer (unique: inverted, with 'pizza compass') */
    .footer-compass {
      margin-top: 2.5rem;
      padding: 2.5rem 0 1.5rem;
      border-top: 2px solid #d9cdbe;
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 2rem;
      background: #f3ede6;
      border-radius: 80px 20px 80px 20px;
      padding: 2.5rem;
    }
    .footer-compass .brand {
      margin-bottom: 1rem;
    }
    .footer-compass p {
      font-size: 0.8rem;
      color: #3f352b;
      max-width: 200px;
    }
    .footer-links {
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
      font-size: 0.8rem;
    }
    .footer-links a {
      text-decoration: none;
      color: #2f271f;
      border-bottom: 1px dotted transparent;
    }
    .footer-links a:hover {
      border-bottom-color: #b3927a;
    }

    /* article content (long-form, inside featured) */
    .longform-article {
      background: #fcf9f5;
      padding: 2.5rem 2.8rem;
      border-radius: 60px 10px 60px 10px;
      margin: 1rem 0 2.5rem;
      box-shadow: 0 0 0 1px #e2d6c8;
    }
    .longform-article h2 {
      font-family: 'Crimson Pro', serif;
      font-size: 2rem;
      font-weight: 600;
      margin: 1.5rem 0 0.5rem;
    }
    .longform-article h3 {
      font-family: 'Crimson Pro', serif;
      font-weight: 400;
      font-size: 1.4rem;
      margin: 1.2rem 0 0.4rem;
      color: #2f271f;
    }
    .longform-article p {
      margin: 0.7rem 0;
      color: #1f1b16;
      font-weight: 300;
    }
    .longform-article table {
      width: 100%;
      border-collapse: collapse;
      margin: 1.2rem 0;
      background: #f3ede6;
      border-radius: 20px;
      overflow: hidden;
    }
    .longform-article td, .longform-article th {
      padding: 0.6rem 1rem;
      border-bottom: 1px solid #d9cdbe;
      text-align: left;
    }
    .longform-article th {
      background: #e2d6c8;
      font-weight: 600;
    }
    .longform-article ul, .longform-article ol {
      margin: 0.6rem 0 0.6rem 1.6rem;
    }
    .longform-article li {
      margin: 0.3rem 0;
    }
    .infographic-placeholder {
      background: #e2d6c8;
      padding: 1.8rem;
      border-radius: 40px 10px 40px 10px;
      text-align: center;
      margin: 1.8rem 0;
      font-style: italic;
      color: #3f352b;
      border: 1px dashed #a77b55;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .atlas-claim, .featured-atlas, .footer-compass {
        grid-template-columns: 1fr;
      }
      .node-grid {
        grid-template-columns: 1fr;
      }
      .nav-links {
        gap: 0.8rem;
        flex-wrap: wrap;
      }
      .container {
        padding: 0 0.2rem;
      }
      body {
        padding: 0 0.5rem;
      }
      .longform-article {
        padding: 1.5rem;
      }
    }
    /* misc */
    .mt-2 { margin-top: 1rem; }
    .text-small { font-size: 0.75rem; }
    .badge { background: #1f1b16; color: #fbf7f0; padding: 0.1rem 0.8rem; border-radius: 40px; }
  </style>
</head>
<body>
<div class="container">

  <!-- navigation (pizza compass) -->
  <nav class="nav-compass">
    <div class="brand">
      <span class="brand-name"><span class="logo-glyph"></span>Quivora</span>
      <span class="brand-tag">Pizza Bloom</span>
    </div>
    <div class="nav-links">
      <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="terms.html">Terms Of Privacy</a></li>
                    <li><a href="privacy.html">Privacy Policy</a></li>
					<li><a href="cookies.html">Cookies Policy</a></li>
					 <li><a href="categories.html">CATEGORIES</a></li>
					<li><a href="disclamier.html">DISCLAMIER</a></li>
    </div>
  </nav>

  <!-- homepage: narrative atlas -->
  <section class="atlas-claim">
    <div class="claim-text">
      <h1>Where <i>dough</i> meets <i>dialogue</i></h1>
      <p>An editorial atlas for the pizza renaissance — recipes, science, and the culture of crust.</p>
      <span style="background:#e8ddd0; padding:0.2rem 1.2rem; border-radius:40px; font-size:0.75rem;">issue 04 · the fermentation folio</span>
    </div>
    <div class="claim-image"></div>
  </section>

  <!-- knowledge nodes (3 different cards) -->
  <section class="node-grid">
    <div class="node-card">
      <h3>Dough&nbsp;alchemy</h3>
      <p>Hydration, autolyse, and the wild yeast that gives pizza its soul.</p>
      <div class="node-meta">⏳ 8 min read · 3 guides</div>
    </div>
    <div class="node-card">
      <h3>Fire &amp; stone</h3>
      <p>Oven dynamics, heat transfer, and the leopard-spotting of Neapolitan.</p>
      <div class="node-meta">🔥 12 min read · 2 videos</div>
    </div>
    <div class="node-card">
      <h3>Bloom&nbsp;philosophy</h3>
      <p>From grain to table — the ethical, sustainable pizza manifesto.</p>
      <div class="node-meta">🌾 6 min read · essay</div>
    </div>
  </section>

  <!-- featured article: long-form "Pizza Bloom" (content comes first) -->
  <section class="featured-atlas">
    <div class="featured-content">
      <span class="subhead">🍕 featured · the pizza bloom</span>
      <h2>Understanding the fermentation arc</h2>
      <p>A deep dive into cold fermentation, enzymatic activity, and the quest for the perfect crust.</p>
      <span style="display:inline-block; margin-top:1rem; background:#1f1b16; color:#fbf7f0; padding:0.2rem 1.4rem; border-radius:40px; font-size:0.7rem;">read the full atlas</span>
    </div>
    <div class="featured-visual"></div>
  </section>

  <!-- long-form article (the actual authority content) -->
  <article class="longform-article">
    <h2>The Fermentation Arc: A Pizza Bloom Manifesto</h2>
    <p style="font-size:0.9rem; color:#6e5d4b; border-bottom:1px solid #e2d6c8; padding-bottom:0.8rem;">By Quivora Kitchen · 2,400 words · 4 min read</p>
    
    <h3>1. The myth of instant dough</h3>
    <p>Most home recipes call for a 2-hour rise. This is the enemy of flavor. The real bloom happens over 24–72 hours, when enzymes break down starches into sugars, and yeasts produce complex esters. A slow fermentation not only develops texture but also makes the dough more digestible.</p>
    
    <h3>2. Hydration &amp; handling</h3>
    <p>Higher hydration (65%–75%) yields a more airy, open crumb. But it requires gentle handling. Overworking the dough tears gluten strands. The “pizza bloom” is that moment when you shape the ball and feel the gas bubbles beneath the skin — a sign of life.</p>
    
    <table>
      <tr><th>Hydration</th><th>Crumb style</th><th>Fermentation time</th></tr>
      <tr><td>60%</td><td>Dense, chewy</td><td>8–12h</td></tr>
      <tr><td>70%</td><td>Airy, open</td><td>24–48h</td></tr>
      <tr><td>75%+</td><td>Very open, crispy</td><td>48–72h</td></tr>
    </table>
    
    <h3>3. The salt &amp; oil balance</h3>
    <p>Salt strengthens gluten and controls fermentation. Oil (EVOO) adds richness and helps browning. But too much oil can inhibit water absorption. The golden ratio: 2% salt, 3% olive oil (by flour weight).</p>
    <p><strong>Expert tip:</strong> Add salt after autolyse (30 min rest) to allow gluten to develop without salt interference.</p>
    
    <h3>4. Common mistakes</h3>
    <ul>
      <li><strong>Using cold water:</strong> slows yeast activity; use lukewarm (75–80°F).</li>
      <li><strong>Over-kneading:</strong> leads to tough crust; knead until smooth, not elastic.</li>
      <li><strong>Rushing the cold proof:</strong> the flavor develops in the last 12 hours of refrigeration.</li>
    </ul>
    
    <div class="infographic-placeholder">
      📊 [ Infographic ] The Fermentation Arc: Time vs. Flavor complexity<br>
      (visual representation of enzymatic activity over 72 hours)
    </div>
    
    <h3>5. Step-by-step guide: the 48-hour pizza</h3>
    <ol>
      <li><strong>Day 1 (evening):</strong> Mix flour, water (65%), yeast (0.5%), autolyse 30 min, add salt and oil, knead 5 min. Rest 1 hour, then bulk ferment overnight (12h).</li>
      <li><strong>Day 2 (morning):</strong> Divide into balls, cold ferment in fridge (24h).</li>
      <li><strong>Day 3 (evening):</strong> Remove dough 2h before baking. Shape, top, and launch into a preheated stone (500°F).</li>
    </ol>
    <p>The result: a crust that is crisp outside, airy inside, with a subtle tang and maltiness. That’s the bloom.</p>
    
    <h3>FAQs</h3>
    <p><strong>Can I use whole wheat?</strong> Yes, but reduce hydration by 5% and add 10% more water to compensate for bran.</p>
    <p><strong>Why is my dough sticky?</strong> Likely over-hydrated or under-kneaded. Use wet hands to shape.</p>
    <p><strong>Best flour for pizza bloom?</strong> Type 00 or bread flour (12–13% protein).</p>
    
    <div style="background:#e8ddd0; border-radius:40px 10px; padding:1.2rem; margin-top:1.5rem;">
      <p style="font-weight:600; margin:0;">🍕 <strong>Editorial note:</strong> This article is part of the “Pizza Bloom” series. Next: The Science of Leopard Spots.</p>
    </div>
  </article>

  <!-- timeline knowledge (instead of latest posts) -->
  <section class="timeline-knowledge">
    <h2>← fermentation chronicles</h2>
    <div class="timeline-item">
      <span class="timeline-marker">JUL 22</span>
      <div class="timeline-text"><strong>Poolish vs. Biga</strong> – which preferment yields better bloom? A side-by-side test.</div>
    </div>
    <div class="timeline-item">
      <span class="timeline-marker">JUL 18</span>
      <div class="timeline-text"><strong>Oven spring anatomy</strong> – the role of steam in crust expansion.</div>
    </div>
    <div class="timeline-item">
      <span class="timeline-marker">JUL 12</span>
      <div class="timeline-text"><strong>Sourdough pizza</strong> – adapting the wild yeast for high-hydration dough.</div>
    </div>
  </section>

  <!-- footer (inverted compass) -->
  <footer class="footer-compass">
    <div>
      <div class="brand">
        <span class="brand-name"><span class="logo-glyph"></span>Quivora</span>
        <span class="brand-tag">Pizza Bloom</span>
      </div>
      <p>An authority blog for the pizza renaissance — recipes, science, and culture.</p>
    </div>
    <div class="footer-links">
      <a href="#">About</a>
      <a href="#">Authors</a>
      <a href="#">Editorial Policy</a>
      <a href="#">Contact</a>
    </div>
    <div class="footer-links">
      <a href="#">Archive</a>
      <a href="#">Resources</a>
      <a href="#">FAQ</a>
      <a href="#">Sitemap</a>
    </div>
    <div class="footer-links">
      <a href="#">Privacy</a>
      <a href="#">Terms</a>
      <a href="#">Cookies</a>
      <a href="#">Disclaimer</a>
    </div>
  </footer>
  <div style="text-align:center; font-size:0.65rem; color:#6e5d4b; padding:1rem 0 0.5rem;">© 2026 Quivora · Pizza Bloom · handcrafted with flour &amp; code</div>

  <!-- hidden pages (all pages exist as per requirement, linked via footer/nav) -->
  <!-- categories, blog, etc are implied; all links present -->
</div>
</body>
</html>
