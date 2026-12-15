<?php

/**
 * Helpers d'affichage partagés par les formulaires du site (devis,
 * contact...) pour les erreurs de validation localisées par champ et
 * la restitution de la saisie précédente ("sticky fields") après une
 * erreur.
 *
 * À inclure une seule fois par page, après config.php. Chaque page
 * lit ses propres clés de session ($_SESSION['devis_errors'],
 * $_SESSION['contact_errors']...) et les passe en paramètre à ces
 * fonctions : ce fichier ne connaît lui-même aucun champ ni aucune
 * clé de session précise.
 */

if (!function_exists('formFieldError')) {
    /** Message d'erreur localisé pour un champ (chaîne vide si aucune erreur). */
    function formFieldError(array $errors, string $field): string
    {
        if (!isset($errors[$field])) {
            return '';
        }

        return sprintf(
            '<p class="form-field-error" id="%s-error">%s</p>',
            htmlspecialchars($field),
            htmlspecialchars($errors[$field])
        );
    }
}

if (!function_exists('formInvalidAttr')) {
    /** Attribut class="..." à ajouter sur un champ en erreur (chaîne vide sinon). */
    function formInvalidAttr(array $errors, string $field): string
    {
        return isset($errors[$field]) ? ' class="form-input--invalid"' : '';
    }
}

if (!function_exists('formAriaDescribedBy')) {
    /** Attribut aria-describedby pointant vers le message d'erreur, si présent. */
    function formAriaDescribedBy(array $errors, string $field): string
    {
        return isset($errors[$field])
            ? sprintf(' aria-describedby="%s-error"', htmlspecialchars($field))
            : '';
    }
}

if (!function_exists('formOldValue')) {
    /** Valeur précédemment saisie pour un champ texte (échappée), vide si absente. */
    function formOldValue(array $oldInput, string $field): string
    {
        return htmlspecialchars((string)($oldInput[$field] ?? ''));
    }
}
