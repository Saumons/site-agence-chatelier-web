<?php

require __DIR__ . '/../config.php';

$pageTitle = "Accueil";

require __DIR__ . '/../templates/header.php';

?>

<img class="page-background page-background--accueil" src="assets/images/svg/fonds/accueil.svg" alt="">

<main class="main main--home">
    <header class="main__header">
        <h1 class="main__title">
            Chat'elier Web
        </h1>
        <h2 class="main__subtitle">
            Des projets agiles, des résultats au poil
        </h2>
    </header>

    <section class="main__section main__section--identity">
        <h2 class="main__subtitle">
            Qui sommes-nous ?
        </h2>
        <p class="main__paragraph">
            Nous sommes une équipe de 4 talents réunis autour d’une ambition commune : proposer notre expertise pour vos projets.
            <br><br>
            Portés par l’écologie, la proximité, et l’humain, nous mettons ces exigences à votre service pour coconstruire ensemble des approches sur-mesures pour répondre à vos besoins.
        </p>
    </section>

    <section class="main__section main__section--team">
        <h2 class="main__subtitle">
            Notre Équipe
        </h2>
        <article class="main__article card-member">
            <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Falafel Picard">
            <div class="card-member__texts">
                <h3 class="card-member__name">Raphael Girard</h3>
                <p class="card-member__description">Responsable du développement back-end et membre fondateur de Chat’elier Web.</p>
            </div>
        </article>

        <article class="main__article card-member card-member--inverted">
            <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Clovis Jouanneau">
            <div class="card-member__texts">
                <h3 class="card-member__name">Clovis Jouanneau</h3>
                <p class="card-member__description">Responsable git et membre fondateur de Chat’elier Web.</p>
            </div>
        </article>

        <article class="main__article card-member">
            <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Eydan Gannot">
            <div class="card-member__texts">
                <h3 class="card-member__name">Eydan Gannot</h3>
                <p class="card-member__description">Responsable graphiste et membre fondateur de Chat’elier Web.</p>
            </div>
        </article>

        <article class="main__article card-member card-member--inverted">
            <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Dorian Adam">
            <div class="card-member__texts">
                <h3 class="card-member__name">Dorain Adam</h3>
                <p class="card-member__description">Responsable du développement front-end et membre fondateur de Chat’elier Web.</p>
            </div>
        </article>
    </section>

    <section class="main__section main__section--engagements">
        <h2 class="main__subtitle">
            Nos Engagements
        </h2>
        <p class="main__paragraph">
            <h3>Un atelier, pas une usine :</h3>
            <br>
            L'IA nous donne un coup de patte, mais ne prend jamais les commandes ! Nous l'utilisons avec discernement, en gardant toujours un regard humain sur nos créations et une attention particulière à vos données.
            <br><br><br>
            <h3>Une patte Verte:</h3>
            <br>
            Parce que chaque clic a son impact, nous privilégions un web plus sobre. Des sites optimisés, des hébergements responsables et moins de superflu : nous faisons attention à la trace que nous laissons.
            <br><br><br>
            <h3>Chat, mais humain avant tout:</h3>
            <br>
            Nous croyons qu'un web plus ouvert se construit aussi par le partage. Transmettre nos connaissances, accompagner les jeunes talents et faire découvrir les métiers du numérique font partie de nos ambitions.
        </p>
        <a href="nosEngagements.php" class="main__button main__button--engagements">Placeholder</a>
    </section>

    <section class="main__section main__section--projects">
        <h2 class="main__subtitle">
            Nos Projets
        </h2>
        <div class="main__cards">
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/DDTM.png" alt="Photo de projet">
                <h3 class="card-project__name">Application Web de la Direction Départementale des Territoires et de la Mer de la Rochelle</h3>
                <p class="card-project__description">Application de gestion de données réalisées en React.js et en Symfony</p>
            </article>
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/Logo-lorgnette.svg" alt="Photo de projet">
                <h3 class="card-project__name">Site vitrine du théâtre de la Lorgnette</h3>
                <p class="card-project__description">Site réalisé en wordpress</p>
            </article>
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/landscape.jpg" alt="Photo de projet">
                <h3 class="card-project__name">Projet1</h3>
                <p class="card-project__description">Description du projet 1</p>
            </article>
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/landscape.jpg" alt="Photo de projet">
                <h3 class="card-project__name">Projet1</h3>
                <p class="card-project__description">Description du projet 1</p>
            </article>
        </div>
        <!--<a href="nosRealisations.php" class="main__button main__button--projects">Placeholder</a>-->
    </section>

    <section class="main__section main__section--services">
        <h2 class="main__subtitle">
            Nos Services
        </h2>
        <div class="main__cards">
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/siteVitrine.jpg" alt="Photo de projet">
                <h3 class="card-project__name">Site vitrine</h3>
                <p class="card-project__description">A partir de 900€ HT</p>
            </article>
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/ecommerce.jpg" alt="Photo de projet">
                <h3 class="card-project__name">E-commerce</h3>
                <p class="card-project__description">A partir 3200€ HT</p>
            </article>
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/ubereats-web-app.jpg" alt="Photo de projet">
                <h3 class="card-project__name">Application Web</h3>
                <p class="card-project__description">A partir de 6 900€ HT</p>
            </article>

        </div>
        <a href="nosServices.php" class="main__button main__button--projects">Faire un devis</a>
    </section>

</main>


<?php require __DIR__ . '/../templates/footer.php'; ?>