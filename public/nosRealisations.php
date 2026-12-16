<?php

require __DIR__ . '/../config.php';

$pageTitle = "Nos Realisations";

require __DIR__ . '/../templates/header.php';

?>

    <!-- background -->
    <img class="page-background page-background--realisations page-background--jour"
         src="./assets/images/svg/fonds/nosRealisations.svg" alt="">
    <img class="page-background page-background--realisations page-background--nuit"
         src="./assets/images/svg/fonds/NosRealisations-nuit.svg" alt="" loading="lazy">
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
                    <img class="card-realisation__image card-realisation__image--DDTM" src="./assets/images/placeholders/DDTM.png" alt="Projet de la DDTM">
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
                    <img class="card-realisation__image card-realisation__image--Lorgnette" src="./assets/images/placeholders/Logo-lorgnette.svg" alt="Site vitrine de la lorgnette">
                    <div class="card-realisation__texte">
                        <h3 class="card-realisation__name">Site vitrine de la lorgnette</h3>
                        <p class="card-realisation__description">
                            L'association du <strong>théâtre de la lorgnette</strong> est un organisme basé à <strong>Fontenay-le-Comte</strong>.
                            <br>
                            Elle propose un certain nombre de <strong>prestations</strong> .....
                        </p>
                        <!-- <div class="card-realisation__btn">
                             <button class="card-realisation__voir-plus">Voir plus</button>
                         </div> -->
                    </div>
                </article>
            </div>
        </section>
    </main>


<?php
require __DIR__ . '/../templates/footer.php';
?>