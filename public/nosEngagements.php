<?php

require __DIR__ . '/../config.php';

$pageTitle = "Nos Engagements";

require __DIR__ . '/../templates/header.php';

?>

    <img class="page-background page-background--engagements page-background--jour"
         src="./assets/images/svg/fonds/nosEngagements.svg" alt="">
    <img class="page-background page-background--engagements page-background--nuit"
         src="./assets/images/svg/fonds/nosEngagementsNuit.svg" alt="" loading="lazy">



    <main class="main main--engagements">
        <header class="main__header">
            <h1 class="main__title">
                Nos Engagements
            </h1>
        </header>

        <section class="main__section">
            <h2 class="main__subtitle">
                Notre progression
            </h2>
            <div class="timeline">

                <div class="timeline__item">
                    <div class="timeline__content">
                        <h3>Pas d'IA en réflexion</h3>
                    </div>
                </div>

                <div class="timeline__item --inverted ">
                    <div class="timeline__content">
                        <h3>Pas d'IA générative d'images/vidéos</h3>
                    </div>
                </div>

                <div class="timeline__item --now">
                    <div class="timeline__content">
                        <h3>IA Locale</h3>
                    </div>
                </div>

                <div class="timeline__item --inverted">
                    <div class="timeline__content">
                        <h3>Hébergement Responsable</h3>
                    </div>
                </div>

                <div class="timeline__item">
                    <div class="timeline__content">
                        <h3>Stagiaires/Apprentis</h3>
                    </div>
                </div>

            </div>
        </section>

            <section class="main__section">
                <h2 class="main__subtitle">
                    Un atelier, pas une usine
                </h2>
                <div class="engagement-box">
                    <p class="main__paragraph">
                        L’intelligence artificielle ouvre de nouvelles possibilités, mais elle soulève aussi des questions éthiques et environnementales. Le chat est curieux, mais il reste vigilant.
                        On utilise l’IA comme un outil au service de nos idées, sans jamais lui confier les commandes. On vérifie ses résultats, on ne partage pas de données client et on reste attentifs aux enjeux liés droits d’auteur.
                        Quand c’est possible, on privilégie aussi des solutions d’IA en local, pour garder la maîtrise de nos données et de notre impact environnemental.
                        Parce que la machine peut nous donner un bon coup de patte, mais c’est toujours à nous de garder le contrôle.
                    </p>
                </div>
            </section>

            <section class="main__section">
                <h2 class="main__subtitle">
                    Une patte verte
                </h2>
                <div class="engagement-box engagement-box--inverted">
                    <p class="main__paragraph">
                        Le numérique moderne consomme de l’énergie, de l’eau et des ressources. À l'image du chat, quand on met notre patte quelque part, on fait attention à l’empreinte qu’on laisse derrière nous.
                        On choisit des solutions d’hébergement responsables, françaises et engagées à réduire leur impact environnemental. Dès la conception, on cherche aussi à faire plus léger : optimiser les images, limiter les fonctionnalités inutiles…
                        Et surtout, on évite la consommation superflue. Générer une image par IA pour des ressources temporaires, c’est mobiliser de l’énergie, de l’eau et des ressources pour quelque chose qui finira à la poubelle.
                        Parce qu’un site léger, bien conçu et correctement hébergé, c’est un site qui consomme moins — et qui ronronne tout aussi bien.
                    </p>
                </div>
            </section>

            <section class="main__section">
                <h2 class="main__subtitle">
                    Chat, mais humain avant tout
                </h2>
                <div class="engagement-box">
                    <p class="main__paragraph">
                        Nous sommes encore une petite agence, mais nous pensons déjà à la suite. Parce qu’une agence, ce n’est pas seulement des projets et des clients : c’est aussi des savoir-faire à transmettre et des opportunités à créer.
                        À mesure que nous grandirons, nous aimerions accueillir des stagiaires et des alternants, leur faire découvrir les métiers du web, leur transmettre notre expérience et contribuer, à notre échelle, à ouvrir des portes dans un marché de l’emploi parfois difficile pour les jeunes profils.
                        Parce qu’aider les nouvelles générations à mettre une patte dans le monde professionnel, c’est aussi notre façon de contribuer à un web plus ouvert.
                    </p>
                </div>
            </section>
    </main>


<?php require __DIR__ . '/../templates/footer.php'; ?>