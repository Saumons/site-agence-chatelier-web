<?php

require __DIR__ . '/../config.php';

/**
 * ==========================================================================
 * Page "Fiche réalisation" — étude de cas détaillée d'un projet.
 * ==========================================================================
 *
 * Données du projet réel "Site vitrine de Chat'elier Web".
 * Pour brancher un autre projet plus tard, il suffit de modifier le tableau
 * $projet (et éventuellement $projetPrecedent / $projetSuivant) sans toucher
 * au HTML qui suit : la structure est volontairement générique et boucle
 * sur les tableaux (technologies, objectifs, galerie, défis...).
 *
 * À terme, ce tableau pourra être remplacé par une requête BDD / un
 * repository (cf. src/BDD) qui retourne exactement cette forme de données.
 */

$projet = [
        'nom'          => "Site vitrine de Chat'elier Web",
        'categorie'    => "Site vitrine — agence web",
        'resume'       => "Chat'elier Web est le site vitrine officiel de notre agence web. Conçu intégralement par l'équipe, il présente nos services, nos engagements, nos réalisations et nos méthodes de travail tout en permettant aux visiteurs de demander facilement un devis adapté à leurs besoins.",
        'image_hero'   => "./assets/images/realisation/siteAgence/accueilDesktopJour.png",
        'url_site'     => "index",

        'technologies' => ["PHP natif", "HTML5", "SCSS", "JavaScript", "MariaDB", "PHPUnit", "Brevo"],

    // Informations clés
        'client'       => "Chat'elier Web",
        'secteur'      => "Agence web / développement web",
        'duree'        => "3 mois de développement répartis sur l'année (environ 45 jours/homme cumulés pour une équipe de 4 développeurs).",
        'annee'        => "2026",
        'prestations'  => [
                "Création de l'identité visuelle",
                "Création du logo",
                "Définition de la palette graphique",
                "Construction du design system",
                "Développement front-end",
                "Développement back-end",
                "Base de données",
                "Formulaire de contact",
                "Formulaire de devis",
                "Référencement naturel (SEO)",
        ],

    // Contexte
    // Champs suffixés "_html" : contenu de confiance (écrit par l'équipe, pas
    // une saisie visiteur) affiché SANS htmlspecialchars() afin de pouvoir
    // mettre en valeur certains mots-clés avec <strong> dans le texte.
        'contexte_client'        => "Chat'elier Web a été créé dans le cadre de projets tutorés universitaires, afin de permettre à une équipe de quatre développeurs de travailler sur de véritables projets clients tout en se dotant d'une structure professionnelle capable de présenter l'activité d'une agence web.",
        'contexte_situation_html' => "L'agence n'existait pas encore : il fallait construire à la fois son identité, sa présence en ligne et son principal support de communication, un véritable <strong>site vitrine</strong> pensé comme une agence web à part entière.",
        'contexte_besoin_html'    => "Créer un site vitrine capable de présenter l'agence, ses valeurs, son équipe, ses spécialités, ses engagements et ses réalisations, tout en facilitant les demandes de contact et de <strong>devis en ligne</strong> pour des prestations de <strong>développement web sur mesure</strong>.",

    // Objectifs
        'objectifs' => [
                "Présenter l'agence",
                "Mettre en avant les réalisations",
                "Générer des demandes de devis",
                "Montrer les valeurs de l'agence",
                "Présenter l'équipe et les spécialités de chacun",
                "Permettre une prise de contact rapide",
                "Présenter les différents services proposés",
                "Afficher des tarifs compréhensibles",
                "Construire une identité visuelle forte",
                "Valoriser le savoir-faire technique de l'équipe",
                "Développer la visibilité de l'agence",
                "Servir de support commercial auprès de futurs clients",
        ],

    // Notre réponse
        'reponse_ux_html'  => "L'identité visuelle du site a été construite autour des valeurs de l'agence. Chaque fond d'écran représente une valeur forte de Chat'elier Web : <strong>La Rochelle</strong> pour l'ancrage local, le café pour la proximité avec les clients, l'atelier pour le travail artisanal et l'utilisation responsable de l'IA, et le parc pour l'engagement environnemental et l'hébergement responsable. L'objectif était de faire comprendre les valeurs de l'agence par l'expérience utilisateur elle-même, et pas uniquement par du texte.",
        'reponse_tech_html' => "Le projet devait rester cohérent avec le périmètre d'un petit site vitrine tout en conservant suffisamment de flexibilité pour évoluer. Le choix du <strong>PHP natif</strong> a permis un <strong>développement web</strong> rapide, une architecture simple, une maintenance facilitée, l'intégration d'une base de données ainsi que la gestion des formulaires de contact et de devis — une approche de <strong>développement full-stack</strong> cohérente avec le savoir-faire de l'équipe.",
        'fonctionnalites' => [
                "Présentation de l'agence",
                "Présentation de l'équipe",
                "Présentation des réalisations",
                "Présentation des services",
                "Présentation des engagements",
                "Formulaire de contact",
                "Formulaire de devis avec estimation en jours/homme et budget",
                "Gestion du thème clair / sombre",
                "Navigation responsive",
                "Optimisation SEO",
                "Responsive mobile et desktop",
        ],

    // Galerie (structure extensible : ajouter un élément = une entrée dans ce tableau)
    // ⚠️ Visuels temporaires : les captures d'écran réelles du site n'ont pas
    // encore été fournies. Les chemins ci-dessous réutilisent des images déjà
    // présentes dans le projet, à remplacer dès que les vraies captures
    // (desktop, mobile, thème sombre, devis, engagements, services) seront prêtes.
        'galerie' => [
                [
                        'type'    => 'Vue desktop',
                        'src'     => './assets/images/realisation/siteAgence/accueilDesktopJour.png',
                        'alt'     => "Page d'accueil du site vitrine de Chat'elier Web sur un écran d'ordinateur",
                        'legende' => "Page d'accueil du site sur ordinateur présentant l'identité visuelle et les informations essentielles de l'agence.",
                ],
                [
                        'type'    => 'Vue mobile',
                        'src'     => './assets/images/realisation/siteAgence/accueilMobileJour.png',
                        'alt'     => "Page d'accueil du site vitrine de Chat'elier Web sur un smartphone",
                        'legende' => "Version mobile de la page d'accueil adaptée aux usages smartphone.",
                ],
                [
                        'type'    => 'Thème sombre',
                        'src'     => './assets/images/realisation/siteAgence/accueilDesktopNuit.png',
                        'alt'     => "Site vitrine de Chat'elier Web affiché en thème sombre",
                        'legende' => "Version sombre du site permettant une consultation plus confortable dans les environnements faiblement éclairés.",
                ],
                [
                        'type'    => 'Formulaire de devis',
                        'src'     => './assets/images/realisation/siteAgence/DevisDesktopJour.png',
                        'alt'     => "Formulaire de devis interactif du site Chat'elier Web",
                        'legende' => "Formulaire de devis interactif permettant d'obtenir une estimation en jours/homme et en budget.",
                ],
                [
                        'type'    => 'Nos engagements',
                        'src'     => './assets/images/realisation/siteAgence/NosEngagementsDesktopJour.png',
                        'alt'     => "Page \"Nos engagements\" du site Chat'elier Web",
                        'legende' => "Présentation des engagements actuels et futurs de l'agence.",
                ],
                [
                        'type'    => 'Nos services',
                        'src'     => './assets/images/realisation/siteAgence/NosServicesDesktopJour.png',
                        'alt'     => "Page \"Nos services\" du site Chat'elier Web",
                        'legende' => "Présentation des services proposés et de leur positionnement tarifaire.",
                ],
        ],

    // Défis rencontrés
        'defis' => [
                [
                        'titre'    => "Concevoir une identité visuelle cohérente malgré un faible bagage en design",
                        'probleme' => "L'équipe possédait une solide expérience en développement web mais peu d'expérience en conception graphique. Il fallait créer une identité visuelle capable de représenter l'agence de manière professionnelle.",
                        'solution' => "Phase importante de veille, benchmark concurrentiel, moodboards, recherche typographique et itérations successives avant validation de l'identité finale.",
                ],
                [
                        'titre'    => "Construire la visibilité d'une agence qui n'existait pas encore",
                        'probleme' => "L'agence partait de zéro sans présence en ligne ni notoriété.",
                        'solution' => "Travail SEO réalisé dès la conception du site : structure des contenus, hiérarchie des titres, maillage interne, métadonnées et optimisation des performances.",
                ],
                [
                        'titre'    => "Faire passer les valeurs de l'agence autrement que par du texte",
                        'probleme' => "Présenter les engagements de Chat'elier Web sans créer de longues pages descriptives.",
                        'solution' => "Utiliser les univers visuels, les décors et les illustrations comme support de communication des valeurs.",
                ],
                [
                        'titre'    => "Créer un formulaire de devis compréhensible pour des clients non techniques",
                        'probleme' => "Les futurs clients ne maîtrisent pas toujours les notions de charge de travail ou d'estimation de projet.",
                        'solution' => "Conception d'un système de devis guidé permettant d'obtenir une estimation claire en jours/homme et en budget indicatif.",
                ],
        ],
];

/**
 * Projets voisins pour la navigation précédent / suivant.
 * Pas encore de projet réel à afficher ici : on laisse à null plutôt que
 * d'inventer un faux projet. La section de navigation gère elle-même
 * l'état "indisponible" (voir plus bas), et il suffira de renseigner ces
 * deux tableaux (mêmes clés : nom / url / image) dès qu'un projet précédent
 * et/ou suivant existera dans "Nos réalisations".
 */
$projetPrecedent = null;
$projetSuivant    = null;

$pageTitle       = "Réalisation : " . $projet['nom'];
$metaDescription = $projet['resume'];

require __DIR__ . '/../templates/header.php';
?>

    <!-- background : même visuel que la page "Nos réalisations" -->
<!-- background -->
<img class="page-background page-background--realisations page-background--jour"
     src="./assets/images/svg/fonds/nosRealisations.svg" alt="">
<img class="page-background page-background--realisations page-background--nuit"
     src="./assets/images/svg/fonds/NosRealisations-nuit.svg" alt="" loading="lazy">


    <main class="main main--clipboard main--clipboard-fiche">

        <!-- pince du clipboard (purement décorative) -->
        <div class="clipboard__clip" aria-hidden="true"></div>

        <!-- ============================================================
             1. HERO DU PROJET
        ============================================================= -->
        <section class="hero-projet">
            <img
                    class="hero-projet__image"
                    src="<?= htmlspecialchars($projet['image_hero']) ?>"
                    alt="Capture d'écran représentative du projet <?= htmlspecialchars($projet['nom']) ?>"
            >

            <div class="hero-projet__contenu">
                <p class="hero-projet__categorie"><?= htmlspecialchars($projet['categorie']) ?></p>

                <h1 class="hero-projet__titre"><?= htmlspecialchars($projet['nom']) ?></h1>

                <p class="hero-projet__resume"><?= htmlspecialchars($projet['resume']) ?></p>

                <ul class="hero-projet__badges" aria-label="Technologies utilisées sur ce projet">
                    <?php foreach ($projet['technologies'] as $tech): ?>
                        <li class="badge-tech"><?= htmlspecialchars($tech) ?></li>
                    <?php endforeach; ?>
                </ul>

                <?php $urlSiteExterne = str_starts_with($projet['url_site'], 'http'); ?>
                <a
                        class="hero-projet__cta main__button"
                        href="<?= htmlspecialchars($projet['url_site']) ?>"
                        <?php if ($urlSiteExterne): ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
                >
                    Visiter le site &rarr;
                </a>
            </div>
        </section>

        <!-- ============================================================
             2. GALERIE DU PROJET
             Structure extensible : chaque entrée du tableau $projet['galerie']
             devient une <figure>. Ajouter une capture = ajouter une entrée.
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--galerie-projet">
            <h2 class="main__subtitle">Galerie du projet</h2>

            <div class="projet-galerie">
                <?php foreach ($projet['galerie'] as $visuel): ?>
                    <figure class="projet-galerie__item">
                        <img
                                class="projet-galerie__image"
                                src="<?= htmlspecialchars($visuel['src']) ?>"
                                alt="<?= htmlspecialchars($visuel['alt']) ?>"
                                loading="lazy"
                        >
                        <figcaption class="projet-galerie__legende">
                            <span class="projet-galerie__type"><?= htmlspecialchars($visuel['type']) ?></span>
                            <?= htmlspecialchars($visuel['legende']) ?>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ============================================================
             3. INFORMATIONS CLÉS
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--infos-projet">
            <h2 class="main__subtitle">Informations clés</h2>

            <dl class="projet-infos">
                <div class="projet-infos__item">
                    <dt>Client</dt>
                    <dd><?= htmlspecialchars($projet['client']) ?></dd>
                </div>
                <div class="projet-infos__item">
                    <dt>Secteur</dt>
                    <dd><?= htmlspecialchars($projet['secteur']) ?></dd>
                </div>
                <div class="projet-infos__item">
                    <dt>Année</dt>
                    <dd><?= htmlspecialchars($projet['annee']) ?></dd>
                </div>
                <div class="projet-infos__item">
                    <dt>Durée</dt>
                    <dd><?= htmlspecialchars($projet['duree']) ?></dd>
                </div>
                <div class="projet-infos__item">
                    <dt>Technologies</dt>
                    <dd>
                        <ul class="projet-infos__liste">
                            <?php foreach ($projet['technologies'] as $tech): ?>
                                <li><?= htmlspecialchars($tech) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </dd>
                </div>
                <div class="projet-infos__item">
                    <dt>Prestations réalisées</dt>
                    <dd>
                        <ul class="projet-infos__liste">
                            <?php foreach ($projet['prestations'] as $prestation): ?>
                                <li><?= htmlspecialchars($prestation) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </dd>
                </div>
            </dl>
        </section>

        <!-- ============================================================
             4. CONTEXTE DU PROJET
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--contexte-projet">
            <h2 class="main__subtitle">Contexte du projet</h2>

            <p class="main__paragraph">
                <strong>Le client : </strong><?= htmlspecialchars($projet['contexte_client']) ?>
            </p>
            <p class="main__paragraph">
                <strong>La situation initiale : </strong><?= $projet['contexte_situation_html'] ?>
            </p>
            <p class="main__paragraph">
                <strong>Le besoin exprimé : </strong><?= $projet['contexte_besoin_html'] ?>
            </p>
        </section>

        <!-- ============================================================
             5. OBJECTIFS DU PROJET
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--objectifs-projet">
            <h2 class="main__subtitle">Objectifs du projet</h2>

            <ul class="projet-objectifs">
                <?php foreach ($projet['objectifs'] as $objectif): ?>
                    <li class="projet-objectifs__item">
                        <svg class="projet-objectifs__icone" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z" fill="currentColor"/>
                        </svg>
                        <span><?= htmlspecialchars($objectif) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- ============================================================
             6. NOTRE RÉPONSE
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--reponse-projet">
            <h2 class="main__subtitle">Notre réponse</h2>

            <div class="projet-reponse">
                <article class="projet-reponse__bloc">
                    <h3 class="projet-reponse__titre">Nos choix UX</h3>
                    <p class="main__paragraph"><?= $projet['reponse_ux_html'] ?></p>
                </article>

                <article class="projet-reponse__bloc">
                    <h3 class="projet-reponse__titre">Nos choix techniques</h3>
                    <p class="main__paragraph"><?= $projet['reponse_tech_html'] ?></p>
                </article>
            </div>

            <h3 class="projet-reponse__titre projet-reponse__titre--fonctionnalites">Fonctionnalités principales</h3>
            <ul class="projet-fonctionnalites">
                <?php foreach ($projet['fonctionnalites'] as $fonctionnalite): ?>
                    <li class="projet-fonctionnalites__item"><?= htmlspecialchars($fonctionnalite) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- ============================================================
             7. DÉFIS RENCONTRÉS
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--defis-projet">
            <h2 class="main__subtitle">Défis rencontrés</h2>

            <div class="projet-defis">
                <?php foreach ($projet['defis'] as $i => $defi): ?>
                    <article class="defi-card">
                        <h3 class="defi-card__titre">
                            <span class="defi-card__numero">Défi <?= $i + 1 ?></span>
                            <?= htmlspecialchars($defi['titre']) ?>
                        </h3>
                        <div class="defi-card__contenu">
                            <div class="defi-card__bloc defi-card__bloc--probleme">
                                <h4>Le problème</h4>
                                <p><?= htmlspecialchars($defi['probleme']) ?></p>
                            </div>
                            <div class="defi-card__bloc defi-card__bloc--solution">
                                <h4>Notre solution</h4>
                                <p><?= htmlspecialchars($defi['solution']) ?></p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ============================================================
             8. NAVIGATION ENTRE RÉALISATIONS
             Pas de projet précédent/suivant réel pour le moment : la nav
             reste dans le DOM (composant conservé) mais s'affiche à l'état
             inactif, sans lien ni nom de projet inventé. Dès que
             $projetPrecedent / $projetSuivant seront renseignés plus haut
             (mêmes clés : nom / url / image), les vrais liens reprendront
             automatiquement le dessus.
        ============================================================= -->
        <nav class="projet-nav-realisations" aria-label="Navigation entre réalisations">
            <?php if ($projetPrecedent): ?>
                <a class="projet-nav-realisations__lien projet-nav-realisations__lien--precedent" href="<?= htmlspecialchars($projetPrecedent['url']) ?>">
                    <img class="projet-nav-realisations__image" src="<?= htmlspecialchars($projetPrecedent['image']) ?>" alt="">
                    <span class="projet-nav-realisations__texte">
                        <span class="projet-nav-realisations__label">&larr; Projet précédent</span>
                        <span class="projet-nav-realisations__nom"><?= htmlspecialchars($projetPrecedent['nom']) ?></span>
                    </span>
                </a>
            <?php else: ?>
                <span class="projet-nav-realisations__lien projet-nav-realisations__lien--precedent projet-nav-realisations__lien--inactif" aria-disabled="true">
                    <span class="projet-nav-realisations__texte">
                        <span class="projet-nav-realisations__label">&larr; Projet précédent</span>
                        <span class="projet-nav-realisations__nom">Bientôt disponible</span>
                    </span>
                </span>
            <?php endif; ?>

            <?php if ($projetSuivant): ?>
                <a class="projet-nav-realisations__lien projet-nav-realisations__lien--suivant" href="<?= htmlspecialchars($projetSuivant['url']) ?>">
                    <span class="projet-nav-realisations__texte">
                        <span class="projet-nav-realisations__label">Projet suivant &rarr;</span>
                        <span class="projet-nav-realisations__nom"><?= htmlspecialchars($projetSuivant['nom']) ?></span>
                    </span>
                    <img class="projet-nav-realisations__image" src="<?= htmlspecialchars($projetSuivant['image']) ?>" alt="">
                </a>
            <?php else: ?>
                <span class="projet-nav-realisations__lien projet-nav-realisations__lien--suivant projet-nav-realisations__lien--inactif" aria-disabled="true">
                    <span class="projet-nav-realisations__texte">
                        <span class="projet-nav-realisations__label">Projet suivant &rarr;</span>
                        <span class="projet-nav-realisations__nom">Bientôt disponible</span>
                    </span>
                </span>
            <?php endif; ?>
        </nav>

        <!-- ============================================================
             9. CALL TO ACTION FINAL
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--cta-final">
            <div class="cta-final">
                <h2 class="main__subtitle">Un projet similaire en tête ?</h2>
                <p class="main__paragraph">
                    Parlons-en autour d'un café (virtuel ou non) : nous serons ravis d'échanger sur vos besoins et de voir comment nous pouvons vous accompagner.
                </p>
                <div class="cta-final__actions">
                    <a class="main__button cta-final__btn" href="contact">Contacter l'équipe</a>
                    <a class="main__button cta-final__btn cta-final__btn--devis" href="devis">Demander un devis</a>
                </div>
            </div>
        </section>

    </main>

<?php
require __DIR__ . '/../templates/footer.php';
?>

