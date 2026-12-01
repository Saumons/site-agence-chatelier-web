<?php

require __DIR__ . '/../config.php';

$pageTitle = "Accueil";

require __DIR__ . '/../templates/header.php';

?>


<main class="main">
    <section class="main__background">
        <img src="./assets/images/svg/fonds/accueil.svg" alt="">
    </section>
    <section class="main__content">
        <h1 class="main__title">
            Chat'elier Web
        </h1>
        <h2 class="main__subtitle">
            Des projets agiles, des résultats au poil
        </h2>

        <article class="main__article">
            <h2 class="main__subtitle">
                Qui sommes-nous ?
            </h2>
            <p class="main__paragraph">
                
                
                Nous sommes une équipe de 4 talents réunis autour d’une ambition commune : proposer notre expertise pour vos projets.
                <br>
                Portés par l’écologie, la proximité, et l’humain, nous mettons ces exigences à votre service pour coconstruire ensemble des approches sur-mesures pour répondre à vos besoins.
            </p>
        </article>

    </section>
</main>


<?php require __DIR__ . '/../templates/footer.php'; ?>