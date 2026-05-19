<?php
require_once __DIR__ . '/includes/college-images.php';

$academicHighlights = [
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.29 AM.jpeg',
        'tag' => 'Recognition',
        'title' => 'Achievement That Feels Visible',
        'text' => 'Students respond strongly when hard work is recognized with sincerity, celebration, and clear encouragement.',
    ],
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.30 AM.jpeg',
        'tag' => 'Mentorship',
        'title' => 'Support at the Right Time',
        'text' => 'Academic culture improves when guidance is active, consistent, and close to the student experience.',
    ],
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.38 AM (1).jpeg',
        'tag' => 'Progress',
        'title' => 'Confidence Through Recognition',
        'text' => 'Acknowledging effort publicly strengthens motivation and helps students connect learning with personal growth.',
    ],
    [
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.39 AM.jpeg',
        'tag' => 'Pride',
        'title' => 'Results With Human Meaning',
        'text' => 'Strong outcomes matter most when students and families feel that learning is building confidence as well as performance.',
    ],
];

$studentOutcomes = [
    'Board and college preparation supported by structure, routine, and clear expectations.',
    'Classroom systems that encourage participation, communication, and confidence.',
    'A culture where academic planning, events, and recognition all reinforce one another.',
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Explore the academic direction and student development approach of The Pearl GSCMI.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/internal-pages.css">
    <link rel="icon" href="webImages/pearllogo.png" sizes="32x32">

    <title>Academics | The Pearl GSCMI</title>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>

    <section class="page-hero" style="background: url('<?php echo collegeImage('WhatsApp Image 2026-05-10 at 10.01.40 AM.jpeg'); ?>') center/cover no-repeat;">
        <div class="container">
            <div class="page-hero-content">
                <span class="page-tag">Academic Direction</span>
                <h1 class="display-font">Academics that combine discipline, guidance, and future readiness.</h1>
                <p class="lead mt-3">
                    The Pearl GSCMI presents its academic model as more than classroom delivery. It is a structured
                    learning system supported by management, mentorship, recognition, and student motivation.
                </p>
                <div class="button-row mt-4">
                    <a href="contact.php" class="btn brand-button btn-lg">Talk to Admissions</a>
                    <a href="gallery.php" class="btn brand-outline btn-lg">View Student Story</a>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="page-title display-font">Our Academic Approach</h2>
                <p class="page-subtitle">
                    Our academic story combines classroom progress, student recognition, and institutional leadership so learning feels both structured and motivating.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="page-card text-center">
                        <div class="icon-badge"><span class="fa fa-book"></span></div>
                        <h4 class="display-font">Strong Foundations</h4>
                        <p>
                            The Pearl is framed around steady academic growth, concept clarity,
                            and classroom discipline that helps students build confidence over time.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="page-card text-center">
                        <div class="icon-badge"><span class="fa fa-users"></span></div>
                        <h4 class="display-font">Guided Learning</h4>
                        <p>
                            Mentorship, feedback, and management support are positioned as active parts
                            of the learning experience rather than separate administrative functions.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="page-card text-center">
                        <div class="icon-badge"><span class="fa fa-briefcase"></span></div>
                        <h4 class="display-font">Future Readiness</h4>
                        <p>
                            Students are encouraged to see education as preparation for responsibility,
                            communication, leadership, and the next stage of their journey.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section pt-0">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="soft-panel">
                        <h3 class="display-font mb-3">Learning areas we prioritize</h3>
                        <ul class="simple-list">
                            <?php foreach ($studentOutcomes as $outcome): ?>
                                <li><?php echo htmlspecialchars($outcome); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card image-card feature-image-card border-0 h-100" <?php echo collegeImageCardAttributes('WhatsApp Image 2026-05-10 at 10.01.39 AM.jpeg'); ?>>
                        <div class="photo-media">
                            <img src="<?php echo collegeImage('WhatsApp Image 2026-05-10 at 10.01.39 AM.jpeg'); ?>" alt="Student recognition at The Pearl GSCMI">
                        </div>
                        <div class="card-body">
                            <span class="photo-tag">Academic Culture</span>
                            <h5 class="card-title display-font">Recognition strengthens performance</h5>
                            <p class="card-text">
                                The academic message of the Pearl is not only about results. It is also about
                                building confidence, direction, and a stronger connection between effort and achievement.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section pt-0">
        <div class="container">
            <div class="text-center">
                <h2 class="page-title display-font">Moments that reflect our academic culture</h2>
                <p class="section-note">
                    We selected images that support the Pearl story through guidance, recognition, and student-facing academic moments.
                </p>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4 mt-1">
                <?php foreach ($academicHighlights as $item): ?>
                    <div class="col">
                        <div class="card image-card border-0 h-100" <?php echo collegeImageCardAttributes($item['file']); ?>>
                            <div class="photo-media">
                                <img src="<?php echo collegeImage($item['file']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            </div>
                            <div class="card-body">
                                <span class="photo-tag"><?php echo htmlspecialchars($item['tag']); ?></span>
                                <h5 class="card-title display-font"><?php echo htmlspecialchars($item['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($item['text']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="page-section pt-0">
        <div class="container">
            <div class="highlight-panel">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h3 class="display-font mb-3">What makes this academic positioning different</h3>
                        <p class="mb-0">
                            The Pearl GSCMI is presented as a system where academic discipline, management quality,
                            student motivation, and campus culture support one another. That gives the site a more complete
                            story than a page focused only on subjects or admissions.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="contact.php" class="btn btn-light btn-lg">Start a Conversation</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
