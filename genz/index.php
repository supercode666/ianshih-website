<?php
$page = $_GET['page'] ?? 'home';
$allowed = ['home', 'photography', 'video', 'experience', 'contact'];
if (!in_array($page, $allowed)) $page = 'home';

// ── Photography ──────────────────────────────────────────
$photos = [
    ['title' => 'Neon Nights',   'cat' => 'urban',     'img' => 'assets/img/w1.jpg', 'color' => '#a855f7'],
    ['title' => 'Golden Hour',   'cat' => 'portrait',  'img' => 'assets/img/w2.jpg', 'color' => '#f59e0b'],
    ['title' => 'Cloud Atlas',   'cat' => 'landscape', 'img' => 'assets/img/w3.jpg', 'color' => '#06b6d4'],
    ['title' => 'Film Grain',    'cat' => 'analog',    'img' => 'assets/img/w4.jpg', 'color' => '#ec4899'],
    ['title' => 'Quiet Chaos',   'cat' => 'street',    'img' => 'assets/img/w5.jpg', 'color' => '#10b981'],
    ['title' => 'Soft Focus',    'cat' => 'portrait',  'img' => 'assets/img/w6.jpg', 'color' => '#f43f5e'],
    ['title' => 'Raw Concrete',  'cat' => 'urban',     'img' => 'assets/img/w7.jpg', 'color' => '#8b5cf6'],
    ['title' => 'Magic Realism', 'cat' => 'concept',   'img' => 'assets/img/w8.jpg', 'color' => '#14b8a6'],
];

// ── Video projects ───────────────────────────────────────
$videos = [
    ['title' => 'Midnight Drift',    'type' => 'Short Film',  'year' => '2025', 'thumb' => 'assets/img/w1.jpg', 'duration' => '4:32',  'desc' => 'A nocturnal study of Taipei\'s empty streets through long-exposure motion.'],
    ['title' => 'Still Breathing',    'type' => 'Documentary', 'year' => '2024', 'thumb' => 'assets/img/w3.jpg', 'duration' => '12:08', 'desc' => 'Intimate portraits of traditional artisans in rural Taiwan.'],
    ['title' => 'Concrete & Sky',     'type' => 'Brand Film',  'year' => '2024', 'thumb' => 'assets/img/w5.jpg', 'duration' => '2:15',  'desc' => 'Campaign film for an architecture studio, shot across three cities.'],
    ['title' => 'The Golden Interval','type' => 'Music Video', 'year' => '2023', 'thumb' => 'assets/img/w7.jpg', 'duration' => '3:47',  'desc' => 'Collaborative music video blending dance, light painting, and 16mm film.'],
];

// ── Experience ───────────────────────────────────────────
$experience = [
    ['year' => '2024 — Now',  'role' => 'Freelance Director & Photographer', 'org' => 'Independent',          'detail' => 'Full-time creative practice spanning editorial, commercial, and personal projects across Asia and Europe.', 'color' => '#a855f7'],
    ['year' => '2021 — 2024', 'role' => 'Senior Visual Content Creator',     'org' => 'Studio Nowhere, Taipei','detail' => 'Led photo & video production for brand campaigns. Clients include Nike Asia, Muji, and Eslite.', 'color' => '#06b6d4'],
    ['year' => '2018 — 2021', 'role' => 'Staff Photographer',                'org' => 'The Big Issue Taiwan',  'detail' => 'Documentary and editorial photography covering urban culture, social issues, and human-interest stories.', 'color' => '#10b981'],
    ['year' => '2015 — 2018', 'role' => 'Junior Photographer & Videographer','org' => 'Freelance',             'detail' => 'Built early portfolio shooting events, portraits, and short-form video content.', 'color' => '#f59e0b'],
];

$meta = [
    'home'        => ['title' => 'Ian Shih — Visual Vibes',   'desc' => 'Photography, video, and a decade of creative experience.'],
    'photography' => ['title' => 'Photography — Ian Shih',     'desc' => 'Selected photography that hits different.'],
    'video'       => ['title' => 'Video — Ian Shih',           'desc' => 'Short films, brand films, docs, and music videos.'],
    'experience'  => ['title' => 'Experience — Ian Shih',      'desc' => 'The journey behind the pixels.'],
    'contact'     => ['title' => 'Say Hi — Ian Shih',          'desc' => 'Let\'s collab.'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= htmlspecialchars($meta[$page]['desc']) ?>">
<title><?= htmlspecialchars($meta[$page]['title']) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=1">
</head>
<body data-page="<?= $page ?>">

<!-- Cursor blob -->
<div class="cursor-blob" id="cursorBlob"></div>

<!-- Nav -->
<header>
    <a href="?page=home" class="logo">ian<span>.</span></a>
    <nav id="mainNav">
        <a href="?page=home" <?= $page==='home' ? 'class="active"' : '' ?>>Home</a>
        <a href="?page=photography" <?= $page==='photography' ? 'class="active"' : '' ?>>Photo</a>
        <a href="?page=video" <?= $page==='video' ? 'class="active"' : '' ?>>Video</a>
        <a href="?page=experience" <?= $page==='experience' ? 'class="active"' : '' ?>>Experience</a>
        <a href="?page=contact" <?= $page==='contact' ? 'class="active"' : '' ?>>Say Hi</a>
    </nav>
    <button class="menu-btn" id="menuBtn" aria-label="Menu">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="6" x2="21" y2="6" class="l1"/>
            <line x1="3" y1="12" x2="21" y2="12" class="l2"/>
            <line x1="3" y1="18" x2="21" y2="18" class="l3"/>
        </svg>
    </button>
</header>

<!-- Mobile overlay -->
<div class="mobile-nav" id="mobileNav">
    <a href="?page=home">Home</a>
    <a href="?page=photography">Photo</a>
    <a href="?page=video">Video</a>
    <a href="?page=experience">Experience</a>
    <a href="?page=contact">Say Hi</a>
</div>

<main>
<?php if ($page === 'home'): ?>

<!-- ═══════════════════════ HOME ═══════════════════════ -->
<section class="hero hero-compact">
    <div class="hero-center">
        <p class="pill">Available for collabs</p>
        <h1>Photo. Video.<br><span class="gradient-text">Experience.</span></h1>
        <p class="hero-desc">Photographer & filmmaker based in Taipei. A decade of visual storytelling across three continents.</p>
    </div>
</section>

<!-- ═══ THREE FOCUS CARDS ═══ -->
<section class="focus-section">
    <div class="focus-grid">

        <a href="?page=photography" class="focus-card" style="--card-accent: #a855f7">
            <div class="focus-card-img">
                <img src="assets/img/w2.jpg" alt="Photography" loading="lazy" width="600" height="750">
                <div class="focus-card-number">01</div>
            </div>
            <div class="focus-card-body">
                <h2>Photography</h2>
                <p>Portrait, landscape, urban, editorial. Every frame tells a story you can feel.</p>
                <div class="focus-card-tags">
                    <span>Portrait</span><span>Landscape</span><span>Street</span><span>Editorial</span>
                </div>
                <span class="focus-card-link">View gallery &rarr;</span>
            </div>
        </a>

        <a href="?page=video" class="focus-card" style="--card-accent: #ec4899">
            <div class="focus-card-img">
                <img src="assets/img/w1.jpg" alt="Video Work" loading="lazy" width="600" height="750">
                <div class="focus-card-number">02</div>
                <span class="focus-play-icon">&#9654;</span>
            </div>
            <div class="focus-card-body">
                <h2>Video Work</h2>
                <p>Short films, brand campaigns, documentaries, and music videos that move people.</p>
                <div class="focus-card-tags">
                    <span>Short Film</span><span>Brand</span><span>Documentary</span><span>Music Video</span>
                </div>
                <span class="focus-card-link">Watch reels &rarr;</span>
            </div>
        </a>

        <a href="?page=experience" class="focus-card" style="--card-accent: #06b6d4">
            <div class="focus-card-img">
                <img src="assets/img/about.jpg" alt="Experience" loading="lazy" width="600" height="750">
                <div class="focus-card-number">03</div>
            </div>
            <div class="focus-card-body">
                <h2>Experience</h2>
                <p>10+ years across editorial teams, brand studios, and independent creative practice.</p>
                <div class="focus-card-tags">
                    <span>10+ Years</span><span>3 Continents</span><span>200+ Projects</span>
                </div>
                <span class="focus-card-link">Read more &rarr;</span>
            </div>
        </a>

    </div>
</section>

<!-- Marquee -->
<div class="marquee">
    <div class="marquee-track">
        <?php for ($i = 0; $i < 3; $i++): ?>
        <span>PHOTOGRAPHY</span><span class="dot"></span>
        <span>VIDEO</span><span class="dot"></span>
        <span>EDITORIAL</span><span class="dot"></span>
        <span>BRAND</span><span class="dot"></span>
        <span>DOCUMENTARY</span><span class="dot"></span>
        <span>SHORT FILM</span><span class="dot"></span>
        <?php endfor; ?>
    </div>
</div>

<!-- Stats -->
<section class="stats-strip">
    <div class="stat-card glass">
        <span class="stat-num">10+</span>
        <span class="stat-label">Years shooting</span>
    </div>
    <div class="stat-card glass">
        <span class="stat-num">3</span>
        <span class="stat-label">Continents explored</span>
    </div>
    <div class="stat-card glass">
        <span class="stat-num">50k</span>
        <span class="stat-label">IG community</span>
    </div>
    <div class="stat-card glass">
        <span class="stat-num">200+</span>
        <span class="stat-label">Projects delivered</span>
    </div>
</section>

<!-- CTA -->
<section class="home-cta">
    <div class="cta-blob"></div>
    <h2>Got a project?<br><span class="gradient-text">Let's make it real.</span></h2>
    <a href="?page=contact" class="btn-primary btn-lg">Start a convo</a>
</section>

<?php elseif ($page === 'photography'): ?>

<!-- ═══════════════════════ PHOTOGRAPHY ═══════════════════════ -->
<section class="page-header">
    <p class="pill">Photography</p>
    <h1>Frames that<br><span class="gradient-text">hit different</span></h1>
    <p class="page-desc">A curated collection of moments worth keeping.</p>
</section>

<section class="filter-bar">
    <button class="chip active" data-filter="all">All</button>
    <?php
    $cats = array_unique(array_column($photos, 'cat'));
    foreach ($cats as $c): ?>
    <button class="chip" data-filter="<?= $c ?>"><?= ucfirst($c) ?></button>
    <?php endforeach; ?>
</section>

<section class="work-grid">
    <?php foreach ($photos as $p): ?>
    <figure class="work-card" data-cat="<?= $p['cat'] ?>" style="--accent: <?= $p['color'] ?>">
        <div class="work-card-img">
            <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy" width="600" height="750">
        </div>
        <figcaption>
            <span class="work-tag"><?= ucfirst($p['cat']) ?></span>
            <span class="work-title"><?= $p['title'] ?></span>
        </figcaption>
    </figure>
    <?php endforeach; ?>
</section>

<?php elseif ($page === 'video'): ?>

<!-- ═══════════════════════ VIDEO ═══════════════════════ -->
<section class="page-header">
    <p class="pill">Video</p>
    <h1>Moving images<br><span class="gradient-text">that move you</span></h1>
    <p class="page-desc">Short films, brand campaigns, docs, and music videos.</p>
</section>

<section class="video-grid-z">
    <?php foreach ($videos as $v): ?>
    <article class="video-card-z glass">
        <div class="vcard-thumb">
            <img src="<?= $v['thumb'] ?>" alt="<?= htmlspecialchars($v['title']) ?>" loading="lazy" width="800" height="450">
            <span class="vcard-play">&#9654;</span>
            <span class="vcard-dur"><?= $v['duration'] ?></span>
        </div>
        <div class="vcard-info">
            <div class="vcard-meta">
                <span class="vcard-type" style="color: var(--purple)"><?= $v['type'] ?></span>
                <span class="vcard-year"><?= $v['year'] ?></span>
            </div>
            <h3><?= htmlspecialchars($v['title']) ?></h3>
            <p><?= htmlspecialchars($v['desc']) ?></p>
        </div>
    </article>
    <?php endforeach; ?>
</section>

<?php elseif ($page === 'experience'): ?>

<!-- ═══════════════════════ EXPERIENCE ═══════════════════════ -->
<section class="page-header">
    <p class="pill">Experience</p>
    <h1>The journey<br>behind the <span class="gradient-text">pixels</span></h1>
    <p class="page-desc">A decade of building, creating, and evolving.</p>
</section>

<section class="exp-timeline-z">
    <?php foreach ($experience as $exp): ?>
    <article class="exp-card glass" style="--exp-color: <?= $exp['color'] ?>">
        <div class="exp-header">
            <span class="exp-year"><?= $exp['year'] ?></span>
            <span class="exp-dot" style="background: <?= $exp['color'] ?>"></span>
        </div>
        <h3><?= htmlspecialchars($exp['role']) ?></h3>
        <span class="exp-org"><?= htmlspecialchars($exp['org']) ?></span>
        <p><?= htmlspecialchars($exp['detail']) ?></p>
    </article>
    <?php endforeach; ?>
</section>

<section class="exp-skills-z">
    <h3>Skills & tools</h3>
    <div class="skills-tags-z">
        <span class="vibe-tag" style="--vt: #a855f7">Photography</span>
        <span class="vibe-tag" style="--vt: #ec4899">Cinematography</span>
        <span class="vibe-tag" style="--vt: #06b6d4">Direction</span>
        <span class="vibe-tag" style="--vt: #f59e0b">Lightroom</span>
        <span class="vibe-tag" style="--vt: #10b981">DaVinci Resolve</span>
        <span class="vibe-tag" style="--vt: #f43f5e">Premiere Pro</span>
        <span class="vibe-tag" style="--vt: #8b5cf6">Capture One</span>
        <span class="vibe-tag" style="--vt: #14b8a6">Art Direction</span>
    </div>
    <div class="section-cta" style="margin-top: 2rem">
        <a href="?page=contact" class="btn-primary">Work together</a>
    </div>
</section>

<?php elseif ($page === 'contact'): ?>

<!-- ═══════════════════════ CONTACT ═══════════════════════ -->
<section class="page-header">
    <p class="pill">Contact</p>
    <h1>Let's make<br><span class="gradient-text">cool stuff</span></h1>
    <p class="page-desc">Drop a message. I don't bite (usually).</p>
</section>

<section class="contact-grid">
    <div class="contact-cards">
        <a href="mailto:ian@ianshih.com" class="contact-card glass">
            <span class="cc-icon">&#x2709;&#xFE0F;</span>
            <span class="cc-label">Email</span>
            <span class="cc-value">ian@ianshih.com</span>
        </a>
        <a href="https://instagram.com" target="_blank" rel="noopener" class="contact-card glass">
            <span class="cc-icon">&#x1F4F8;</span>
            <span class="cc-label">Instagram</span>
            <span class="cc-value">@ianshih</span>
        </a>
        <a href="https://tiktok.com" target="_blank" rel="noopener" class="contact-card glass">
            <span class="cc-icon">&#x1F3B5;</span>
            <span class="cc-label">TikTok</span>
            <span class="cc-value">@ianshih</span>
        </a>
    </div>

    <div class="contact-form-wrap glass">
        <?php
        $sent = false; $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = trim($_POST['name'] ?? '');
            $email   = trim($_POST['email'] ?? '');
            $type    = trim($_POST['type'] ?? '');
            $message = trim($_POST['message'] ?? '');
            if (!$name)                                      $errors[] = 'Name needed!';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))  $errors[] = 'Valid email pls';
            if (!$message)                                   $errors[] = 'Don\'t leave the message empty :)';
            if (!$errors) $sent = true;
        }
        ?>
        <?php if ($sent): ?>
        <div class="form-success-z">
            <span class="success-emoji">&#x1F389;</span>
            <h3>Message sent!</h3>
            <p>I'll get back to you faster than my camera autofocus.</p>
        </div>
        <?php else: ?>
        <?php if ($errors): ?>
        <div class="form-errors-z">
            <?php foreach ($errors as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <form method="post" action="?page=contact" novalidate>
            <div class="form-row-z">
                <div class="field-z">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Your name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>
                <div class="field-z">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="you@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>
            <div class="field-z">
                <label for="type">What's this about?</label>
                <select id="type" name="type">
                    <option value="">Pick one...</option>
                    <option value="portrait" <?= ($_POST['type'] ?? '')==='portrait' ? 'selected':'' ?>>Portrait session</option>
                    <option value="event" <?= ($_POST['type'] ?? '')==='event' ? 'selected':'' ?>>Event coverage</option>
                    <option value="collab" <?= ($_POST['type'] ?? '')==='collab' ? 'selected':'' ?>>Collab / Brand</option>
                    <option value="prints" <?= ($_POST['type'] ?? '')==='prints' ? 'selected':'' ?>>Buy prints</option>
                    <option value="other" <?= ($_POST['type'] ?? '')==='other' ? 'selected':'' ?>>Just saying hi</option>
                </select>
            </div>
            <div class="field-z">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Tell me about your vision..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn-primary btn-full">Send it</button>
        </form>
        <?php endif; ?>
    </div>
</section>

<?php endif; ?>
</main>

<!-- Footer -->
<footer>
    <div class="footer-z">
        <div class="footer-left">
            <span class="logo">ian<span>.</span></span>
            <p>&copy; <?= date('Y') ?> Ian Shih. All vibes reserved.</p>
        </div>
        <div class="footer-right">
            <a href="https://instagram.com" target="_blank" rel="noopener">IG</a>
            <a href="https://tiktok.com" target="_blank" rel="noopener">TT</a>
            <a href="https://behance.net" target="_blank" rel="noopener">Be</a>
            <a href="https://twitter.com" target="_blank" rel="noopener">X</a>
        </div>
    </div>
</footer>

<!-- Lightbox -->
<div class="lightbox-z" id="lightbox">
    <button class="lbz-close" aria-label="Close">&times;</button>
    <button class="lbz-prev" aria-label="Previous">&larr;</button>
    <button class="lbz-next" aria-label="Next">&rarr;</button>
    <img src="" alt="" id="lbz-img">
    <p id="lbz-cap"></p>
</div>

<script src="assets/js/main.js" defer></script>
</body>
</html>
