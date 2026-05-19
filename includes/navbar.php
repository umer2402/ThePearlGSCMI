<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$navLinks = [
    ['label' => 'Home', 'href' => 'index.php'],
    ['label' => 'Academics', 'href' => 'academic.php'],
    ['label' => 'About Us', 'href' => 'about.php'],
    ['label' => 'Gallery', 'href' => 'gallery.php'],
    ['label' => 'Contact', 'href' => 'contact.php'],
];
?>
<nav class="navbar navbar-expand-lg site-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand brand-lockup" href="index.php">
            <span class="brand-seal">P</span>
            <span class="brand-text">
                <span class="brand-title">The Pearl GSCMI</span>
                <span class="brand-subtitle">Schools, Colleges &amp; Management Institutes</span>
            </span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#siteNavbar"
            aria-controls="siteNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="siteNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <?php foreach ($navLinks as $link): ?>
                    <?php $isCurrent = $currentPage === $link['href']; ?>
                    <li class="nav-item">
                        <a
                            class="nav-link<?php echo $isCurrent ? ' is-current' : ''; ?>"
                            <?php echo $isCurrent ? 'aria-current="page"' : ''; ?>
                            href="<?php echo htmlspecialchars($link['href']); ?>"
                        >
                            <?php echo htmlspecialchars($link['label']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-lg-none mt-3">
                <a class="btn admission-button w-100" href="contact.php">Admission Desk</a>
            </div>
        </div>

        <div class="d-none d-lg-flex">
            <a class="btn admission-button" href="contact.php">Admission Desk</a>
        </div>
    </div>
</nav>
