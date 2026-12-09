<?php
// require et paramétrages
use App\BDD\exception\DatabaseReadException;
use App\Bootstrap\DevisServices;
use App\DTO\OptionDTO;
use App\DTO\ProjetTypeDTO;

require_once __DIR__ . '/../config.php';

// Nécessaire pour lire $_SESSION['devis_error'] laissé par
// traitementDevis.php en cas d'erreur de validation. Garde-fou si
// une session est déjà démarrée ailleurs (ex. dans config.php).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Formulaire de devis";
require_once __DIR__ . '/../templates/header.php';

$jsonFlags = JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

/*
|--------------------------------------------------------------------------
| Types de projet — Presentation Layer -> Business Layer
|--------------------------------------------------------------------------
|
| ProjetTypeManager (Business) interroge DbManager (Data Access), qui
| lit la table `type_projet` — seule source de vérité pour les types
| de projet proposés ('vitrine', 'commerce', 'webApp'). Contrairement
| aux options, un échec ici EST fatal pour la page : sans type de
| projet, aucun onglet ni panneau ne peut être rendu (ni côté PHP, ni
| côté JS).
*/
$projetTypeEntities = [];
$fatalError = false;

try {
    $services = DevisServices::boot();

    $projetTypeEntities = $services->projetTypeManager->findAll();

    if (empty($projetTypeEntities)) {
        throw new DatabaseReadException('Aucun type de projet en base.');
    }
} catch (\Throwable $e) {
    // Catch volontairement large : toute erreur (connexion, lecture,
    // catalogue vide, ou bug imprévu) doit dégrader la page plutôt que
    // de provoquer une erreur fatale visible par le public.
    error_log('[devis.php] Impossible de charger les types de projet : ' . $e->getMessage());
    $fatalError = true;
}

// Clés alignées avec devis.js et _devis.scss (BEM: quote__tab--<type>).
// getCode() renvoie un DevisFormTypeEnum depuis TypeProjetEntity : ->value
// pour obtenir la chaîne ('vitrine'|'commerce'|'webApp') utilisée partout
// ailleurs dans cette page (array_combine, in_array, id HTML...).
$projetTypes = array_map(static fn ($type) => $type->getCode()->value, $projetTypeEntities);

$projetLabels = array_combine(
        $projetTypes,
        array_map(static fn ($type) => $type->getLibelle(), $projetTypeEntities)
);

$activeType = isset($_GET['tab']) && in_array($_GET['tab'], $projetTypes, true)
        ? $_GET['tab']
        : ($projetTypes[0] ?? 'vitrine');

$projetTypesJson = $fatalError
        ? '[]'
        : json_encode(
                array_map(
                        static fn ($type) => ProjetTypeDTO::fromEntity($type),
                        $projetTypeEntities
                ),
                $jsonFlags
        );

/*
|--------------------------------------------------------------------------
| Catalogue d'options — Presentation Layer -> Business Layer
|--------------------------------------------------------------------------
|
| Pas d'API : OptionManager (Business) interroge DbManager (Data Access)
| directement depuis cette page (Presentation). Le résultat est
| sérialisé en JSON et injecté dans le HTML ; devis.js le lit depuis
| le DOM au chargement, sans round-trip réseau.
|
| Un échec ici ne doit jamais faire planter la page publique : on
| dégrade proprement avec un catalogue vide + un message d'avertissement
| plutôt qu'une erreur fatale (contrairement aux types de projet).
*/
$optionsJson = '[]';
$optionsLoadFailed = false;

if (!$fatalError) {
    try {
        $optionsJson = json_encode(
                array_map(
                        static fn ($option) => OptionDTO::fromEntity($option),
                        $services->optionManager->findAll()
                ),
                $jsonFlags
        );
    } catch (\Throwable $e) {
        error_log('[devis.php] Impossible de charger le catalogue d\'options : ' . $e->getMessage());
        $optionsLoadFailed = true;
    }
}
?>
<img class="page-background page-background--devis" src="./assets/images/svg/fonds/nosServices.svg" alt="">

<main class="main">
    <header class="main__header">
        <h1 class="main__title">Demande de devis</h1>
        <p class="main__intro">
            Décrivez votre projet en quelques clics&nbsp;: choisissez le type de site, cochez les options qui vous
            intéressent, et obtenez immédiatement une première estimation de sa complexité. Notre équipe affine
            ensuite ce chiffrage et revient vers vous sous 72h ouvrées.
        </p>
    </header>

    <section class="main__section">

        <?php if ($fatalError) : ?>
            <p class="quote__error">
                Le formulaire de devis est momentanément indisponible. Merci de réessayer plus tard, ou de nous
                contacter directement.
            </p>
        <?php else : ?>

            <?php if (!empty($_SESSION['devis_error'])) : ?>
                <p class="quote__error">
                    <?php
                    echo htmlspecialchars($_SESSION['devis_error']);
                    unset($_SESSION['devis_error']);
                    ?>
                </p>
            <?php endif; ?>

            <?php if ($optionsLoadFailed) : ?>
                <p class="quote__error">
                    Le catalogue d'options n'a pas pu être chargé. Vous pouvez tout de même décrire votre besoin dans
                    le champ « Informations complémentaires » ci-dessous ; notre équipe complétera le chiffrage.
                </p>
            <?php endif; ?>

            <form class="quote" id="quote-form" action="traitementDevis.php" method="post" novalidate>
                <div class="quote__layout">

                    <div class="quote__form">

                        <!-- Étape 1 : type de projet -->
                        <fieldset class="quote__step" id="step-type">
                            <legend class="quote__step-title">
                                <span class="quote__step-number" aria-hidden="true">1</span>
                                Quel type de projet souhaitez-vous&nbsp;?
                            </legend>

                            <div class="quote__tabs" role="tablist" aria-label="Type de projet">
                                <?php foreach ($projetTypes as $type) : ?>
                                    <button
                                            type="button"
                                            class="quote__tab quote__tab--<?php echo htmlspecialchars($type); ?><?php echo $activeType === $type ? ' quote__tab--active' : ''; ?>"
                                            data-type="<?php echo htmlspecialchars($type); ?>"
                                            role="tab"
                                            id="tab-btn-<?php echo htmlspecialchars($type); ?>"
                                            aria-controls="panel-<?php echo htmlspecialchars($type); ?>"
                                            aria-selected="<?php echo $activeType === $type ? 'true' : 'false'; ?>"
                                    >
                                        <?php echo htmlspecialchars($projetLabels[$type]); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <!-- Valeur réellement soumise au backend -->
                            <input type="hidden" name="projet_type" id="projet-type-input"
                                   value="<?php echo htmlspecialchars($activeType); ?>">
                        </fieldset>

                        <!-- Étape 2 : nom et description du projet -->
                        <fieldset class="quote__step" id="step-project">
                            <legend class="quote__step-title">
                                <span class="quote__step-number" aria-hidden="true">2</span>
                                Décrivez votre projet
                            </legend>

                            <div class="quote__field">
                                <label for="nom_projet">Nom du projet</label>
                                <input
                                        type="text"
                                        id="nom_projet"
                                        name="nom_projet"
                                        maxlength="50"
                                        autocomplete="off"
                                        placeholder="Ex. Refonte du site vitrine"
                                >
                            </div>

                            <div class="quote__field quote__field--full">
                                <label for="description_projet">
                                    Description du projet <abbr title="champ requis">*</abbr>
                                </label>
                                <textarea
                                        id="description_projet"
                                        name="description_projet"
                                        rows="4"
                                        maxlength="1000"
                                        required
                                        placeholder="En quelques phrases&nbsp;: objectif du projet, contexte, public visé…"
                                ></textarea>
                            </div>
                        </fieldset>

                        <!-- Étape 3 : options spécifiques au type de projet -->
                        <fieldset class="quote__step" id="step-specific">
                            <legend class="quote__step-title">
                                <span class="quote__step-number" aria-hidden="true">3</span>
                                Options spécifiques à votre projet
                            </legend>

                            <?php foreach ($projetTypes as $type) : ?>
                                <div
                                        class="quote__panel"
                                        id="panel-<?php echo htmlspecialchars($type); ?>"
                                        role="tabpanel"
                                        aria-labelledby="tab-btn-<?php echo htmlspecialchars($type); ?>"
                                        <?php echo $activeType === $type ? '' : 'hidden'; ?>
                                >
                                    <!-- Contenu injecté par devis.js. Fallback si JS désactivé : -->
                                    <noscript>
                                        <p class="quote__noscript-note">
                                            JavaScript est désactivé&nbsp;: merci de préciser vos besoins pour
                                            « <?php echo htmlspecialchars($projetLabels[$type]); ?> » directement dans le
                                            champ « Informations complémentaires » ci-dessous.
                                        </p>
                                    </noscript>
                                </div>
                            <?php endforeach; ?>
                        </fieldset>

                        <!-- Étape 4 : options transversales -->
                        <fieldset class="quote__step" id="step-common">
                            <legend class="quote__step-title">
                                <span class="quote__step-number" aria-hidden="true">4</span>
                                Options transversales
                            </legend>
                            <div class="quote__options" id="common-options">
                                <!-- Injecté par devis.js -->
                            </div>
                        </fieldset>

                        <!-- Étape 5 : coordonnées -->
                        <fieldset class="quote__step" id="step-contact">
                            <legend class="quote__step-title">
                                <span class="quote__step-number" aria-hidden="true">5</span>
                                Vos coordonnées
                            </legend>

                            <!-- Sélecteur du type de demandeur -->
                            <fieldset class="quote__contact-type">
                                <legend class="quote__contact-type-legend">
                                    Je fais cette demande en tant que&nbsp;:
                                </legend>

                                <noscript>
                                    <p class="quote__noscript-note">
                                        JavaScript est désactivé&nbsp;: le formulaire reste configuré pour une demande
                                        « Particulier ». Si vous représentez une entreprise ou une organisation, merci de
                                        l'indiquer dans le champ « Informations complémentaires ».
                                    </p>
                                </noscript>

                                <div class="quote__contact-type-options">
                                    <label class="quote__contact-type-option" for="contact-type-particulier">
                                        <input
                                                type="radio"
                                                id="contact-type-particulier"
                                                name="contact_type"
                                                value="particulier"
                                                class="quote__contact-type-input"
                                                checked
                                        >
                                        <span class="quote__contact-type-content">
                    <span class="quote__contact-type-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <circle cx="12" cy="8" r="3.5"/>
                            <path d="M4.5 20c1.2-4 4-6 7.5-6s6.3 2 7.5 6"/>
                        </svg>
                    </span>
                    <span class="quote__contact-type-text">
                        <span class="quote__contact-type-title">Particulier</span>
                        <span class="quote__contact-type-desc">Vous faites cette demande en votre nom propre</span>
                    </span>
                </span>
                                    </label>

                                    <label class="quote__contact-type-option" for="contact-type-entreprise">
                                        <input
                                                type="radio"
                                                id="contact-type-entreprise"
                                                name="contact_type"
                                                value="entreprise"
                                                class="quote__contact-type-input"
                                        >
                                        <span class="quote__contact-type-content">
                    <span class="quote__contact-type-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <rect x="4" y="3" width="11" height="18" rx="1"/>
                            <path d="M8 7h3M8 11h3M8 15h3M15 10h5v11h-5z"/>
                        </svg>
                    </span>
                    <span class="quote__contact-type-text">
                        <span class="quote__contact-type-title">Entreprise / Organisation</span>
                        <span class="quote__contact-type-desc">Société, association, administration…</span>
                    </span>
                </span>
                                    </label>
                                </div>
                            </fieldset>

                            <!-- Valeur simple à exploiter côté PHP : '1' = personne morale, '0' = personne physique.
                                 Recalculée et revalidée côté serveur à partir de contact_type. -->
                            <input type="hidden" name="est_morale" id="est-morale-input" value="0">

                            <div class="quote__field-grid">
                                <!-- Particulier -->
                                <div class="quote__field" data-contact-field data-contact-group="particulier">
                                    <label for="lastname">Nom de famille <abbr title="champ requis">*</abbr></label>
                                    <input type="text" id="lastname" name="lastname" autocomplete="family-name" required>
                                </div>

                                <div class="quote__field" data-contact-field data-contact-group="particulier">
                                    <label for="firstname">Prénom <abbr title="champ requis">*</abbr></label>
                                    <input type="text" id="firstname" name="firstname" autocomplete="given-name" required>
                                </div>

                                <!-- Entreprise / Organisation (masqué par défaut : "particulier" est le type initial) -->
                                <div class="quote__field" data-contact-field data-contact-group="entreprise" hidden>
                                    <label for="company_name">Nom de l'entreprise ou de l'organisation <abbr
                                                title="champ requis">*</abbr></label>
                                    <input type="text" id="company_name" name="company_name" autocomplete="organization"
                                           disabled>
                                </div>

                                <!-- Commun aux deux types -->
                                <div class="quote__field" data-contact-field>
                                    <label for="email">Adresse e-mail <abbr title="champ requis">*</abbr></label>
                                    <input type="email" id="email" name="email" autocomplete="email" required>
                                </div>

                                <div class="quote__field" data-contact-field>
                                    <label for="phone">Téléphone</label>
                                    <input type="tel" id="phone" name="phone" autocomplete="tel">
                                </div>

                                <!-- Particulier uniquement (un particulier peut vouloir mentionner une société) -->
                                <div class="quote__field" data-contact-field data-contact-group="particulier">
                                    <label for="company">Société</label>
                                    <input type="text" id="company" name="company" autocomplete="organization">
                                </div>
                            </div>

                            <div class="quote__field quote__field--full">
                                <label for="notes">Informations complémentaires</label>
                                <textarea
                                        id="notes"
                                        name="notes"
                                        rows="4"
                                        placeholder="Contenu déjà rédigé, délai souhaité, outils existants, contraintes particulières…"
                                ></textarea>
                            </div>
                        </fieldset>

                        <button type="submit" class="quote__submit">Envoyer ma demande de devis</button>
                    </div>

                    <!-- Résumé dynamique -->
                    <aside class="quote__summary" id="quote-summary" aria-live="polite">
                        <h2 class="quote__summary-title">Votre projet en un coup d'œil</h2>

                        <p class="quote__summary-days">
                            Charge estimée&nbsp;:
                            <strong id="summary-days">0 j/h</strong>
                        </p>

                        <p class="quote__summary-price">
                            Soit environ
                            <strong id="summary-price">0&nbsp;€</strong>
                        </p>

                        <ul class="quote__summary-list" id="summary-list">
                            <li class="quote__summary-empty">Aucune option sélectionnée pour le moment</li>
                        </ul>

                        <p class="quote__summary-note">
                            Cette estimation est indicative et destinée à vous donner une vision claire de votre besoin.
                            Le chiffrage définitif vous sera communiqué par notre équipe après étude de votre demande.
                        </p>
                    </aside>

                </div>
            </form>

        <?php endif; // !$fatalError ?>

    </section>

</main>

<!--
    Types de projet et catalogue d'options injectés par le serveur
    (Presentation Layer), lus respectivement par
    assets/js/devis/projetTypeService.js et optionService.js. Pas
    d'appel réseau côté client : les données sont déjà dans la page
    au moment où le DOM est prêt, ce qui permet à devis.js de rester
    synchrone.
-->
<script type="application/json" id="quote-projet-types-data"><?php echo $projetTypesJson; ?></script>
<script type="application/json" id="quote-options-data"><?php echo $optionsJson; ?></script>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>

