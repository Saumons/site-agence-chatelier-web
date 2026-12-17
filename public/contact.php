<?php

// require et paramétrages
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/formHelpers.php';

// Nécessaire pour lire $_SESSION['contact_error'] laissé par
// traitementContact.php en cas d'erreur de validation. Garde-fou si
// une session est déjà démarrée ailleurs (ex. dans config.php).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Nous contacter";
$metaDescription = "Contactez l'équipe de Chat'elier Web : un formulaire dédié pour échanger sur votre projet web et recevoir une réponse rapide de nos développeurs.";
require_once __DIR__ . '/../templates/header.php';

/*
|--------------------------------------------------------------------------
| Erreurs de validation + saisie précédente (ContactFormHandler, via
| traitementContact.php : $_SESSION['contact_errors']/['contact_old_input']).
|--------------------------------------------------------------------------
|
| Contrairement au formulaire de devis, chaque champ de ce formulaire
| a un rendu HTML statique dédié : aucune erreur n'a besoin d'être
| reléguée au bandeau générique (celui-ci ne sert ici qu'à
| $_SESSION['contact_error'], pour les erreurs sans champ précis —
| méthode HTTP invalide, panne technique...).
*/
$fieldErrors = $_SESSION['contact_errors'] ?? [];
$oldInput = $_SESSION['contact_old_input'] ?? [];
unset($_SESSION['contact_errors'], $_SESSION['contact_old_input']);

?>
    <!-- Au-delà de 901px (seuil où .page-background passe en fond flouté fixe,
         voir pages/_all.scss), le fond perd l'illustration mobile (ballon/
         cerf-volant) : contact-desktop.svg est un export identique à
         contact.svg, uniquement privé de ce groupe. -->
    <picture>
        <source media="(min-width: 901px)" srcset="./assets/images/svg/fonds/contactDesktop.svg">
        <img class="page-background page-background--contact page-background--jour"
             src="./assets/images/svg/fonds/contactMobile.svg" alt="image fond contact mode mobile jour">
    </picture>
    <picture>
        <source media="(min-width: 901px)" srcset="./assets/images/svg/fonds/contactDesktopNuit.svg">
        <img class="page-background page-background--contact page-background--nuit"
             src="./assets/images/svg/fonds/contactMobileNuit.svg" alt="image fond contact mode mobile nuit" loading="lazy">
    </picture>

    <main class="main main--contact">

        <!-- Décor desktop/tablette (901px et au-delà) : un seul SVG porte
             tout le décor (fond, triangles, téléphone), couvrant aussi
             bien le titre que le formulaire. Purement visuel : alt="",
             comme pour .page-background plus haut, masqué en CSS sous
             901px (voir .contact-background). -->
        <img class="contact-background contact-background--jour"
             src="./assets/images/svg/ressources/contactCard.svg" alt="image fond contact mode desktop jour">
        <img class="contact-background contact-background--nuit"
             src="./assets/images/svg/ressources/contactCardNuit.svg" alt="image fond contact mode desktop nuit" loading="lazy">

        <header class="main__header">
            <h1 class="main__title">Nous contacter</h1>
        </header>

        <section class="main__section main__section--contact">

            <?php if (!empty($_SESSION['contact_error'])) : ?>
                <div class="form-error-banner">
                    <p>
                        <?php
                        echo htmlspecialchars($_SESSION['contact_error']);
                        unset($_SESSION['contact_error']);
                        ?>
                    </p>
                </div>
            <?php endif; ?>

            <form class="contact" id="contact-form" action="traitementContact.php" method="post" novalidate>

                <fieldset class="contact__contact-type">
                    <legend class="contact__contact-type-legend">Je vous écris en tant que&nbsp;:</legend>

                    <?php echo formFieldError($fieldErrors, 'contact_type'); ?>

                    <div class="contact__contact-type-options">
                        <label class="contact__contact-type-option">
                            <input
                                    type="radio"
                                    name="contact_type"
                                    value="particulier"
                                    class="contact__contact-type-input"
                                    <?php echo ($oldInput['contact_type'] ?? 'particulier') === 'particulier' ? 'checked' : ''; ?>
                            >
                            <span>Particulier</span>
                        </label>
                        <label class="contact__contact-type-option">
                            <input
                                    type="radio"
                                    name="contact_type"
                                    value="entreprise"
                                    class="contact__contact-type-input"
                                    <?php echo ($oldInput['contact_type'] ?? '') === 'entreprise' ? 'checked' : ''; ?>
                            >
                            <span>Entreprise</span>
                        </label>
                    </div>
                </fieldset>

                <!-- Valeur simple à exploiter côté PHP : '1' = personne morale, '0' = personne physique.
                     Recalculée et revalidée côté serveur à partir de contact_type. Valeur initiale alignée
                     sur la saisie précédente ; le JS la recalcule de toute façon au chargement et à chaque
                     changement de sélection (voir assets/js/contact.js). -->
                <input type="hidden" name="est_morale" id="est-morale-input"
                       value="<?php echo ($oldInput['contact_type'] ?? '') === 'entreprise' ? '1' : '0'; ?>">

                <!-- Entreprise (masqué par défaut : "particulier" est le type initial) -->
                <div class="contact__field" data-contact-field data-contact-group="entreprise" hidden>
                    <label for="company_name">Nom d'entreprise <abbr title="champ requis">*</abbr></label>
                    <?php echo formFieldError($fieldErrors, 'company_name'); ?>
                    <input type="text" id="company_name" name="company_name" autocomplete="organization" disabled
                           value="<?php echo formOldValue($oldInput, 'company_name'); ?>"
                            <?php echo formInvalidAttr($fieldErrors, 'company_name'); ?>
                            <?php echo formAriaDescribedBy($fieldErrors, 'company_name'); ?>>
                </div>

                <!-- Particulier -->
                <div class="contact__row">
                    <div class="contact__field" data-contact-field data-contact-group="particulier">
                        <label for="lastname">Nom <abbr title="champ requis">*</abbr></label>
                        <?php echo formFieldError($fieldErrors, 'lastname'); ?>
                        <input type="text" id="lastname" name="lastname" autocomplete="family-name" required
                               value="<?php echo formOldValue($oldInput, 'lastname'); ?>"
                                <?php echo formInvalidAttr($fieldErrors, 'lastname'); ?>
                                <?php echo formAriaDescribedBy($fieldErrors, 'lastname'); ?>>
                    </div>

                    <div class="contact__field" data-contact-field data-contact-group="particulier">
                        <label for="firstname">Prénom <abbr title="champ requis">*</abbr></label>
                        <?php echo formFieldError($fieldErrors, 'firstname'); ?>
                        <input type="text" id="firstname" name="firstname" autocomplete="given-name" required
                               value="<?php echo formOldValue($oldInput, 'firstname'); ?>"
                                <?php echo formInvalidAttr($fieldErrors, 'firstname'); ?>
                                <?php echo formAriaDescribedBy($fieldErrors, 'firstname'); ?>>
                    </div>
                </div>

                <div class="contact__row">
                    <div class="contact__field" data-contact-field>
                        <label for="email">E-mail <abbr title="champ requis">*</abbr></label>
                        <?php echo formFieldError($fieldErrors, 'email'); ?>
                        <input type="email" id="email" name="email" autocomplete="email" required
                               value="<?php echo formOldValue($oldInput, 'email'); ?>"
                                <?php echo formInvalidAttr($fieldErrors, 'email'); ?>
                                <?php echo formAriaDescribedBy($fieldErrors, 'email'); ?>>
                    </div>

                    <div class="contact__field" data-contact-field>
                        <label for="phone">Téléphone</label>
                        <?php echo formFieldError($fieldErrors, 'phone'); ?>
                        <input type="tel" id="phone" name="phone" autocomplete="tel"
                               value="<?php echo formOldValue($oldInput, 'phone'); ?>"
                                <?php echo formInvalidAttr($fieldErrors, 'phone'); ?>
                                <?php echo formAriaDescribedBy($fieldErrors, 'phone'); ?>>
                    </div>
                </div>

                <div class="contact__field">
                    <label for="objet">Objet <abbr title="champ requis">*</abbr></label>
                    <?php echo formFieldError($fieldErrors, 'objet'); ?>
                    <input type="text" id="objet" name="objet" maxlength="75" required
                           value="<?php echo formOldValue($oldInput, 'objet'); ?>"
                            <?php echo formInvalidAttr($fieldErrors, 'objet'); ?>
                            <?php echo formAriaDescribedBy($fieldErrors, 'objet'); ?>>
                </div>

                <div class="contact__field">
                    <label for="message">Message <abbr title="champ requis">*</abbr></label>
                    <?php echo formFieldError($fieldErrors, 'message'); ?>
                    <textarea id="message" name="message" rows="6" maxlength="2000" required
                              <?php echo formInvalidAttr($fieldErrors, 'message'); ?>
                            <?php echo formAriaDescribedBy($fieldErrors, 'message'); ?>
                    ><?php echo formOldValue($oldInput, 'message'); ?></textarea>
                </div>

                <button type="submit" class="contact__submit">Envoyer</button>
            </form>
        </section>
    </main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
