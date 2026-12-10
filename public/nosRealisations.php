<?php

require __DIR__ . '/../config.php';

$pageTitle = "Nos Realisations";

require __DIR__ . '/../templates/header.php';

?>

<!-- background -->
<img class="page-background page-background--accueil" src="assets/images/svg/fonds/accueil.svg" alt="">

<main class="main main--home">
    <header class="main__header">
        <h1 class="main__title">
            Nos réalisation
        </h1>
    </header>

    <section class="main__section">
        <div class="main__cards">
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/landscape.jpg" alt="ddtm">
                <div class="card-project__texte">
                    <h3 class="card-project__name">Projet de la DDTM</h3>
                    <p class="card-project__description">
                        Mise en place d'une base données à partir de tableurs.
                        <br>
                        Réalisation d'une application de web avec des fonctionnalités de consultations et de gestion de données.
                    </p>
                </div>
            </article>
        </div>

    </section>

    <section class="main__section">
        <div class="main__cards">
            <article class="main__article card-project">
                <img class="card-project__image" src="./assets/images/placeholders/landscape.jpg" alt="ddtm">
                <div class="card-project__texte">
                    <h3 class="card-project__name">Site vitrine de la lorgnette</h3>
                    <p class="card-project__description">
                        L'association du théâtre de la lorgnette est un organisme basé à Fontnay-le-compte
                        <br>
                        Elle propose un certain nombre de prestations .....
                    </p>
                </div>
            </article>
        </div>

    </section>
</main>


<?php
require __DIR__ . '/../templates/footer.php';
?>