<?php
$page = $_GET['page'] ?? 'home';
$allowed = ['home', 'photography', 'video', 'experience', 'contact', 'admin'];
if (!in_array($page, $allowed)) $page = 'home';

$blurDataFile = __DIR__ . '/assets/blur_data.json';
$blurData = file_exists($blurDataFile) ? json_decode(file_get_contents($blurDataFile), true) : [];

// ── Load Data from JSON files ─────────────────────────────
$categoriesFile = __DIR__ . '/data/categories.json';
$photosFile     = __DIR__ . '/data/photos.json';
$videosFile     = __DIR__ . '/data/videos.json';

$categories = file_exists($categoriesFile) ? json_decode(file_get_contents($categoriesFile), true) : [
    ['key' => 'portrait',   'name' => 'Portrait',   'prefix' => 'b'],
    ['key' => 'event',      'name' => 'Event',      'prefix' => 'p'],
    ['key' => 'wedding',    'name' => 'Wedding',    'prefix' => 'l'],
    ['key' => 'graduation', 'name' => 'Graduation', 'prefix' => 'u'],
    ['key' => 'product',    'name' => 'Product',    'prefix' => 'z']
];

$photos = file_exists($photosFile) ? json_decode(file_get_contents($photosFile), true) : [
    ['id' => 'p1', 'src' => 'assets/img/b1.jpg', 'alt' => 'Wellness Event',  'cat' => 'portrait'],
    ['id' => 'p2', 'src' => 'assets/img/b2.jpg', 'alt' => 'Morning light',   'cat' => 'portrait'],
    ['id' => 'p3', 'src' => 'assets/img/b3.jpg', 'alt' => 'Quiet moment',    'cat' => 'portrait'],
    ['id' => 'p4', 'src' => 'assets/img/p1.jpg', 'alt' => 'Wellness Event',  'cat' => 'event'],
    ['id' => 'p5', 'src' => 'assets/img/p2.jpg', 'alt' => 'Morning light',   'cat' => 'event'],
    ['id' => 'p6', 'src' => 'assets/img/p3.jpg', 'alt' => 'Quiet moment',    'cat' => 'event'],
    ['id' => 'p7', 'src' => 'assets/img/l1.jpg', 'alt' => 'Mountain at dusk','cat' => 'wedding'],
    ['id' => 'p8', 'src' => 'assets/img/l2.jpg', 'alt' => 'Coastal fog',     'cat' => 'wedding'],
    ['id' => 'p9', 'src' => 'assets/img/l3.jpg', 'alt' => 'Desert silence',  'cat' => 'wedding'],
    ['id' => 'p10','src' => 'assets/img/u1.jpg', 'alt' => 'Empty streets',   'cat' => 'graduation'],
    ['id' => 'p11','src' => 'assets/img/u2.jpg', 'alt' => 'Neon rain',       'cat' => 'graduation'],
    ['id' => 'p12','src' => 'assets/img/u3.jpg', 'alt' => 'Geometry',        'cat' => 'graduation'],
    ['id' => 'p13','src' => 'assets/img/z1.jpg', 'alt' => 'Empty streets',   'cat' => 'product'],
    ['id' => 'p14','src' => 'assets/img/z2.jpg', 'alt' => 'Neon rain',       'cat' => 'product'],
    ['id' => 'p15','src' => 'assets/img/z3.jpg', 'alt' => 'Geometry',        'cat' => 'product'],
];

$videos = file_exists($videosFile) ? json_decode(file_get_contents($videosFile), true) : [
    ['title' => 'Midnight Drift',    'type' => 'Short Film',    'year' => '2025', 'thumb' => 'assets/img/v1.jpg', 'duration' => '4:32',  'desc' => 'A nocturnal study of Taipei\'s empty streets through long-exposure motion.'],
    ['title' => 'Still Breathing',    'type' => 'Documentary',   'year' => '2024', 'thumb' => 'assets/img/v2.jpg', 'duration' => '12:08', 'desc' => 'Intimate portraits of traditional artisans in rural Taiwan.'],
    ['title' => 'Concrete & Sky',     'type' => 'Brand Film',    'year' => '2024', 'thumb' => 'assets/img/v3.jpg', 'duration' => '2:15',  'desc' => 'Campaign film for an architecture studio, shot across three cities.'],
    ['title' => 'The Golden Interval','type' => 'Music Video',   'year' => '2023', 'thumb' => 'assets/img/v4.jpg', 'duration' => '3:47',  'desc' => 'Collaborative music video blending dance, light painting, and 16mm film.'],
];

// Randomize item order on every page load
if ($page !== 'admin') {
    if (is_array($photos)) shuffle($photos);
    if (is_array($videos)) shuffle($videos);
}

// ── Experience / timeline ────────────────────────────────
$experienceFile = __DIR__ . '/data/experience.json';
$experience = file_exists($experienceFile) ? json_decode(file_get_contents($experienceFile), true) : [
    ['id' => 'exp_3', 'year' => 'Feb 2026', 'role' => 'Product Activation - CNY Shoot - Kit Bundle', 'org' => 'Wonderbrew', 'detail' => 'Product Activation - CNY Shoot - Kit Bundle - Wonderbrew', 'photo' => 'assets/img/4704fb53-8e33-46f7-8f42-c302471b02cb.JPG', 'photos' => ['assets/img/4704fb53-8e33-46f7-8f42-c302471b02cb.JPG', 'assets/img/b095f7b2-6ab8-46a4-9d4a-b1855ba57960.JPG', 'assets/img/eef541cd-2962-49f2-a3c7-6a68b911048e.JPG']],
    ['id' => 'exp_4', 'year' => 'Dec 2025', 'role' => 'Tatler Gala Night', 'org' => 'Tatler X Beauty Co', 'detail' => 'DOP - Directing the shoot with my team.', 'photo' => 'assets/img/IMG_1919.jpg', 'photos' => ['assets/img/IMG_1919.jpg', 'assets/img/IMG_1957.jpg', 'assets/img/IMG_1998.jpg']],
    ['id' => 'exp_1', 'year' => 'Nov 2025', 'role' => 'DOP of Product Activation', 'org' => 'Amani', 'detail' => 'DOP of Product Activation - Amani', 'photo' => 'assets/img/DSC00407.JPG', 'photos' => ['assets/img/DSC00407.JPG', 'assets/img/DSC00569.JPG', 'assets/img/DSC00485.JPG']],
    ['id' => 'exp_5', 'year' => 'Oct 2025', 'role' => 'Transform 2026 - Testimonial Video', 'org' => 'SRKK GROUP', 'detail' => 'Directed a small interview with my team.', 'photo' => 'assets/img/IMG_3599.PNG', 'photos' => ['assets/img/IMG_3599.PNG', 'assets/img/IMG_3600.PNG', 'assets/img/IMG_3601.PNG']],
    ['id' => 'exp_2', 'year' => 'Sep 2025', 'role' => 'Product Activation', 'org' => 'Hyrox - Amani', 'detail' => 'Product Activation - Hyrox - Amani', 'photo' => 'assets/img/IMG_4367.jpg', 'photos' => ['assets/img/IMG_4367.jpg', 'assets/img/DSC00222.JPG', 'assets/img/DSC00286.JPG']],
];

// ── Resume / Work History ────────────────────────────────
$resumeFile = __DIR__ . '/data/resume.json';
$resume = file_exists($resumeFile) ? json_decode(file_get_contents($resumeFile), true) : [
    [
        'id' => 'res_1',
        'company' => 'Blackout Studio',
        'period' => 'April 2023 — Present',
        'role' => 'DOP & Main Photographer',
        'bullets' => ['DOP', 'Main Photographer']
    ],
    [
        'id' => 'res_2',
        'company' => 'Scrumptious Studio',
        'period' => 'Jan 2021 — Mar 2023',
        'role' => 'Videographer',
        'bullets' => ['Main videographer of the team', 'Handles shoot and edit of events and wedding videos.']
    ]
];

$meta = [
    'home'        => ['title' => 'Ian Shih — Photographer & Filmmaker', 'desc' => 'Photography, video work, and a decade of visual storytelling.'],
    'photography' => ['title' => 'Photography — Ian Shih',              'desc' => 'Selected photography across portrait, landscape, and urban.'],
    'video'       => ['title' => 'Video — Ian Shih',                    'desc' => 'Short films, brand films, documentaries, and music videos.'],
    'experience'  => ['title' => 'Experience — Ian Shih',               'desc' => 'A decade of professional visual storytelling.'],
    'contact'     => ['title' => 'Contact — Ian Shih',                  'desc' => 'Get in touch for bookings and collaborations.'],
    'admin'       => ['title' => 'Admin Portal — Ian Shih',             'desc' => 'Content Management Dashboard.'],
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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400&family=Playfair+Display:ital,wght@0,400;1,300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=1">
</head>
<body class="page-<?= $page ?>">

<header>
    <a href="?page=home" class="logo">IAN SHIH</a>
    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span>
    </button>
    <nav>
        <a href="?page=home" <?= $page==='home' ? 'class="active"' : '' ?>>Home</a>
        <a href="?page=photography" <?= $page==='photography' ? 'class="active"' : '' ?>>Photography</a>
        <a href="?page=video" <?= $page==='video' ? 'class="active"' : '' ?>>Video</a>
        <a href="?page=experience" <?= $page==='experience' ? 'class="active"' : '' ?>>Experience</a>
        <a href="?page=contact" <?= $page==='contact' ? 'class="active"' : '' ?>>Contact</a>
    </nav>
</header>

<main>
<?php if ($page === 'home'): ?>

<!-- ═══ HERO ═══ -->
<section class="hero">
    <div class="hero-bg" style="background-image:url('assets/img/hero.jpg')"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="hero-sub">Photographer &amp; Filmmaker</p>
        <h1>IAN SHIH<br><em></em></h1>
        <p class="hero-tagline">Photo, Video and Directing are my passion and dream.</p>
    </div>
    <div class="hero-scroll">scroll</div>
</section>

<!-- ═══ THREE PILLARS ═══ -->
<section class="pillars">
    <a href="?page=photography" class="pillar">
        <div class="pillar-img">
            <img src="assets/img/p3.jpg" alt="Photography" loading="lazy" width="800" height="1000">
        </div>
        <div class="pillar-body">
            <span class="section-label">01</span>
            <h2>Photography</h2>
            <p>Portrait, landscape, and urban work across Asia and Europe. Every frame built on patience, light, and negative space.</p>
            <span class="pillar-link">View gallery &rarr;</span>
        </div>
    </a>

    <?php 
    $homeVideoThumb = !empty($videos[0]['thumb']) ? $videos[0]['thumb'] : 'assets/img/v1.jpg';
    $homeVideoFile  = basename($homeVideoThumb);
    $homeVideoBlur  = $blurData[$homeVideoFile] ?? '';
    ?>
    <a href="?page=video" class="pillar pillar--reverse">
        <div class="pillar-img grid-item">
            <div class="blur-placeholder" style="background-image: url('<?= $homeVideoBlur ?>')"></div>
            <img src="<?= htmlspecialchars($homeVideoThumb) ?>" alt="Video Work" class="blur-img is-loaded" loading="lazy" width="800" height="1000">
        </div>
        <div class="pillar-body">
            <span class="section-label">02</span>
            <h2>Video Work</h2>
            <p>Short films, brand campaigns, documentaries, and music videos. Moving images that carry weight.</p>
            <span class="pillar-link">Watch reels &rarr;</span>
        </div>
    </a>

    <a href="?page=experience" class="pillar">
        <div class="pillar-img">
            <img src="assets/img/about.jpg" alt="Experience" loading="lazy" width="800" height="1000">
        </div>
        <div class="pillar-body">
            <span class="section-label">03</span>
            <h2>Experience</h2>
            <p>A decade in visual storytelling &mdash; from editorial teams to independent practice, across three continents.</p>
            <span class="pillar-link">Read more &rarr;</span>
        </div>
    </a>
</section>

<!-- ═══ STATS ═══ -->
<section class="home-stats">
    <div class="stat"><strong>10+</strong><span>Years</span></div>
    <div class="stat"><strong>3</strong><span>Continents</span></div>
    <div class="stat"><strong>200+</strong><span>Projects</span></div>
    <div class="stat"><strong>50+</strong><span>Brand clients</span></div>
</section>

<!-- ═══ CTA ═══ -->
<section class="statement">
    <blockquote>
        "Photography is the pause<br>between what is and what remains."
    </blockquote>
    <a href="?page=contact" class="btn" style="margin-top:2.5rem">Get in Touch</a>
</section>

<?php elseif ($page === 'photography'): ?>

<!-- ═══ PHOTOGRAPHY ═══ -->
<section class="portfolio-hero">
    <h1>Photography</h1>
</section>

<section class="portfolio-filters">
    <button class="filter-btn active" data-filter="all">All</button>
    <?php foreach ($categories as $c): ?>
    <button class="filter-btn" data-filter="<?= htmlspecialchars($c['key']) ?>"><?= htmlspecialchars($c['name']) ?></button>
    <?php endforeach; ?>
</section>


<section class="portfolio-grid">
    <?php foreach ($photos as $idx => $img): ?>
    <?php 
    $fileName = basename($img['src']);
    $blurSrc = $blurData[$fileName] ?? 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 3 4\'%3E%3C/svg%3E';
    $isEager = ($idx < 2);
    ?>
    <figure class="grid-item" data-category="<?= $img['cat'] ?>">
        <div class="blur-placeholder" style="background-image: url('<?= $blurSrc ?>')"></div>
        <img <?= $isEager ? 'src="' . $img['src'] . '"' : 'src="' . $blurSrc . '" data-src="' . $img['src'] . '"' ?>
             alt="<?= htmlspecialchars($img['alt']) ?>"
             class="blur-img <?= $isEager ? '' : 'is-loading' ?>"
             <?= $isEager ? ($idx === 0 ? 'fetchpriority="high"' : '') : 'loading="lazy"' ?>
             width="600" height="800">
        <figcaption>
            <span class="fig-title"><?= htmlspecialchars($img['alt']) ?></span>
            <span class="fig-cat"><?= ucfirst($img['cat']) ?></span>
        </figcaption>
    </figure>
    <?php endforeach; ?>
</section>



<?php elseif ($page === 'video'): ?>

<!-- ═══ VIDEO ═══ -->
<section class="portfolio-hero">
    <h1>Video Work</h1>
</section>

<section class="video-grid">
    <?php if (empty($videos)): ?>
    <div style="grid-column: 1 / -1; text-align: center; padding: 6rem 1.5rem; color: var(--muted);">
        <p style="font-size: 1.1rem; letter-spacing: 0.05em; margin-bottom: 0.5rem;">No video projects currently featured.</p>
    </div>
    <?php else: ?>
    <?php foreach ($videos as $v): ?>
    <?php 
    $ytId = $v['youtube_id'] ?? '';
    if (!$ytId && !empty($v['youtube_url'])) {
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|youtube\.com/shorts/)([^"&?/ ]{11})%i', $v['youtube_url'], $m)) {
            $ytId = $m[1];
        }
    }
    $isPortrait = (strtolower($v['duration'] ?? '') === 'reel' || stristr($v['youtube_url'] ?? '', 'instagram.com') || ($v['aspect'] ?? '') === 'portrait');
    ?>
    <article class="video-card <?= $isPortrait ? 'portrait-video' : '' ?>" data-youtube-id="<?= htmlspecialchars($ytId) ?>" data-youtube-url="<?= htmlspecialchars($v['youtube_url'] ?? '') ?>" data-is-portrait="<?= $isPortrait ? 'true' : 'false' ?>">
        <div class="video-thumb">
            <img src="<?= $v['thumb'] ?>" alt="<?= htmlspecialchars($v['title']) ?>" loading="lazy" width="800" height="450">
            <span class="video-play">&#9654;</span>
            <span class="video-duration"><?= $v['duration'] ?></span>
        </div>
        <div class="video-info">
            <div class="video-meta">
                <span class="video-type"><?= $v['type'] ?></span>
                <span class="video-year"><?= $v['year'] ?></span>
            </div>
            <h3><?= htmlspecialchars($v['title']) ?></h3>
            <p><?= htmlspecialchars($v['desc']) ?></p>
        </div>
    </article>
    <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php elseif ($page === 'experience'): ?>

<!-- ═══ EXPERIENCE ═══ -->
<section class="portfolio-hero">
    <h1>Experience</h1>
</section>

<!-- PART 1: VISUAL MILESTONES -->
<section class="timeline">
    <div class="section-label" style="margin-bottom: 2rem;">01 / Visual Milestones</div>
    <?php foreach ($experience as $i => $exp): ?>
    <?php 
    $expPhotos = !empty($exp['photos']) && is_array($exp['photos']) 
        ? $exp['photos'] 
        : (!empty($exp['photo']) ? [$exp['photo']] : []);
    ?>
    <article class="timeline-item">
        <div class="timeline-year"><?= htmlspecialchars($exp['year']) ?></div>
        <div class="timeline-content">
            <div class="timeline-body">
                <div class="timeline-text">
                    <h3><?= htmlspecialchars($exp['role']) ?></h3>
                    <span class="timeline-org"><?= htmlspecialchars($exp['org']) ?></span>
                    <p><?= htmlspecialchars($exp['detail']) ?></p>
                    <?php if (!empty($exp['video_url'])): ?>
                    <div class="exp-video-link" style="margin-top: 1.25rem;">
                        <button type="button" class="btn-exp-video open-exp-video" data-video-url="<?= htmlspecialchars($exp['video_url']) ?>">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="display:inline-block; vertical-align:middle; margin-right:5px;"><path d="M8 5v14l11-7z"/></svg>
                            Watch Reel Video
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($expPhotos)): ?>
                <div class="timeline-photo grid-item exp-carousel" data-carousel>
                    <?php foreach ($expPhotos as $idx => $pSrc): ?>
                    <?php
                    $fName = basename($pSrc);
                    $bSrc  = $blurData[$fName] ?? '';
                    ?>
                    <div class="exp-slide <?= $idx === 0 ? 'active' : '' ?>">
                        <div class="blur-placeholder" style="background-image: url('<?= $bSrc ?>')"></div>
                        <img src="<?= htmlspecialchars($pSrc) ?>"
                             alt="<?= htmlspecialchars($exp['role']) ?>"
                             class="blur-img is-loaded"
                             loading="lazy">
                    </div>
                    <?php endforeach; ?>

                    <?php if (count($expPhotos) > 1): ?>
                    <div class="carousel-dots">
                        <?php foreach ($expPhotos as $idx => $pSrc): ?>
                        <span class="dot <?= $idx === 0 ? 'active' : '' ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
</section>

<!-- PART 2: PROFESSIONAL HISTORY / RESUME -->
<section class="resume-section">
    <div class="section-label" style="margin-bottom: 2rem;">02 / Work History</div>
    <div class="resume-grid">
        <?php foreach ($resume as $resItem): ?>
        <article class="resume-card">
            <div class="resume-header">
                <h3 class="resume-company"><?= htmlspecialchars($resItem['company']) ?></h3>
                <span class="resume-period"><?= htmlspecialchars($resItem['period']) ?></span>
            </div>
            <span class="resume-role"><?= htmlspecialchars($resItem['role']) ?></span>
            <?php if (!empty($resItem['bullets'])): ?>
            <ul class="resume-bullets">
                <?php foreach ($resItem['bullets'] as $bullet): ?>
                <li><?= htmlspecialchars($bullet) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="exp-skills">
    <div class="section-label">Capabilities</div>
    <div class="skills-grid">
        <div class="skill-item"><span class="skill-name">Photography</span><span class="skill-detail">Portrait / Editorial / Landscape / Street</span></div>
        <div class="skill-item"><span class="skill-name">Video</span><span class="skill-detail">Direction / Cinematography / Post-production</span></div>
        <div class="skill-item"><span class="skill-name">Post</span><span class="skill-detail">Lightroom / Capture One / DaVinci Resolve / Premiere</span></div>
        <div class="skill-item"><span class="skill-name">Creative</span><span class="skill-detail">Art direction / Moodboarding / Storyboarding</span></div>
    </div>
    <div class="center-link" style="margin-top:3rem">
        <a href="?page=contact" class="btn">Work Together</a>
    </div>
</section>

<?php elseif ($page === 'contact'): ?>

<section class="contact-layout">
    <div class="contact-left">
        <span class="section-label">Contact</span>
        <h1>Let's create<br><em>something real.</em></h1>
        <p>For bookings, commercial shoots,<br>and direct inquiries.</p>
        <div class="contact-info">
            <a href="https://wa.me/60102174737" target="_blank" rel="noopener" class="contact-phone">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" style="display:inline-block; vertical-align:middle; margin-right:6px; color:#25D366;"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                +6010 217 4737
            </a>
            <a href="mailto:ianshih.work@gmail.com">ianshih.work@gmail.com</a>
            <a href="https://instagram.com/blackout_studio_kl" target="_blank" rel="noopener" class="contact-instagram">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" style="display:inline-block; vertical-align:middle; margin-right:6px; color:#e5c07b;"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                @blackout_studio_kl
            </a>
        </div>
    </div>
    <div class="contact-right whatsapp-card-container">
        <div class="whatsapp-card">
            <div class="qr-frame grid-item">
                <div class="blur-placeholder" style="background-image: url('<?= $blurData['whatsapp_qr.png'] ?? '' ?>')"></div>
                <img src="assets/img/whatsapp_qr.png" alt="Scan to WhatsApp +60102174737" class="qr-code-img blur-img is-loaded">
            </div>
            <div class="whatsapp-card-content">
                <h3>Scan QR to Chat</h3>
                <p>Point your camera to start a chat on WhatsApp directly with Ian.</p>
                <a href="https://wa.me/60102174737" target="_blank" rel="noopener" class="btn-whatsapp">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Start Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
<?php elseif ($page === 'admin'): ?>

<!-- ═══ ADMIN PORTAL ═══ -->
<section class="admin-container">
    
    <!-- LOGIN CARD -->
    <div class="admin-login-card" id="admin-login">
        <div class="admin-login-header">
            <span class="admin-badge">SYSTEM ACCESS</span>
            <h2>Admin Login</h2>
            <p>Enter your password to access photo &amp; video management.</p>
        </div>
        <form id="admin-login-form" class="admin-form">
            <div class="form-field">
                <label for="admin-password">Password</label>
                <input type="password" id="admin-password" placeholder="Enter password (e.g. admin123)" required autofocus>
            </div>
            <div id="admin-login-error" class="form-error-msg" style="display:none;"></div>
            <button type="submit" class="btn btn-full">Login to Admin</button>
        </form>
    </div>

    <!-- DASHBOARD -->
    <div class="admin-dashboard" id="admin-dashboard" style="display:none;">
        <div class="admin-header">
            <div>
                <span class="admin-badge">PORTFOLIO CONTROL</span>
                <h1>Management Dashboard</h1>
            </div>
            <button id="admin-logout-btn" class="btn btn-outline btn-sm">Logout</button>
        </div>

        <!-- TABS -->
        <div class="admin-tabs">
            <button class="admin-tab-btn active" data-tab="tab-photos">📷 Manage Photos</button>
            <button class="admin-tab-btn" data-tab="tab-categories">🏷️ Categories</button>
            <button class="admin-tab-btn" data-tab="tab-videos">🎬 Manage Videos</button>
            <button class="admin-tab-btn" data-tab="tab-experience">🎓 Experience Milestones</button>
        </div>

        <!-- TAB 1: PHOTOS -->
        <div class="admin-tab-panel active" id="tab-photos">
            <div class="admin-grid-layout">
                <div class="admin-card">
                    <h3>Upload &amp; Auto-Rename Photo</h3>
                    <p class="help-text">Uploaded photos are automatically renamed according to category prefix (e.g., <code>b1.jpg</code>, <code>p1.jpg</code>, <code>l1.jpg</code>, <code>f1.jpg</code>) and compressed for ultra-fast web loading.</p>
                    <form id="add-photo-form" class="admin-form" enctype="multipart/form-data">
                        <div class="form-field">
                            <label for="photo-category-select">Category</label>
                            <select id="photo-category-select" name="category" required></select>
                        </div>
                        <div class="form-field">
                            <label for="photo-alt">Title / Caption</label>
                            <input type="text" id="photo-alt" name="alt" placeholder="e.g. Sunset in Taipei" required>
                        </div>
                        <div class="form-field">
                            <label for="photo-file">Select Image File (JPG / JPEG / PNG / WebP)</label>
                            <input type="file" id="photo-file" name="image" accept="image/*,.jpg,.jpeg,.png,.webp,.JPG,.JPEG" required>
                        </div>
                        <button type="submit" class="btn btn-full">Upload &amp; Auto-Rename Photo</button>
                    </form>
                </div>

                <div class="admin-card span-2">
                    <div class="card-header-bar">
                        <h3>Photo Gallery</h3>
                        <select id="admin-photo-filter" class="select-sm">
                            <option value="all">All Categories</option>
                        </select>
                    </div>
                    <div id="admin-photo-grid" class="admin-photo-grid"></div>
                </div>
            </div>
        </div>

        <!-- TAB 2: CATEGORIES -->
        <div class="admin-tab-panel" id="tab-categories">
            <div class="admin-grid-layout">
                <div class="admin-card">
                    <h3>Add New Category</h3>
                    <p class="help-text">Categories define automatic filename prefixing rules for uploaded photos.</p>
                    <form id="add-category-form" class="admin-form">
                        <div class="form-field">
                            <label for="cat-name">Category Name</label>
                            <input type="text" id="cat-name" name="name" placeholder="e.g. Fashion, Street, Architecture" required>
                        </div>
                        <div class="form-field">
                            <label for="cat-prefix">Filename Prefix</label>
                            <input type="text" id="cat-prefix" name="prefix" placeholder="e.g. f, s, a" maxlength="3" required>
                            <span class="field-hint">e.g., prefix <code>f</code> auto-renames files to <code>f1.jpg</code>, <code>f2.jpg</code></span>
                        </div>
                        <button type="submit" class="btn btn-full">Create Category</button>
                    </form>
                </div>

                <div class="admin-card span-2">
                    <h3>Existing Categories</h3>
                    <div id="admin-category-list" class="admin-category-list"></div>
                </div>
            </div>
        </div>

        <!-- TAB 3: VIDEOS -->
        <div class="admin-tab-panel" id="tab-videos">
            <div class="admin-grid-layout">
                <div class="admin-card">
                    <h3>Add New Video Project</h3>
                    <form id="add-video-form" class="admin-form" enctype="multipart/form-data">
                        <div class="form-field">
                            <label for="video-title">Project Title</label>
                            <input type="text" id="video-title" name="title" placeholder="e.g. Neon Horizon" required>
                        </div>
                        <div class="form-row">
                            <div class="form-field">
                                <label for="video-type">Project Type</label>
                                <input type="text" id="video-type" name="type" placeholder="e.g. Short Film, Brand Film" required>
                            </div>
                            <div class="form-field">
                                <label for="video-year">Year</label>
                                <input type="text" id="video-year" name="year" value="<?= date('Y') ?>" required>
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="video-duration">Duration</label>
                            <input type="text" id="video-duration" name="duration" placeholder="e.g. 3:45" required>
                        </div>
                        <div class="form-field">
                            <label for="video-youtube">YouTube Video Link</label>
                            <input type="url" id="video-youtube" name="youtube_url" placeholder="e.g. https://www.youtube.com/watch?v=dQw4w9WgXcQ" required>
                            <span class="field-hint" style="font-size:0.75rem; color:var(--muted); margin-top:0.3rem; display:block;">Paste YouTube video link. High-res thumbnail auto-generates if no file uploaded!</span>
                        </div>
                        <div class="form-field">
                            <label for="video-thumb">Custom Thumbnail (Optional)</label>
                            <input type="file" id="video-thumb" name="thumb" accept="image/*">
                        </div>
                        <div class="form-field">
                            <label for="video-desc">Description</label>
                            <textarea id="video-desc" name="desc" rows="3" placeholder="Brief description of project..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-full">Add Video Project</button>
                    </form>
                </div>

                <div class="admin-card span-2">
                    <h3>Video Projects</h3>
                    <div id="admin-video-list" class="admin-video-list"></div>
                </div>
            </div>
        </div>

        <!-- TAB 4: EXPERIENCE -->
        <div class="admin-tab-panel" id="tab-experience">
            <div class="admin-grid-layout">
                <div class="admin-card">
                    <h3>Add Experience Milestone</h3>
                    <p class="help-text">Add a milestone story and story photo for your Experience page timeline.</p>
                    <form id="add-experience-form" class="admin-form" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-field">
                                <label for="exp-year">Year Range</label>
                                <input type="text" id="exp-year" name="year" placeholder="e.g. 2024 — Now" required>
                            </div>
                            <div class="form-field">
                                <label for="exp-org">Organization / Location</label>
                                <input type="text" id="exp-org" name="org" placeholder="e.g. Independent / Taipei" required>
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="exp-role">Role / Position Title</label>
                            <input type="text" id="exp-role" name="role" placeholder="e.g. Freelance Director & Photographer" required>
                        </div>
                        <div class="form-field">
                            <label for="exp-detail">Story Description</label>
                            <textarea id="exp-detail" name="detail" rows="3" placeholder="Describe this milestone story..." required></textarea>
                        </div>
                        <div class="form-field">
                            <label for="exp-photo">Milestone Story Photo (Optional)</label>
                            <input type="file" id="exp-photo" name="photo" accept="image/*,.jpg,.jpeg,.png,.webp,.JPG,.JPEG">
                        </div>
                        <button type="submit" class="btn btn-full">Add Milestone Story</button>
                    </form>
                </div>

                <div class="admin-card span-2">
                    <h3>Experience Milestones</h3>
                    <div id="admin-experience-list" class="admin-video-list"></div>
                </div>
            </div>
        </div>

    </div>

</section>

<?php endif; ?>
</main>

<footer>
    <div class="footer-inner">
        <span class="logo">IAN SHIH</span>
        <span class="footer-copy">&copy; <?= date('Y') ?> Ian Shih. All rights reserved.</span>
        <div class="footer-links">
            <a href="https://instagram.com" target="_blank" rel="noopener">Instagram</a>
            <a href="https://behance.net" target="_blank" rel="noopener">Behance</a>
        </div>
    </div>
</footer>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" aria-modal="true" role="dialog" aria-label="Photo lightbox">
    <button class="lb-close" aria-label="Close">&times;</button>
    <button class="lb-prev" aria-label="Previous">&#8592;</button>
    <button class="lb-next" aria-label="Next">&#8594;</button>
    <div class="lb-img-wrap">
        <img src="" alt="" id="lb-img">
        <p id="lb-caption"></p>
    </div>
</div>

<!-- Video Modal -->
<div class="video-modal" id="video-modal" aria-modal="true" role="dialog" aria-label="YouTube Video Player">
    <button class="vm-close" id="vm-close" aria-label="Close Video">&times;</button>
    <div class="vm-player-wrap">
        <div class="vm-iframe-container" id="vm-iframe-container"></div>
    </div>
</div>

<script src="assets/js/main.js" defer></script>
<?php if ($page === 'admin'): ?>
<script src="assets/js/admin.js" defer></script>
<?php endif; ?>
</body>
</html>

