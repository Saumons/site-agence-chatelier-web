<?php

require __DIR__ . '/../config.php';

$pageTitle = "Nos Realisations";
$metaDescription = "Découvrez les réalisations de Chat'elier Web : base de données pour Eau'Ryzon, thème WordPress sur mesure, site vitrine de l'agence et autres projets.";

require __DIR__ . '/../templates/header.php';

?>

    <!-- background -->
    <img class="page-background page-background--realisations page-background--jour"
         src="./assets/images/svg/fonds/nosRealisations.svg" alt="fond page atelier jour" width="1920" height="965">
    <img class="page-background page-background--realisations page-background--nuit"
         src="./assets/images/svg/fonds/NosRealisations-nuit.svg" alt="fond page atelier nuit" width="1920" height="965" loading="lazy">
    <main class="main  main--clipboard">

        <!-- pince du clipboard (purement décorative) -->
        <div class="clipboard__clip" aria-hidden="true"></div>

        <header class="main__header">
            <h1 class="main__title">
                Nos réalisations
            </h1>
        </header>

        <section class="main__section">
            <div class="main__projet">
                <article class="main__article card-realisation">
                    <picture class="card-realisation__image">
                        <source srcset="./assets/images/placeholders/DDTM.webp" type="image/webp">
                        <img class="card-realisation__image-picture" src="./assets/images/placeholders/DDTM.png" alt="Photo de projet" width="653" height="565">
                    </picture>
                    <div class="card-realisation__texte">
                        <h3 class="card-realisation__name">Projet Eau'Ryzon</h3>
                        <p class="card-realisation__description">
                            Mise en place d'une <strong>base de données</strong> à partir de <strong>tableurs</strong>.
                            <br>
                            Réalisation d'une <strong>application web</strong> avec des fonctionnalités de <strong>consultation</strong> et de <strong>gestion de données</strong>.
                        </p>
                        <!-- <div class="card-realisation__btn">
                            <button class="card-realisation__voir-plus">Voir plus</button>
                        </div> -->
                    </div>
                </article>
            </div>
        </section>

        <section class="main__section">
            <div class="main__projet">
                <article class="main__article card-realisation card-realisation--reverse">
                    <img class="card-realisation__image card-realisation__image--Lorgnette"
                         src="./assets/images/placeholders/Logo-lorgnette.svg" alt="Site vitrine de la lorgnette" loading="lazy">
                    <div class="card-realisation__texte">
                        <h3 class="card-realisation__name">Site vitrine de la lorgnette</h3>
                        <p class="card-realisation__description">
                            Développement d'un <strong>thème wordpress sur mesure</strong>
                        </p>
                        <!-- <div class="card-realisation__btn">
                            <button class="card-realisation__voir-plus">Voir plus</button>
                        </div> -->
                    </div>
                </article>
            </div>
        </section>

        <section class="main__section">
            <div class="main__projet">
                <article class="main__article card-realisation card-realisation">
                    <img class="card-realisation__image card-realisation__image--Agence"
                         src="./assets/images/svg/logos/noir/Logo_Complet.svg"
                         alt="Site vitrine de Chat'elier Web" loading="lazy">
                    <div class="card-realisation__texte">
                        <h3 class="card-realisation__name">Site vitrine de l'agence Chat'elier Web</h3>
                        <p class="card-realisation__description">
                            Développement d'un <strong>site vitrine</strong> afin de présenter l'agence, ses services, ses engagements ainsi
                            que ses réalisations
                        </p>
                        <div class="card-realisation__btn">
                            <a href="ficheRealisationAgence" class="card-realisation__voir-plus">Voir la réalisation : site vitrine Chat'elier Web</a>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </main>


<?php
require __DIR__ . '/../templates/footer.php';
?>
