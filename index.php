<?php
require_once __DIR__ . '/includes/college-images.php';

$homePromos = [
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.29 AM.jpeg',
        'tag' => 'Recognition Culture',
        'title' => 'Student Achievement Moments',
        'text' => 'The Pearl celebrates progress openly so learners grow with confidence, motivation, and a visible sense of purpose.',
    ],
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.30 AM.jpeg',
        'tag' => 'Mentorship',
        'title' => 'Guidance That Feels Personal',
        'text' => 'We believe educational leadership works best when students feel seen, supported, and challenged at the right time.',
    ],
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.38 AM (1).jpeg',
        'tag' => 'Academic Pride',
        'title' => 'Recognition Beyond Results',
        'text' => 'Certificates, presentations, and public appreciation help students connect achievement with long-term ambition.',
    ],
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.40 AM.jpeg',
        'tag' => 'Learning Community',
        'title' => 'A Network Ready for Growth',
        'text' => 'From classroom discipline to large-scale academic planning, our system is built to serve expanding student communities.',
    ],
];

$networkPillars = [
    'School campuses focused on strong foundations, care, and character building.',
    'College pathways that strengthen board preparation, confidence, and future readiness.',
    'Management systems that support teachers, operations, and academic quality at scale.',
    'Student growth through co-curricular activities, leadership opportunities, and guidance.',
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="The Pearl GSCMI is a growing network of schools, colleges, and management institutes committed to academic excellence and student development.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="webImages/pearllogo.png" sizes="32x32">

    <title>The Pearl GSCMI | Group of School and Colleges Management Institutes</title>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>

    <section class="home-hero" style="background: url('<?php echo collegeImage('WhatsApp Image 2026-05-10 at 10.01.40 AM.jpeg'); ?>') center/cover no-repeat;">
        <div class="container">
            <div class="hero-shell">
                <span class="eyebrow">The Pearl GSCMI</span>
                <h1 class="hero-title display-font">A future-focused network of schools, colleges, and management institutes.</h1>
                <p class="hero-copy">
                    The Pearl GSCMI brings together guided learning, disciplined classrooms, institutional leadership,
                    and student development so every campus can move forward with clarity and confidence.
                </p>
                <div class="button-row justify-content-center mt-4">
                    <a href="academic.php" class="btn brand-button btn-lg">Explore Academics</a>
                    <a href="about.php" class="btn brand-outline btn-lg">About The Pearl</a>
                </div>
            </div>
        </div>
    </section>

    <section class="feature-band">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="feature-card">
                        <span class="feature-icon"><span class="fa fa-graduation-cap"></span></span>
                        <h4>Academic Direction</h4>
                        <p>
                            Our learning model emphasizes strong foundations, consistent progress,
                            and results that come from planning rather than pressure alone.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card emphasis-card">
                        <span class="feature-icon"><span class="fa fa-sitemap"></span></span>
                        <h4>Connected Educational Network</h4>
                        <p>
                            The Pearl is designed as a group system where campuses, teachers,
                            and management teams stay aligned around shared educational standards.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <span class="feature-icon"><span class="fa fa-line-chart"></span></span>
                        <h4>Student Growth</h4>
                        <p>
                            Beyond classroom instruction, we invest in confidence, communication,
                            co-curricular involvement, and the habits students carry into the future.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section compact-section">
        <div class="container">
            <div class="text-center">
                <span class="section-kicker">Highlights</span>
                <h2 class="section-heading">What the Pearl experience looks like</h2>
                <p class="section-intro centered">
                    The Pearl experience is built around visible student growth, a coordinated institutional identity,
                    and an educational message that feels disciplined, ambitious, and future-ready.
                </p>
                <hr class="section-divider">
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4 mt-3">
                <?php foreach ($homePromos as $promo): ?>
                    <div class="col">
                        <div class="card home-promo-card border-0 h-100" <?php echo collegeImageCardAttributes($promo['file']); ?>>
                            <div class="home-promo-media">
                                <img src="<?php echo collegeImage($promo['file']); ?>" alt="<?php echo htmlspecialchars($promo['title']); ?>">
                            </div>
                            <div class="card-body">
                                <span class="home-promo-tag"><?php echo htmlspecialchars($promo['tag']); ?></span>
                                <h5 class="display-font"><?php echo htmlspecialchars($promo['title']); ?></h5>
                                <p><?php echo htmlspecialchars($promo['text']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="content-section pt-0">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="section-kicker">Identity</span>
                    <h2 class="section-heading">A brand built around trust, direction, and ambition</h2>
                    <p class="section-intro">
                        The Pearl GSCMI stands for more than one campus or one level of education. It represents a
                        coordinated vision where schools, colleges, and management systems work together to create
                        stronger learning environments and more confident student journeys.
                    </p>
                    <div class="soft-surface mt-4">
                        <ul class="bullet-list" style="color: var(--pearl-ink);">
                            <li style="border-color: rgba(20, 40, 69, 0.08); color: var(--pearl-ink);">Structured academic planning across learning stages.</li>
                            <li style="border-color: rgba(20, 40, 69, 0.08); color: var(--pearl-ink);">Leadership and management support that strengthens campus quality.</li>
                            <li style="border-color: rgba(20, 40, 69, 0.08); color: var(--pearl-ink);">A student-centered environment that values both discipline and care.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="logo-card h-100">
                        <div class="logo-stage h-100">
                            <img src="webImages/pearllogo.png" alt="The Pearl GSCMI identity" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section pt-0">
        <div class="container">
            <div class="network-panel">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                        <div class="map-shell">
                            <img src="webImages/pakmap.png" alt="Pakistan map showing the vision of a connected network">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="section-kicker" style="background: rgba(255, 255, 255, 0.08); color: #ffffff;">Our Network</span>
                        <h3 class="display-font mt-3">An educational system designed to grow across Pakistan</h3>
                        <p class="mt-3">
                            The Pearl GSCMI is positioned as a scalable education group that can support learners,
                            educators, and institutional teams through a shared commitment to academic quality and operational clarity.
                        </p>
                        <ul class="campus-list mt-4">
                            <?php foreach ($networkPillars as $pillar): ?>
                                <li><?php echo htmlspecialchars($pillar); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section pt-0">
        <div class="container">
            <div class="text-center">
                <span class="section-kicker">Why The Pearl</span>
                <h2 class="section-heading">A different approach to educational growth</h2>
                <p class="section-intro centered">
                    The Pearl combines institutional clarity, student-centered growth, and a more premium visual identity
                    so the group feels established, coordinated, and ready to expand.
                </p>
            </div>

            <div class="row g-4 mt-3">
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <span class="value-icon"><span class="fa fa-university"></span></span>
                        <h3>Leadership-Led Systems</h3>
                        <p>
                            Academic direction becomes stronger when campus leadership, teacher support,
                            and student systems move together rather than separately.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <span class="value-icon"><span class="fa fa-users"></span></span>
                        <h3>Whole-Student Development</h3>
                        <p>
                            The Pearl values academics, confidence, communication, discipline, and healthy
                            participation so students develop in balanced and meaningful ways.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="value-card">
                        <span class="value-icon"><span class="fa fa-lightbulb-o"></span></span>
                        <h3>Future Readiness</h3>
                        <p>
                            Our message is simple: prepare students not only for exams,
                            but for responsibility, opportunity, and long-term progress.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section pt-0">
        <div class="container">
            <div class="cta-panel">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <span class="section-kicker" style="background: rgba(255, 255, 255, 0.08); color: #ffffff;">Student Life</span>
                        <h2 class="display-font mt-3">Learning should stretch beyond the classroom.</h2>
                        <p class="mt-3 mb-4">
                            Sports, mentorship, events, recognition, and shared campus moments help students grow into
                            stronger communicators, better teammates, and more confident young leaders.
                        </p>
                        <ul class="bullet-list">
                            <li>Co-curricular opportunities that build confidence and belonging.</li>
                            <li>Recognition systems that keep motivation visible and meaningful.</li>
                            <li>Guided environments where discipline and encouragement work together.</li>
                        </ul>
                        <div class="button-row mt-4">
                            <a href="gallery.php" class="btn brand-button btn-lg">View Gallery</a>
                            <a href="contact.php" class="btn brand-outline btn-lg">Contact Us</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="webImages/sports.jpg" alt="Student sports and participation at The Pearl GSCMI" class="img-fluid image-polish">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
