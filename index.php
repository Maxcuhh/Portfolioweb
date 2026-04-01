<?php
// Portfolio Data — edit this to personalise
$portfolio = [
  'name'     => 'Chyaru',
  'title'    => 'Creative Developer & Designer',
  'tagline'  => '',
  'email'    => 'dev.chyaru@hotmail.com',
  'location' => 'Netherlands',
  'about'    => 'I build immersive web experiences where design and code meet the horizon. With 6 years navigating the currents of UI/UX and frontend development, I help brands surface something extraordinary.',
 
  'skills' => [
    'Frontend'  => ['HTML / CSS', 'JavaScript',],
    'Backend'   => ['PHP', 'MySQL', ],
    'Design'    => ['Figma', 'Motion Design', 'Typography', 'Brand Identity'],
    'Tools'     => ['Git', ],
  ],
 
  'projects' => [
    [
      'title'   => 'Wapzbbq',
      'type'    => 'Contact Website',
      'year'    => '2025',
      'desc'    => 'A Black-Gold elegant theme about Barbeque',
      'tags'    => ['React', 'Figma', 'TypeScript'],
      'color'   => '#00e5ff',
      'link'    => '#',
    ],
    [
      'title'   => 'Tidal Commerce',
      'type'    => 'E-Commerce Platform',
      'year'    => '2025',
      'desc'    => 'Full-stack storefront with real-time inventory, wave-animated product reveals and a PHP/MySQL backend.',
      'tags'    => ['PHP', 'MySQL', 'JS', 'CSS'],
      'color'   => '#c9a96e',
      'link'    => '#',
    ],
  ],
 
  'socials' => [
    'GitHub'   => 'https://github.com',
    'patreon'  => '',
    'Twitter'  => 'https://twitter.com',
  ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($portfolio['name']) ?> — Portfolio</title>
  <meta name="description" content="<?= htmlspecialchars($portfolio['tagline']) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="Styles ! /Style.css">
</head>
<body>
 
  <!-- Custom cursor -->
  <div class="cursor" id="cursor"></div>
  <div class="cursor-ring" id="cursorRing"></div>
 
  <!-- Ocean canvas -->
  <canvas id="ocean-canvas"></canvas>
 
  <!-- ═══ NAV ═══ -->
  <nav id="nav">
    <div class="nav-logo">
      <?= htmlspecialchars($portfolio['name']) ?><span class="blink">_</span>
    </div>
    <ul class="nav-links">
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#work">Work</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <div class="nav-depth">
      <span class="depth-label">DEPTH</span>
      <span class="depth-value" id="depthVal">0m</span>
    </div>
  </nav>
 
  <!-- ═══ HERO ═══ -->
  <section id="hero">
    <div class="hero-inner">
      <div class="hero-tag fade-up">Available for projects · <?= htmlspecialchars($portfolio['location']) ?></div>
      <h1 class="hero-name fade-up delay-1">
        <?php
          $parts = explode(' ', $portfolio['name']);
          echo htmlspecialchars($parts[0]) . '<br><em>' . htmlspecialchars($parts[1] ?? '') . '</em>';
        ?>
      </h1>
      <p class="hero-title fade-up delay-2"><?= htmlspecialchars($portfolio['title']) ?></p>
      <p class="hero-tagline fade-up delay-3"><?= htmlspecialchars($portfolio['tagline']) ?></p>
      <div class="hero-cta fade-up delay-4">
        <a href="#work" class="btn-primary">View Work</a>
        <a href="#contact" class="btn-ghost">Get in Touch</a>
      </div>
    </div>
    <div class="hero-scroll">
      <span>scroll</span>
      <div class="scroll-line"></div>
    </div>
    <!-- Floating depth meter -->
    <div class="depth-meter">
      <div class="depth-track">
        <div class="depth-indicator" id="depthIndicator"></div>
      </div>
    </div>
  </section>
 
  <!-- ═══ ABOUT ═══ -->
  <section id="about">
    <div class="section-inner">
      <div class="section-label">/ 01 &nbsp; About</div>
      <div class="about-grid">
        <div class="about-text">
          <h2 class="section-heading">Who I <em>am</em></h2>
          <p class="about-body"><?= htmlspecialchars($portfolio['about']) ?></p>
          <div class="about-stats">
            <div class="stat">
              <span class="stat-num">6+</span>
              <span class="stat-label">Years at sea</span>
            </div>
            <div class="stat">
              <span class="stat-num">2+</span>
              <span class="stat-label">Projects shipped</span>
            </div>
            <div class="stat">
              <span class="stat-num">2</span>
              <span class="stat-label">Happy clients</span>
            </div>
          </div>
        </div>
        <div class="about-visual">
          <div class="jellyfish-wrap">
            <div class="jellyfish">
              <div class="jelly-cap"></div>
              <?php for ($t = 0; $t < 6; $t++): ?>
                <div class="jelly-tentacle" style="--i:<?= $t ?>"></div>
              <?php endfor; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
 
  <!-- ═══ SKILLS ═══ -->
  <section id="skills">
    <div class="section-inner">
      <div class="section-label">/ 02 &nbsp; Skills</div>
      <h2 class="section-heading">What I <em>navigate</em></h2>
      <div class="skills-grid">
        <?php foreach ($portfolio['skills'] as $category => $items): ?>
          <div class="skill-card">
            <div class="skill-card-header">
              <span class="skill-icon">◈</span>
              <h3><?= htmlspecialchars($category) ?></h3>
            </div>
            <ul class="skill-list">
              <?php foreach ($items as $skill): ?>
                <li>
                  <span class="skill-dot"></span>
                  <?= htmlspecialchars($skill) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
 
  <!-- ═══ WORK ═══ -->
  <section id="work">
    <div class="section-inner">
      <div class="section-label">/ 03 &nbsp; Work</div>
      <h2 class="section-heading">Selected <em>voyages</em></h2>
      <div class="projects-grid">
        <?php foreach ($portfolio['projects'] as $i => $proj): ?>
          <article class="project-card" style="--accent: <?= htmlspecialchars($proj['color']) ?>">
            <div class="project-card-bg"></div>
            <div class="project-meta">
              <span class="project-type"><?= htmlspecialchars($proj['type']) ?></span>
              <span class="project-year"><?= htmlspecialchars($proj['year']) ?></span>
            </div>
            <h3 class="project-title"><?= htmlspecialchars($proj['title']) ?></h3>
            <p class="project-desc"><?= htmlspecialchars($proj['desc']) ?></p>
            <div class="project-tags">
              <?php foreach ($proj['tags'] as $tag): ?>
                <span class="tag"><?= htmlspecialchars($tag) ?></span>
              <?php endforeach; ?>
            </div>
            <a href="<?= htmlspecialchars($proj['link']) ?>" class="project-link" aria-label="View <?= htmlspecialchars($proj['title']) ?>">
              View Project →
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
 
  <!-- ═══ CONTACT ═══ -->
  <section id="contact">
    <div class="section-inner contact-inner">
      <div class="section-label">/ 04 &nbsp; Contact</div>
      <h2 class="section-heading">Let's <em>dive in</em></h2>
      <p class="contact-sub">Ready to build something that surfaces above the rest?</p>
      <a href="mailto:<?= htmlspecialchars($portfolio['email']) ?>" class="contact-email">
        <?= htmlspecialchars($portfolio['email']) ?>
      </a>
      <div class="social-links">
        <?php foreach ($portfolio['socials'] as $name => $url): ?>
          <a href="<?= htmlspecialchars($url) ?>" class="social-link" target="_blank" rel="noopener">
            <?= htmlspecialchars($name) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
 
  <!-- ═══ FOOTER ═══ -->
  <footer>
    <div class="footer-inner">
      <span><?= htmlspecialchars($portfolio['name']) ?> · <?= date('Y') ?></span>
      <span class="footer-coords">52.3676° N, 4.9041° E</span>
    </div>
  </footer>
 
  <script src="main.js"></script>
</body>
</html>