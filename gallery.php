<?php
require_once __DIR__ . '/includes/college-images.php';

$leadershipGallery = [
    [
        'source' => 'college',
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.29 AM.jpeg',
        'tag' => 'Recognition',
        'title' => 'Leadership and encouragement',
        'text' => 'A visual reminder that student progress becomes stronger when appreciation feels personal.',
    ],
    [
        'source' => 'college',
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.30 AM.jpeg',
        'tag' => 'Mentorship',
        'title' => 'Small moments that matter',
        'text' => 'One-to-one recognition and guided support remain part of the Pearl story.',
    ],
    [
        'source' => 'college',
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.38 AM (1).jpeg',
        'tag' => 'Academic Confidence',
        'title' => 'Celebrating visible progress',
        'text' => 'Achievement becomes more meaningful when students can see their effort respected publicly.',
    ],
];

$studentLifeGallery = [
    [
        'source' => 'web',
        'file' => 'webImages/sports.jpg',
        'frame' => 'landscape',
        'fit' => 'cover',
        'focus' => 'center',
        'tag' => 'Sports',
        'title' => 'Participation beyond the classroom',
        'text' => 'Student life at the Pearl includes activity, teamwork, and opportunities to build confidence in public spaces.',
    ],
    [
        'source' => 'college',
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.38 AM.jpeg',
        'tag' => 'Team Spirit',
        'title' => 'Energy and coordination',
        'text' => 'Co-curricular moments help build collaboration, discipline, and presence.',
    ],
    [
        'source' => 'college',
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.40 AM.jpeg',
        'tag' => 'Learning Community',
        'title' => 'A large and growing student base',
        'text' => 'The Pearl identity supports the idea of a broader learning network that can serve larger communities over time.',
    ],
];

$identityGallery = [
    [
        'source' => 'web',
        'file' => 'webImages/pearllogo.png',
        'frame' => 'square',
        'fit' => 'contain',
        'focus' => 'center',
        'tag' => 'Identity',
        'title' => 'The Pearl brand mark',
        'text' => 'The navy-and-gold identity gives the Pearl a distinct visual voice rooted in trust, ambition, and clarity.',
    ],
    [
        'source' => 'web',
        'file' => 'webImages/pakmap.png',
        'frame' => 'square',
        'fit' => 'contain',
        'focus' => 'center',
        'tag' => 'Reach',
        'title' => 'A network designed to grow',
        'text' => 'The institution is presented as a scalable educational group with room to expand across regions and programs.',
    ],
    [
        'source' => 'college',
        'file' => 'WhatsApp Image 2026-05-10 at 10.01.39 AM.jpeg',
        'tag' => 'Pride',
        'title' => 'Outcomes with human connection',
        'text' => 'Academic visuals were selected to reinforce confidence, dignity, and meaningful student recognition.',
    ],
];

function galleryImageSrc(array $item): string
{
    return ($item['source'] ?? 'college') === 'web'
        ? $item['file']
        : collegeImage($item['file']);
}

function galleryImageAttributes(array $item): string
{
    if (($item['source'] ?? 'college') === 'web') {
        $frame = $item['frame'] ?? 'landscape';
        $fit = $item['fit'] ?? 'contain';
        $focus = $item['focus'] ?? 'center';

        return sprintf(
            'data-frame="%s" data-fit="%s" data-focus="%s"',
            htmlspecialchars($frame, ENT_QUOTES),
            htmlspecialchars($fit, ENT_QUOTES),
            htmlspecialchars($focus, ENT_QUOTES)
        );
    }

    return collegeImageCardAttributes($item['file']);
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Gallery of visuals, student moments, and institutional identity for The Pearl GSCMI.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/internal-pages.css">
    <link rel="icon" href="webImages/pearllogo.png" sizes="32x32">

    <title>Gallery | The Pearl GSCMI</title>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>

    <section class="page-hero" style="background: url('webImages/sports.jpg') center/cover no-repeat;">
        <div class="container">
            <div class="page-hero-content">
                <span class="page-tag">Visual Story</span>
                <h1 class="display-font">Images that support the Pearl story of learning, leadership, and growth.</h1>
                <p class="lead mt-3">
                    This gallery brings together leadership moments, student participation, and institutional identity
                    so visitors can understand the wider Pearl story through visuals.
                </p>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="container">
            <div class="text-center">
                <h2 class="page-title display-font">Leadership and recognition</h2>
                <p class="section-note">
                    The strongest academic visuals are the ones that make students feel encouraged, respected, and visible.
                </p>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mt-1">
                <?php foreach ($leadershipGallery as $item): ?>
                    <div class="col">
                        <div class="card image-card border-0 h-100" <?php echo galleryImageAttributes($item); ?>>
                            <div class="photo-media">
                                <img src="<?php echo galleryImageSrc($item); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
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
            <div class="text-center">
                <h2 class="page-title display-font">Student life and participation</h2>
                <p class="section-note">
                    A healthy educational environment includes activity, visibility, teamwork, and space for students to grow with one another.
                </p>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mt-1">
                <?php foreach ($studentLifeGallery as $item): ?>
                    <div class="col">
                        <div class="card image-card border-0 h-100" <?php echo galleryImageAttributes($item); ?>>
                            <div class="photo-media">
                                <img src="<?php echo galleryImageSrc($item); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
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
            <div class="text-center">
                <h2 class="page-title display-font">Identity and institutional reach</h2>
                <p class="section-note">
                    The Pearl site is designed to feel like a wider educational system, not only a renamed campus homepage.
                </p>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mt-1">
                <?php foreach ($identityGallery as $item): ?>
                    <div class="col">
                        <div class="card image-card border-0 h-100" <?php echo galleryImageAttributes($item); ?>>
                            <div class="photo-media">
                                <img src="<?php echo galleryImageSrc($item); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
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

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
