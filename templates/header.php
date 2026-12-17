<?php
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');
$canonicalPath = $currentPage === 'index' ? BASE_URL : BASE_URL . $currentPage;
$canonicalUrl = rtrim(SITE_URL, '/') . $canonicalPath;
$ogImage = rtrim(SITE_URL, '/') . BASE_URL . 'assets/images/favicon/android-chrome-512x512.png';
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $pageTitle ?></title>
    <?php if (!empty($metaDescription)): ?>
        <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
    <?php endif; ?>
    <?php if (!empty($metaRobots)): ?>
        <meta name="robots" content="<?= htmlspecialchars($metaRobots) ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">

    <meta property="og:site_name" content="Chat'elier Web">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <?php if (!empty($metaDescription)): ?>
        <meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>">
    <?php endif; ?>
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400&family=Montserrat:wght@300;800&family=Sora:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="icon" href="assets/images/favicon/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/assets/images/favicon/android-chrome-192x192.png">
    <link rel="apple-touch-icon" href="/assets/images/favicon/apple-touch-icon.png">

    <?php if ($currentPage === 'index'): ?>
        <script type="application/ld+json">
    <?= json_encode([
                    "@context" => "https://schema.org",
                    "@graph" => [
                            [
                                    "@type" => "Organization",
                                    "@id" => rtrim(SITE_URL, '/') . BASE_URL . "#organization",
                                    "name" => "Chat'elier Web",
                                    "url" => rtrim(SITE_URL, '/') . BASE_URL,
                                    "logo" => rtrim(SITE_URL, '/') . BASE_URL . "assets/images/ChatelierLogoSeul.svg",
                                    "email" => "chatelier-web@outlook.fr",
                                    "address" => [
                                            "@type" => "PostalAddress",
                                            "streetAddress" => "44 av. Albert Einstein",
                                            "postalCode" => "17000",
                                            "addressLocality" => "La Rochelle",
                                            "addressCountry" => "FR",
                                    ],
                                    "sameAs" => [
                                            "https://www.linkedin.com/company/chat-elier-web/home/",
                                            "https://www.instagram.com/chatelierweb/",
                                            "https://www.facebook.com/profile.php?id=61594531187848",
                                    ],
                            ],
                            [
                                    "@type" => "WebSite",
                                    "@id" => rtrim(SITE_URL, '/') . BASE_URL . "#website",
                                    "name" => "Chat'elier Web",
                                    "url" => rtrim(SITE_URL, '/') . BASE_URL,
                                    "publisher" => ["@id" => rtrim(SITE_URL, '/') . BASE_URL . "#organization"],
                                    "inLanguage" => "fr-FR",
                            ],
                    ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
    <?php endif ?>

    <script defer src="assets/js/nuit.js"></script>
    <?php if($currentPage === "devis"): ?>
        <script defer type="module" src="assets/js/devis.js"></script>
    <?php elseif($currentPage === "contact"): ?>
        <script defer type="module" src="assets/js/contact.js"></script>
    <?php endif ?>
</head>

<body <?php if($currentPage === "nosRealisations") : ?>class="body-background" <?php elseif($currentPage === "ficheRealisationAgence"): ?>class="body-background" <?php endif ?> >
<header class="header">
    <a class="header__brand" href="<?= BASE_URL ?>" aria-label="Chat'elier Web, accueil">
        <svg class="header__logo" viewBox="0 0 64.532997 90.939003" aria-hidden="true">
            <use href="assets/images/ChatelierLogoSeul.svg#layer1"></use>
        </svg>
        <div class="header__titre-entreprise">
            <p class="header__nom">CHAT'ELIER</p>
            <p class="header__sous-titre">WEB</p>
        </div>
    </a>

    <div class="header__element-droite">
        <nav aria-label="Navigation principale" class="header__menu">
            <input type="checkbox" id="toggle" aria-label="Ouvrir le menu">
            <label class="header__burger" for="toggle" aria-hidden="true">
                <span></span><span></span><span></span>
            </label>
            <div class="header__pages">
                <a href="nosRealisations"
                   class="<?= $currentPage === 'nosRealisations' ? 'is-active' : '' ?>"
                        <?= $currentPage === 'nosRealisations' ? 'aria-current="page"' : '' ?>>Nos réalisations</a>
                <a href="nosServices"
                   class="<?= $currentPage === 'nosServices' ? 'is-active' : '' ?>"
                        <?= $currentPage === 'nosServices' ? 'aria-current="page"' : '' ?>>Nos services</a>
                <a href="nosEngagements"
                   class="<?= $currentPage === 'nosEngagements' ? 'is-active' : '' ?>"
                        <?= $currentPage === 'nosEngagements' ? 'aria-current="page"' : '' ?>>Nos engagements</a>
                <a href="contact"
                   class="header__contact-menu">Contacter l'équipe</a>
            </div>
        </nav>


        <button class="header__mode-nuit" id="modeNuit" type="button" aria-label="Mode nuit" aria-pressed="false">
            <svg class="icone-lune" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
            </svg>
            <svg class="icone-soleil" viewBox="0 0 60 60" aria-hidden="true">
                <path d="M30 37.5C32.0833 37.5 33.8542 36.7708 35.3125 35.3125C36.7708 33.8542 37.5 32.0833 37.5 30C37.5 27.9167 36.7708 26.1458 35.3125 24.6875C33.8542 23.2292 32.0833 22.5 30 22.5C27.9167 22.5 26.1458 23.2292 24.6875 24.6875C23.2292 26.1458 22.5 27.9167 22.5 30C22.5 32.0833 23.2292 33.8542 24.6875 35.3125C26.1458 36.7708 27.9167 37.5 30 37.5ZM30 42.5C26.5417 42.5 23.5938 41.2812 21.1562 38.8438C18.7188 36.4062 17.5 33.4583 17.5 30C17.5 26.5417 18.7188 23.5938 21.1562 21.1562C23.5938 18.7188 26.5417 17.5 30 17.5C33.4583 17.5 36.4062 18.7188 38.8438 21.1562C41.2812 23.5938 42.5 26.5417 42.5 30C42.5 33.4583 41.2812 36.4062 38.8438 38.8438C36.4062 41.2812 33.4583 42.5 30 42.5ZM12.5 32.5H2.5V27.5H12.5V32.5ZM57.5 32.5H47.5V27.5H57.5V32.5ZM27.5 12.5V2.5H32.5V12.5H27.5ZM27.5 57.5V47.5H32.5V57.5H27.5ZM16 19.375L9.6875 13.3125L13.25 9.625L19.25 15.875L16 19.375ZM46.75 50.375L40.6875 44.0625L44 40.625L50.3125 46.6875L46.75 50.375ZM40.625 16L46.6875 9.6875L50.375 13.25L44.125 19.25L40.625 16ZM9.625 46.75L15.9375 40.6875L19.375 44L13.3125 50.3125L9.625 46.75Z" fill="currentColor"  />
            </svg>
        </button>

        <a href="contact" class="header__contact">Ecrire a l'équipe</a>
    </div>
</header>
