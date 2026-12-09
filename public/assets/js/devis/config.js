/**
 * Les types de projet (poids de base, TJM, règle de pagination) sont
 * chargés depuis la base de données via projetTypeService.js (table
 * `type_projet`), tout comme les options via optionService.js. Ce
 * fichier ne garde que ce qui reste une configuration purement
 * frontend, sans contrepartie en base.
 */

/**
 * Configuration des types de demandeur (étape "Vos coordonnées").
 *
 * `requiredFieldIds` liste les champs obligatoires pour ce type.
 * Tout champ du groupe qui n'y figure pas reste facultatif mais
 * redevient actif (non masqué, non disabled) lorsque ce type est actif.
 *
 * @type {Object}
 */
export const CONTACT_TYPES = {
    particulier: {
        value: 'particulier',
        estMorale: false,
        label: 'Particulier',
        requiredFieldIds: ['lastname', 'firstname', 'email']
    },

    entreprise: {
        value: 'entreprise',
        estMorale: true,
        label: 'Entreprise / Organisation',
        requiredFieldIds: ['company_name', 'email']
    }
};