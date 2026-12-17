<?php

require __DIR__ . '/../config.php';

$pageTitle = "Merci pour votre message";
$metaDescription = "Votre message a bien été envoyé à l'équipe de Chat'elier Web, qui reviendra vers vous dans les meilleurs délais.";
$metaRobots = "noindex, follow";

require __DIR__ . '/../templates/header.php';

?>

<img class="page-background page-background--contact-merci" src="./assets/images/svg/fonds/contactDesktop.svg" alt="">

<main class="main">
    <header class="main__header main__header--thank">

        <h1 class="main__title main__title--thank">
            Merci pour votre message&nbsp;!
        </h1>

        <span class="thank-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M7.5 12.5l3 3 6-6.5"/>
                </svg>
            </span>

        <p class="main__intro">
            Votre message a bien été envoyé. Notre équipe l'étudie et revient vers vous dans les plus brefs
            délais, par e-mail ou par téléphone.
        </p>
    </header>

    <section class="main__section">
        <div class="thank-actions">
            <a href="<?= BASE_URL ?>" class="main__button main__button--thank">Retour à l'accueil</a>
            <a href="contact" class="main__button main__button--thank">Envoyer un nouveau message</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
