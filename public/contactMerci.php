<?php

require __DIR__ . '/../config.php';

$pageTitle = "Merci pour votre message";

require __DIR__ . '/../templates/header.php';

?>

    <img class="page-background page-background--contact-merci" src="./assets/images/svg/fonds/contact.svg" alt="">

    <main class="main">
        <header class="main__header">
            <span class="main__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M7.5 12.5l3 3 6-6.5"/>
                </svg>
            </span>

            <h1 class="main__title">
                Merci pour votre message&nbsp;!
            </h1>

            <p class="main__intro">
                Votre message a bien été envoyé. Notre équipe l'étudie et revient vers vous dans les plus brefs
                délais, par e-mail ou par téléphone.
            </p>
        </header>

        <section class="main__section">
            <div class="main__actions">
                <a href="index.php" class="main__button main__button--home">Retour à l'accueil</a>
                <a href="contact.php" class="main__button main__button--contact">Envoyer un nouveau message</a>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
