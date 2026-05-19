<?php
$guidingValues = [
    [
        'icon' => 'fa-compass',
        'title' => 'Clear Direction',
        'text' => 'We believe institutions perform better when their academic priorities, student expectations, and management systems are clearly aligned.',
    ],
    [
        'icon' => 'fa-heart-o',
        'title' => 'Care with Discipline',
        'text' => 'The Pearl promotes a learning environment where order, support, and belonging work together instead of competing with one another.',
    ],
    [
        'icon' => 'fa-flag',
        'title' => 'Growth with Purpose',
        'text' => 'Our long-term aim is to help students and educators keep moving toward stronger outcomes, stronger confidence, and stronger institutions.',
    ],
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Learn more about The Pearl GSCMI, its mission, values, and educational vision.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/internal-pages.css">
    <link rel="icon" href="webImages/pearllogo.png" sizes="32x32">

    <title>About Us | The Pearl GSCMI</title>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>

    <section class="page-hero" style="background: url('webImages/sports.jpg') center/cover no-repeat;">
        <div class="container">
            <div class="page-hero-content">
                <span class="page-tag">About The Pearl</span>
                <h1 class="display-font">A growing educational group shaped by purpose, structure, and student potential.</h1>
                <p class="lead mt-3">
                    The Pearl GSCMI is designed as a connected system for schools, colleges, and management institutes
                    that want to combine academic quality with clear leadership and meaningful student growth.
                </p>
                <div class="button-row mt-4">
                    <a href="gallery.php" class="btn brand-button btn-lg">View Campus Story</a>
                    <a href="contact.php" class="btn brand-outline btn-lg">Connect With Us</a>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="card image-card feature-image-card border-0 h-100" data-frame="square" data-fit="contain" data-focus="center">
                        <div class="photo-media">
                            <img src="webImages/pearllogo.png" alt="The Pearl GSCMI logo">
                        </div>
                        <div class="card-body">
                            <span class="photo-tag">Institutional Identity</span>
                            <h5 class="card-title display-font">A shared banner for multi-level education</h5>
                            <p class="card-text">
                                The Pearl identity is meant to represent one coordinated educational direction across
                                schools, colleges, and academic management systems.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="soft-panel">
                        <h3 class="display-font mb-3">Who We Are</h3>
                        <p>
                            The Pearl GSCMI stands for Group of School and Colleges Management Institutes. We are building
                            the organization as an educational network where academics, leadership, and institutional systems
                            work together rather than in isolation.
                        </p>
                        <p class="mb-0">
                            That means supporting learners at different stages, strengthening educators, and building
                            campuses that can grow with consistency, discipline, and long-term vision.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section pt-0">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="page-title display-font">Our Mission and Vision</h2>
                <p class="page-subtitle">
                    The Pearl aims to create a culture where management quality and student experience strengthen one another.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="page-card">
                        <div class="icon-badge"><span class="fa fa-bullseye"></span></div>
                        <h4 class="display-font">Our Mission</h4>
                        <p>
                            To provide structured, value-driven education across schools, colleges, and management institutes
                            through focused teaching, responsible leadership, and systems that help students progress with confidence.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="page-card">
                        <div class="icon-badge"><span class="fa fa-binoculars"></span></div>
                        <h4 class="display-font">Our Vision</h4>
                        <p>
                            To become a trusted educational group recognized for academic discipline, student growth,
                            and management practices that help campuses expand with clarity and quality.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section pt-0">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="page-title display-font">Guiding Values</h2>
                <p class="page-subtitle">
                    These values shape the tone of the website and the kind of organization the Pearl is meant to represent.
                </p>
            </div>

            <div class="row g-4">
                <?php foreach ($guidingValues as $value): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="page-card text-center">
                            <div class="icon-badge"><span class="fa <?php echo htmlspecialchars($value['icon']); ?>"></span></div>
                            <h4 class="display-font"><?php echo htmlspecialchars($value['title']); ?></h4>
                            <p><?php echo htmlspecialchars($value['text']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="page-section pt-0">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="highlight-panel">
                        <h3 class="display-font mb-3">How the network is positioned</h3>
                        <p>
                            The Pearl GSCMI is presented as a connected educational ecosystem rather than a single standalone campus.
                        </p>
                        <ul class="simple-list mb-0">
                            <li>School education that builds foundations and good habits.</li>
                            <li>College pathways that strengthen academic readiness and ambition.</li>
                            <li>Management support that improves institutional planning and consistency.</li>
                            <li>Student development through guidance, events, and participation.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card image-card feature-image-card border-0 h-100" data-frame="square" data-fit="contain" data-focus="center">
                        <div class="photo-media">
                            <img src="webImages/pakmap.png" alt="The Pearl GSCMI network vision in Pakistan">
                        </div>
                        <div class="card-body">
                            <span class="photo-tag">Educational Reach</span>
                            <h5 class="card-title display-font">Built with room to expand</h5>
                            <p class="card-text">
                                The visual language and content structure support a broader network identity that can grow as campuses and programs evolve.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
