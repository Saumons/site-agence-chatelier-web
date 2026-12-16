<?php

require __DIR__ . '/../config.php';

/**
 * ==========================================================================
 * Page "Fiche réalisation" — étude de cas détaillée d'un projet.
 * ==========================================================================
 *
 * CONTENU DE DÉMONSTRATION : toutes les données ci-dessous sont fictives.
 * Pour brancher un vrai projet plus tard, il suffit de modifier le tableau
 * $projet (et éventuellement $projetPrecedent / $projetSuivant) sans toucher
 * au HTML qui suit : la structure est volontairement générique et boucle
 * sur les tableaux (technologies, objectifs, galerie, défis, métriques...).
 *
 * À terme, ce tableau pourra être remplacé par une requête BDD / un
 * repository (cf. src/BDD) qui retourne exactement cette forme de données.
 */

$projet = [
    'nom'          => "Atelier du Bois Vernis",
    'categorie'    => "Site vitrine & prise de rendez-vous",
    'resume'       => "Un site vitrine chaleureux pour une menuiserie d'art, pensé pour transformer les visiteurs en demandes de devis.",
    'image_hero'   => "./assets/images/placeholders/siteVitrine.jpg",
    'url_site'     => "https://www.exemple-atelier-bois-vernis.fr",

    'technologies' => ["PHP natif", "SCSS", "JavaScript", "MySQL"],

    // Informations clés
    'client'       => "Atelier du Bois Vernis",
    'secteur'      => "Artisanat d'art — menuiserie sur mesure",
    'duree'        => "6 semaines",
    'annee'        => "2025",
    'prestations'  => [
        "Direction artistique",
        "Développement front-end",
        "Développement back-end",
        "Formulaire de prise de contact",
        "Référencement naturel (SEO)",
    ],

    // Contexte
    'contexte_client'   => "L'Atelier du Bois Vernis est une menuiserie artisanale fondée il y a quinze ans, spécialisée dans le mobilier sur mesure et la restauration de meubles anciens. L'équipe, composée de trois artisans, travaille principalement sur recommandation.",
    'contexte_situation' => "Le bouche-à-oreille ne suffisait plus à remplir le carnet de commandes toute l'année, et l'atelier ne disposait d'aucune présence en ligne : ni site, ni réseau social actif.",
    'contexte_besoin'    => "Un site simple à mettre à jour par l'équipe elle-même, qui mette en valeur le savoir-faire par l'image, et qui facilite la prise de contact pour obtenir un devis sans décrocher le téléphone.",

    // Objectifs
    'objectifs' => [
        "Donner une vitrine professionnelle et chaleureuse à l'atelier",
        "Mettre en avant les réalisations par la photographie",
        "Simplifier la prise de contact pour les demandes de devis",
        "Garantir une bonne lisibilité sur mobile, support principal des visiteurs",
        "Poser des bases SEO solides pour être visible localement",
    ],

    // Notre réponse
    'reponse_ux'  => "Nous avons choisi une mise en page sobre, centrée sur de grandes photographies des réalisations, avec une palette de couleurs chaudes proche du bois. La navigation a été réduite à l'essentiel pour ne jamais perdre le visiteur, et le bouton de contact reste visible à chaque étape du parcours.",
    'reponse_tech' => "Le site repose sur une architecture PHP natif légère, sans framework, pour rester simple à maintenir par une petite équipe. Les formulaires sont validés côté serveur et déclenchent un envoi d'e-mail automatique, sans dépendance à un service tiers.",
    'fonctionnalites' => [
        "Galerie de réalisations filtrable par type de mobilier",
        "Formulaire de demande de devis avec pièces jointes",
        "Prise de rendez-vous en atelier par créneau",
        "Page \"Avis clients\" alimentée manuellement par l'équipe",
    ],

    // Galerie (structure extensible : ajouter un élément = une entrée dans ce tableau)
    'galerie' => [
        [
            'type'    => 'Vue desktop',
            'src'     => './assets/images/placeholders/siteVitrine.jpg',
            'alt'     => "Page d'accueil du site de l'Atelier du Bois Vernis sur un écran d'ordinateur",
            'legende' => "Page d'accueil, version ordinateur",
        ],
        [
            'type'    => 'Vue mobile',
            'src'     => './assets/images/placeholders/ubereats-web-app.jpg',
            'alt'     => "Page d'accueil du site de l'Atelier du Bois Vernis sur un smartphone",
            'legende' => "Page d'accueil, version mobile",
        ],
        [
            'type'    => 'Interface interne',
            'src'     => './assets/images/placeholders/ecommerce.jpg',
            'alt'     => "Interface d'administration permettant de gérer la galerie de réalisations",
            'legende' => "Espace d'administration des réalisations",
        ],
    ],

    // Défis rencontrés
    'defis' => [
        [
            'titre'    => "Des photos de qualité très inégale",
            'probleme' => "Les clichés fournis par l'atelier provenaient de téléphones différents, avec des cadrages et des luminosités très hétérogènes.",
            'solution' => "Mise en place d'un gabarit de retouche (recadrage, export, poids) et d'une courte formation de l'équipe à la prise de vue avec leur matériel existant.",
        ],
        [
            'titre'    => "Autonomie de mise à jour limitée",
            'probleme' => "L'équipe ne souhaitait pas dépendre de nous pour ajouter une nouvelle réalisation à la galerie.",
            'solution' => "Développement d'une interface d'administration minimaliste permettant d'ajouter une photo, un titre et une description en moins de deux minutes.",
        ],
        [
            'titre'    => "Peu de visibilité locale",
            'probleme' => "Le site, même en ligne, restait invisible sur les recherches \"menuisier\" dans la région.",
            'solution' => "Structuration SEO on-page (balises de titres, maillage interne, fiche d'établissement) et temps de chargement optimisé pour la performance.",
        ],
    ],

    // Résultats obtenus
    'metriques' => [
        ['valeur' => "+65%", 'label' => "de demandes de devis en 3 mois"],
        ['valeur' => "1.2s", 'label' => "temps de chargement moyen mobile"],
        ['valeur' => "Top 3", 'label' => "sur les recherches locales ciblées"],
        ['valeur' => "98/100", 'label' => "score d'accessibilité mesuré"],
    ],
    'benefices' => [
        "Un planning de l'atelier rempli deux mois à l'avance",
        "Une image de marque plus professionnelle auprès des particuliers",
        "Une équipe autonome pour publier ses nouvelles réalisations",
    ],
    'ameliorations' => [
        "Temps de réponse aux demandes divisé par deux grâce au formulaire structuré",
        "Taux de rebond mobile en nette baisse après la refonte des parcours",
        "Meilleure répartition des demandes entre les trois artisans",
    ],

    // Témoignage client
    'temoignage' => [
        'citation' => "Chat'elier Web a compris notre métier avant même de penser design. Le site nous ressemble, et surtout, il travaille pour nous : les demandes de devis arrivent toutes seules.",
        'nom'      => "Camille Vasseur",
        'fonction' => "Gérante, Atelier du Bois Vernis",
        'avatar'   => "./assets/images/placeholders/avatar.png",
    ],
];

/**
 * Projets voisins pour la navigation précédent / suivant.
 * En production, ces données viendraient du même repository que $projet
 * (projet précédent / suivant dans la liste "Nos réalisations").
 */
$projetPrecedent = [
    'nom'   => "Site vitrine de la lorgnette",
    'url'   => "nosRealisations",
    'image' => "./assets/images/placeholders/Logo-lorgnette.svg",
];
$projetSuivant = [
    'nom'   => "Projet de la DDTM",
    'url'   => "nosRealisations",
    'image' => "./assets/images/placeholders/DDTM.png",
];

$pageTitle       = "Réalisation : " . $projet['nom'];
$metaDescription = $projet['resume'];

require __DIR__ . '/../templates/header.php';
?>

    <!-- background : même visuel que la page "Nos réalisations" -->
    <img class="page-background page-background--accueil" src="assets/images/svg/fonds/nosRealisations.svg" alt="">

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

                <a
                    class="hero-projet__cta main__button"
                    href="<?= htmlspecialchars($projet['url_site']) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Visiter le site &rarr;
                </a>
            </div>
        </section>

        <!-- ============================================================
             2. INFORMATIONS CLÉS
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
                    <dt>Durée</dt>
                    <dd><?= htmlspecialchars($projet['duree']) ?></dd>
                </div>
                <div class="projet-infos__item">
                    <dt>Année</dt>
                    <dd><?= htmlspecialchars($projet['annee']) ?></dd>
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
             3. CONTEXTE DU PROJET
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--contexte-projet">
            <h2 class="main__subtitle">Contexte du projet</h2>

            <p class="main__paragraph">
                <strong>Le client : </strong><?= htmlspecialchars($projet['contexte_client']) ?>
            </p>
            <p class="main__paragraph">
                <strong>La situation initiale : </strong><?= htmlspecialchars($projet['contexte_situation']) ?>
            </p>
            <p class="main__paragraph">
                <strong>Le besoin exprimé : </strong><?= htmlspecialchars($projet['contexte_besoin']) ?>
            </p>
        </section>

        <!-- ============================================================
             4. OBJECTIFS DU PROJET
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
             5. NOTRE RÉPONSE
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--reponse-projet">
            <h2 class="main__subtitle">Notre réponse</h2>

            <div class="projet-reponse">
                <article class="projet-reponse__bloc">
                    <h3 class="projet-reponse__titre">Nos choix UX</h3>
                    <p class="main__paragraph"><?= htmlspecialchars($projet['reponse_ux']) ?></p>
                </article>

                <article class="projet-reponse__bloc">
                    <h3 class="projet-reponse__titre">Nos choix techniques</h3>
                    <p class="main__paragraph"><?= htmlspecialchars($projet['reponse_tech']) ?></p>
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
             6. GALERIE DU PROJET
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
             8. RÉSULTATS OBTENUS
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--resultats-projet">
            <h2 class="main__subtitle">Résultats obtenus</h2>

            <div class="projet-metriques">
                <?php foreach ($projet['metriques'] as $metrique): ?>
                    <div class="metrique-card">
                        <p class="metrique-card__valeur"><?= htmlspecialchars($metrique['valeur']) ?></p>
                        <p class="metrique-card__label"><?= htmlspecialchars($metrique['label']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="projet-resultats-qualitatifs">
                <div class="projet-resultats-qualitatifs__bloc">
                    <h3>Bénéfices pour le client</h3>
                    <ul>
                        <?php foreach ($projet['benefices'] as $benefice): ?>
                            <li><?= htmlspecialchars($benefice) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="projet-resultats-qualitatifs__bloc">
                    <h3>Améliorations mesurées</h3>
                    <ul>
                        <?php foreach ($projet['ameliorations'] as $amelioration): ?>
                            <li><?= htmlspecialchars($amelioration) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <p class="projet-resultats__note">
                Données fictives à titre de démonstration.
            </p>
        </section>

        <!-- ============================================================
             9. TÉMOIGNAGE CLIENT
        ============================================================= -->
        <section class="main__section main__section--fiche-projet main__section--temoignage-projet">
            <h2 class="main__subtitle">Témoignage client</h2>

            <figure class="temoignage">
                <blockquote class="temoignage__citation">
                    <p>&laquo;&nbsp;<?= htmlspecialchars($projet['temoignage']['citation']) ?>&nbsp;&raquo;</p>
                </blockquote>
                <figcaption class="temoignage__auteur">
                    <img
                        class="temoignage__avatar"
                        src="<?= htmlspecialchars($projet['temoignage']['avatar']) ?>"
                        alt=""
                        aria-hidden="true"
                    >
                    <span>
                        <span class="temoignage__nom"><?= htmlspecialchars($projet['temoignage']['nom']) ?></span>
                        <span class="temoignage__fonction"><?= htmlspecialchars($projet['temoignage']['fonction']) ?></span>
                    </span>
                </figcaption>
            </figure>
        </section>

        <!-- ============================================================
             11. NAVIGATION ENTRE RÉALISATIONS
        ============================================================= -->
        <nav class="projet-nav-realisations" aria-label="Navigation entre réalisations">
            <a class="projet-nav-realisations__lien projet-nav-realisations__lien--precedent" href="<?= htmlspecialchars($projetPrecedent['url']) ?>">
                <img class="projet-nav-realisations__image" src="<?= htmlspecialchars($projetPrecedent['image']) ?>" alt="">
                <span class="projet-nav-realisations__texte">
                    <span class="projet-nav-realisations__label">&larr; Projet précédent</span>
                    <span class="projet-nav-realisations__nom"><?= htmlspecialchars($projetPrecedent['nom']) ?></span>
                </span>
            </a>

            <a class="projet-nav-realisations__lien projet-nav-realisations__lien--suivant" href="<?= htmlspecialchars($projetSuivant['url']) ?>">
                <span class="projet-nav-realisations__texte">
                    <span class="projet-nav-realisations__label">Projet suivant &rarr;</span>
                    <span class="projet-nav-realisations__nom"><?= htmlspecialchars($projetSuivant['nom']) ?></span>
                </span>
                <img class="projet-nav-realisations__image" src="<?= htmlspecialchars($projetSuivant['image']) ?>" alt="">
            </a>
        </nav>

        <!-- ============================================================
             12. CALL TO ACTION FINAL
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