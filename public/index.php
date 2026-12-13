<?php

require __DIR__ . '/../config.php';

$pageTitle = "Accueil";

require __DIR__ . '/../templates/header.php';

?>

    <img class="page-background page-background--accueil" src="assets/images/svg/fonds/accueil.svg" alt="">

    <main class="main main--home">
        <header class="main__header">
            <h1 class="main__title">
                Chat'elier <span class="main__title--alt">Web</span>
            </h1>
            <h2 class="main__subtitle">
                Des projets agiles, des résultats au poil
            </h2>
        </header>

        <section class="main__section main__section--identity">
            <h2 class="section__title section__title--underline">
                Qui sommes-nous ?
            </h2>
            <p class="main__paragraph">
                Placeholder Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam
                urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada
                lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent
                per conubia nostra inceptos himenaeos.<br><br>
                Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque
                sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor.
                Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia
                integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per
                conubia nostra inceptos himenaeos.<br><br>
                Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque
                sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor.
                Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia
                integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per
                conubia nostra inceptos himenaeos.
            </p>
        </section>

        <section class="main__section main__section--team">
            <h2 class="section__title section__title--underline">
                Notre Équipe
            </h2>
            <article class="main__article card-member">
                <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Falafel Picard">
                <div class="card-member__texts">
                    <h3 class="card-member__name">Falafel Picard</h3>
                    <p class="card-member__description">Placeholder Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                        pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam
                        urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada
                        lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent
                        per conubia nostra inceptos himenaeos.</p>
                </div>
            </article>

            <article class="main__article card-member card-member--inverted">
                <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Clovis Jouanneau">
                <div class="card-member__texts">
                    <h3 class="card-member__name">Clovis Jouanneau</h3>
                    <p class="card-member__description">Placeholder Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                        pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam
                        urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada
                        lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent
                        per conubia nostra inceptos himenaeos.</p>
                </div>
            </article>

            <article class="main__article card-member">
                <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Eydan Gannot">
                <div class="card-member__texts">
                    <h3 class="card-member__name">Eydan Gannot</h3>
                    <p class="card-member__description">Placeholder Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                        pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam
                        urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada
                        lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent
                        per conubia nostra inceptos himenaeos.</p>
                </div>
            </article>

            <article class="main__article card-member card-member--inverted">
                <img class="card-member__image" src="./assets/images/placeholders/avatar.png" alt="Dorian Adam">
                <div class="card-member__texts">
                    <h3 class="card-member__name">Dorain Adam</h3>
                    <p class="card-member__description">Placeholder Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                        pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam
                        urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada
                        lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent
                        per conubia nostra inceptos himenaeos.</p>
                </div>
            </article>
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
            <a href="nosEngagements.php" class="main__button main__button--engagements">Voir plus</a>
        </section>

        <section class="main__section main__section--projects">
            <h2 class="section__title section__title--underline">
                Nos Projets
            </h2>
            <div class="main__cards">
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
            <a href="nosRealisations.php" class="main__button main__button--projects">Placeholder</a>
        </section>

        <section class="main__section main__section--services">
            <h2 class="section__title section__title--underline">
                Nos Services
            </h2>
            <div class="main__cards">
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
            <a href="nosServices.php" class="main__button main__button--projects">Placeholder</a>
        </section>

    </main>


<?php require __DIR__ . '/../templates/footer.php'; ?>