<?php

require __DIR__ . '/../config.php';

$pageTitle = "Merci pour votre demande";
$metaDescription = "Votre demande de devis a bien été transmise à l'équipe de Chat'elier Web, qui reviendra vers vous sous 72h ouvrées.";
$metaRobots = "noindex, follow";

require __DIR__ . '/../templates/header.php';

?>

<img class="page-background page-background--services page-background--jour"
     src="./assets/images/svg/fonds/nosServices.svg" alt="fond page café jour">
<img class="page-background page-background--services page-background--nuit"
     src="./assets/images/svg/fonds/NosServices-nuit.svg" alt="fond page café nuit" loading="lazy">
<main class="main">
    <header class="main__header main__header--thank">

        <h1 class="main__title main__title--thank">
            Merci pour votre demande&nbsp;!
        </h1>

        <span class="thank-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M7.5 12.5l3 3 6-6.5"/>
                </svg>
            </span>

        <p class="main__intro">
            Votre demande de devis a bien été enregistrée. Notre équipe l'étudie et revient vers vous dans les
            plus brefs délais, par e-mail ou par téléphone, pour affiner ensemble votre projet.
        </p>
    </header>

    <section class="main__section">
        <div class="thank-actions">
            <a href="<?= BASE_URL ?>" class="main__button main__button--thank">Retour à l'accueil</a>
            <a href="devis" class="main__button main__button--thank">Faire une nouvelle demande</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
