<?php
require_once __DIR__ . '/includes/college-images.php';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Contact The Pearl GSCMI for admissions guidance and institutional information.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/internal-pages.css">
    <link rel="icon" href="webImages/pearllogo.png" sizes="32x32">

    <title>Contact Us | The Pearl GSCMI</title>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>

    <section class="page-hero" style="background: url('webImages/sports.jpg') center/cover no-repeat;">
        <div class="container">
            <div class="page-hero-content">
                <span class="page-tag">Contact The Pearl</span>
                <h1 class="display-font">We are here to support your next educational step.</h1>
                <p class="lead mt-3">
                    For admissions guidance, institutional information, or general inquiries about The Pearl GSCMI,
                    you can connect with us through the contact options below.
                </p>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="page-title display-font">Get in touch</h2>
                <p class="page-subtitle">
                    Our contact page is designed to give students, families, and partners a clear path for starting the conversation.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-box text-center">
                        <div class="icon-badge"><span class="fa fa-envelope"></span></div>
                        <h5 class="display-font">Email</h5>
                        <p class="mb-0"><a href="mailto:info@thepearlgscmi.com">info@thepearlgscmi.com</a></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-box text-center">
                        <div class="icon-badge"><span class="fa fa-clock-o"></span></div>
                        <h5 class="display-font">Office Hours</h5>
                        <p class="mb-0">Monday to Saturday, 9:00 AM to 4:00 PM</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="contact-box text-center">
                        <div class="icon-badge"><span class="fa fa-map-marker"></span></div>
                        <h5 class="display-font">Location</h5>
                        <p class="mb-0">Pakistan</p>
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
                        <h3 class="display-font mb-3">Admission and information support</h3>
                        <p>
                            The Pearl GSCMI is presented as a wider educational group, so this page is designed
                            to support different kinds of inquiries from students, families, and institutional partners.
                        </p>
                        <ul class="simple-list">
                            <li>General information about schools, colleges, and institutional direction.</li>
                            <li>Guidance about academics, student development, and admissions conversations.</li>
                            <li>Coordination for visits, introductions, or administrative follow-up.</li>
                            <li>Support for understanding the wider Pearl educational network.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="highlight-panel">
                        <h3 class="display-font mb-3">Need a quick response?</h3>
                        <p class="mb-3">
                            Email is the clearest current contact path for the site. We also included office hours
                            so the page still feels complete even while leaving room for future contact details.
                        </p>
                        <p class="mb-4">
                            We encourage students and families to reach out during office hours for the clearest and fastest follow-up.
                        </p>
                        <div class="button-row">
                            <a href="mailto:info@thepearlgscmi.com" class="btn btn-light btn-lg">Send Email</a>
                            <a href="gallery.php" class="btn btn-outline-light btn-lg">View Gallery</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section pt-0">
        <div class="container">
            <div class="gallery-banner">
                <div class="row align-items-center g-4 mb-1">
                    <div class="col-lg-8">
                        <h3 class="display-font mb-2">A quick look at the Pearl story</h3>
                        <p class="mb-0">
                            These visuals reinforce the same themes throughout the site: student activity, institutional identity, and a broader educational vision.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="gallery.php" class="btn brand-button btn-lg">Open Full Gallery</a>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mt-1">
                    <div class="col">
                        <div class="card image-card border-0 h-100" <?php echo collegeImageCardAttributes('WhatsApp Image 2026-05-10 at 10.01.40 AM.jpeg'); ?>>
                            <div class="photo-media">
                                <img src="<?php echo collegeImage('WhatsApp Image 2026-05-10 at 10.01.40 AM.jpeg'); ?>" alt="The Pearl learning community">
                            </div>
                            <div class="card-body">
                                <span class="photo-tag">Learning Community</span>
                                <h5 class="card-title display-font">A growing educational network</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card image-card border-0 h-100" data-frame="landscape" data-fit="cover" data-focus="center">
                            <div class="photo-media">
                                <img src="webImages/sports.jpg" alt="Student participation and sports">
                            </div>
                            <div class="card-body">
                                <span class="photo-tag">Participation</span>
                                <h5 class="card-title display-font">Student life in motion</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card image-card border-0 h-100" data-frame="square" data-fit="contain" data-focus="center">
                            <div class="photo-media">
                                <img src="webImages/pearllogo.png" alt="The Pearl GSCMI logo">
                            </div>
                            <div class="card-body">
                                <span class="photo-tag">Identity</span>
                                <h5 class="card-title display-font">The Pearl brand direction</h5>
                            </div>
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
