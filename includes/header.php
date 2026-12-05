<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle ?? 'Axis Bank | Credit Card Services & Enquiries') ?></title>
    <meta name="description" content="Explore Axis Bank service information, protection-plan enquiries, rewards guidance and application assistance. Independent service website.">
    <meta name="theme-color" content="#a91f5d">
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <meta property="og:title" content="Axis Bank | Credit Card Services">
    <meta property="og:description" content="A convenient place to explore service information and submit an enquiry.">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="topbar">
        <div class="container topbar-inner">
            <div>
                <span><i class="bi bi-telephone">

                    </i> <?= h(CONTACT_PHONE_DISPLAY) ?></span>
                <span><i class="bi bi-envelope"></i> <?= h(CONTACT_EMAIL) ?></span>
                <span class="d-none d-lg-inline"><i class="bi bi-geo-alt"></i> <?= h(CONTACT_ADDRESS) ?></span>
            </div>
            <div class="socials">
                <a href="<?= h(SOCIAL_LINKS['facebook']) ?>" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="<?= h(SOCIAL_LINKS['instagram']) ?>" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="<?= h(SOCIAL_LINKS['linkedin']) ?>" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="<?= h(SOCIAL_LINKS['youtube']) ?>" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg sticky-top main-nav">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span><img src="assets/images/logo.webp" width="200" alt="">
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#plans">Protection Plans</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-primary-soft" href="tel:<?= h(CONTACT_PHONE) ?>"><i class="bi bi-telephone"></i> Call Now</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main>