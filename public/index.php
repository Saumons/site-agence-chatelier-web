<?php

require __DIR__ . '/../config.php';

$pageTitle = "Agence web La Rochelle | Sites internet sur mesure – Chat'elier Web";
$metaDescription = "Chat'elier Web, agence web indépendante à La Rochelle : sites vitrines, e-commerce et applications sur-mesure conçus par une équipe de 4 développeurs.";

require __DIR__ . '/../templates/header.php';

?>

    <img class="page-background page-background--accueil page-background--jour"
         src="./assets/images/svg/fonds/Accueil.svg" alt="fond page La Rochelle jour" loading="lazy">
    <img class="page-background page-background--accueil page-background--nuit"
         src="./assets/images/svg/fonds/Accueil-nuit.svg" alt="fond page La Rochelle nuit" width="1920" height="970" loading="lazy">

    <main class="main main--home">
        <header class="main__header">
            <h1 class="main__title">
                Chat'elier Web
            </h1>
            <h2 class=" slogan">
                Des <strong>projets agiles</strong>, des résultats au poil
            </h2>
        </header>

        <section class="main__section main__section--identity">
            <h2 class="main__subtitle">
                Qui sommes-nous ?
            </h2>
            <div class="identity-box">
                <p class="main__paragraph">
                    Nous sommes une équipe de <strong>4 talents</strong> réunis autour d’une ambition commune : proposer notre <strong>expertise</strong> pour vos <strong>projets web</strong>.
                    <br><br>
                    Portés par l’<strong>écologie</strong>, la <strong>proximité</strong>, et l’<strong>humain</strong>, nous mettons ces exigences à votre service pour coconstruire ensemble des <strong>approches sur-mesures</strong> pour répondre à vos besoins.
                </p>
            </div>
        </section>

        <section class="main__section main__section--team">
            <h2 class="main__subtitle">
                Notre Équipe
            </h2>
            <div class="card-member__container">
                <article class="main__article card-member card-member--1">
                    <picture class="card-member__picture">
                        <source srcset="./assets/images/placeholders/raph1.webp" type="image/webp">
                        <img class="card-member__image" src="./assets/images/placeholders/raph1.jpg" alt="Raphael Girard" width="320" height="320" loading="lazy">
                    </picture>
                    <div class="card-member__texts">
                        <span class="card-member__role card-member__role--back">Dév. back-end</span>
                        <h3 class="card-member__name">Raphael Girard</h3>
                        <p class="card-member__description">Membre fondateur de Chat’elier Web, il conçoit la partie <strong>serveur</strong> : <strong>logique métier</strong>, <strong>base de données</strong> et <strong>traitement des formulaires</strong>.</p>
                    </div>
                </article>

                <article class="main__article card-member card-member--inverted card-member--2">
                    <picture class="card-member__picture">
                        <source srcset="./assets/images/placeholders/clovis.webp" type="image/webp">
                        <img class="card-member__image" src="./assets/images/placeholders/clovis.jpg" alt="Clovis Jouanneau" width="320" height="320" loading="lazy">
                    </picture>
                    <div class="card-member__texts">
                        <span class="card-member__role card-member__role--back">Dév. back-end</span>
                        <h3 class="card-member__name">Clovis Jouanneau</h3>
                        <p class="card-member__description">Membre fondateur de Chat’elier Web, il développe côté <strong>serveur</strong> et garde la main sur <strong>git</strong> : <strong>branches</strong>, <strong>merges</strong> et <strong>historique propre</strong>.</p>
                    </div>
                </article>

                <article class="main__article card-member card-member--3">
                    <picture class="card-member__picture">
                        <source srcset="./assets/images/placeholders/eydan.webp" type="image/webp">
                        <img class="card-member__image" src="./assets/images/placeholders/eydan.jpg" alt="Eydan Gannot" width="320" height="320" loading="lazy">
                    </picture>
                    <div class="card-member__texts">
                        <span class="card-member__role card-member__role--front">Dév. front-end</span>
                        <h3 class="card-member__name">Eydan Gannot</h3>
                        <p class="card-member__description">Membre fondateur de Chat’elier Web, il intègre les <strong>interfaces</strong> et signe l’<strong>identité graphique</strong> de l’agence.</p>
                    </div>
                </article>

                <article class="main__article card-member card-member--inverted card-member--4">
                    <picture class="card-member__picture">
                        <source srcset="./assets/images/placeholders/dorian.webp" type="image/webp">
                        <img class="card-member__image" src="./assets/images/placeholders/dorian.jpg" alt="Dorian Adam" width="320" height="320" loading="lazy">
                    </picture>
                    <div class="card-member__texts">
                        <span class="card-member__role card-member__role--front">Dév. front-end</span>
                        <h3 class="card-member__name">Dorian Adam</h3>
                        <p class="card-member__description">Membre fondateur de Chat’elier Web, il donne vie aux maquettes en <strong>HTML, CSS et JavaScript</strong> : <strong>intégration</strong>, <strong>responsive</strong> et <strong>animations</strong>.</p>
                    </div>
                </article>
            </div>
        </section>



        <section class="main__section main__section--engagements">
            <h2 class="main__subtitle">
                Nos Engagements
            </h2>
            <div class="engagements-grid">
                <article class="engagement-card">

                    <h3>Un atelier, pas une usine :</h3>
                    <p>L'<strong>IA</strong> nous donne un coup de patte, mais ne prend jamais les commandes ! Nous l'utilisons avec discernement, en gardant toujours un <strong>regard humain</strong> sur nos créations et une attention particulière à <strong>vos données</strong>.</p>
                </article>

                <article class="engagement-card">

                    <h3>Une patte Verte:</h3>
                    <p>Parce que chaque clic a son impact, nous privilégions un <strong>web plus sobre</strong>. Des <strong>sites optimisés</strong>, des <strong>hébergements responsables</strong> et moins de superflu : nous faisons attention à la trace que nous laissons.</p>
                </article>

                <article class="engagement-card">

                    <h3>Chat, mais humain avant tout:</h3>
                    <p>Nous croyons qu'un <strong>web plus ouvert</strong> se construit aussi par le partage. Transmettre nos connaissances, accompagner les jeunes talents et faire découvrir les <strong>métiers du numérique</strong> font partie de nos ambitions.</p>
                </article>
            </div>
            <a href="nosEngagements" class="main__button main__button--engagements">Découvrir tous nos engagements</a>
        </section>

        <section class="main__section main__section--project">
            <h2 class="main__subtitle">
                Nos Projets
            </h2>
            <div class="main__cards ">
                <article class="main__article card-project">
                    <picture class="card-project__picture">
                        <source srcset="./assets/images/placeholders/DDTM.webp" type="image/webp">
                        <img class="card-project__image" src="./assets/images/placeholders/DDTM.png" alt="Photo de projet" width="653" height="565" loading="lazy">
                    </picture>
                    <h3 class="card-project__name">Application Web de la Direction Départementale des Territoires et de la Mer de la Rochelle</h3>
                    <p class="card-project__description"><strong>Application de gestion de données</strong> réalisées en <strong>React.js</strong> et en <strong>Symfony</strong></p>
                </article>
                <article class="main__article card-project">
                    <img class="card-project__image" src="./assets/images/placeholders/Logo-lorgnette.svg" alt="Photo de projet" width="400" height="260" loading="lazy">
                    <h3 class="card-project__name">Site vitrine du théâtre de la Lorgnette</h3>
                    <p class="card-project__description">Thème sur mesure <strong>wordpress</strong></p>
                </article>
                <article class="main__article card-project card-project--active">
                    <a href="./ficheRealisationAgence" class="card-project__image-link">
                        <img
                                class="card-project__image"
                                src="./assets/images/svg/logos/noir/Chatelier Logo Seul.svg"
                                alt="Logo Chat'elier Web"
                                loading="lazy"
                                width="400"
                                height="260"
                        >
                    </a>

                    <h3 class="card-project__name">
                        <a href="./ficheRealisationAgence" class="card-project__link">
                            Site vitrine de l'agence Chat'elier Web
                        </a>
                    </h3>

                    <p class="card-project__description">
                        Site réalisé en <strong>PHP natif</strong>,
                        <strong>SCSS</strong>, <strong>HTML5</strong> et
                        <strong>JS</strong>
                    </p>
                </article>
            </div>
            <a href="nosRealisations" class="main__button main__button--engagements">Découvrir toutes nos réalisations</a>
        </section>

        <section class="main__section main__section--services">
            <h2 class="main__subtitle">
                Nos Services
            </h2>
            <div class="main__cards">
                <article class="main__article card-project">
                    <picture class="card-project__picture">
                        <source srcset="./assets/images/placeholders/siteVitrine.webp" type="image/webp">
                        <img class="card-project__image" src="./assets/images/placeholders/siteVitrine.jpg" width="800" height="383" alt="Exemple site Vitrine" loading="lazy">
                    </picture>
                    <h3 class="card-project__name">Site vitrine</h3>
                    <p class="card-project__description">A partir de <strong>900€ HT</strong></p>
                </article>
                <article class="main__article card-project">
                    <picture class="card-project__picture">
                        <source srcset="./assets/images/placeholders/ecommerce.webp" type="image/webp">
                        <img class="card-project__image" src="./assets/images/placeholders/ecommerce.jpg" width="800" height="383" alt="Exemple E-Commerce" loading="lazy">
                    </picture>
                    <h3 class="card-project__name">E-commerce</h3>
                    <p class="card-project__description">A partir <strong>1 600€ HT</strong></p>
                </article>
                <article class="main__article card-project">
                    <picture class="card-project__picture">
                        <source srcset="./assets/images/placeholders/ubereats-web-app.webp" type="image/webp">
                        <img class="card-project__image" src="./assets/images/placeholders/ubereats-web-app.jpg" alt="Exemple WebApp" width="800" height="383" loading="lazy">
                    </picture>
                    <h3 class="card-project__name">Application Web</h3>
                    <p class="card-project__description">A partir de <strong>2 720€ HT</strong></p>
                </article>
            </div>
            <a href="nosServices" class="main__button main__button--projects">Faire un devis</a>
        </section>


    </main>


<?php require __DIR__ . '/../templates/footer.php'; ?>
