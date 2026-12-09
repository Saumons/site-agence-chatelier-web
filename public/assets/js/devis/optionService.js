/**
 * Point d'accès unique au catalogue d'options.
 *
 * Pas d'API : devis.php (Presentation Layer) interroge OptionManager
 * (Business Layer) côté serveur et injecte le résultat en JSON dans
 * la page via :
 *
 *   <script type="application/json" id="quote-options-data">...</script>
 *
 * Ce module ne fait que lire et transformer cette donnée déjà
 * présente dans le DOM — aucun round-trip réseau.
 */

const DATA_ELEMENT_ID = 'quote-options-data';

/**
 * Convertit un OptionDTO backend (tel que sérialisé par
 * App\DTO\OptionDTO) en modèle de vue utilisé par renderer.js /
 * calculator.js.
 *
 * compteurParDefaut null => option à cocher simple (qty: false).
 * compteurParDefaut non-null => option quantifiable, valeur à
 * pré-remplir dans le champ quantité (defaultQuantity).
 *
 * @param {Object} dto
 * @returns {Object}
 */
const mapOptionDtoToViewModel = (dto) => ({
    id: String(dto.idOption),
    label: dto.nom,
    weight: dto.nbJourHomme,
    qty: dto.compteurParDefaut !== null,
    defaultQuantity: dto.compteurParDefaut ?? 1,
    unit: 'unité(s)',
    type: dto.type
});

/**
 * Lit et parse le catalogue d'options injecté dans la page.
 *
 * @throws {Error} si la balise est absente ou son contenu invalide
 *   (catalogue non chargé côté serveur, ou page mal générée).
 * @returns {Object[]}
 */
export const loadOptions = () => {
    const element = document.getElementById(DATA_ELEMENT_ID);

    if (!element) {
        throw new Error(
            `Élément #${DATA_ELEMENT_ID} introuvable : le catalogue d'options n'a pas été injecté par le serveur.`
        );
    }

    let payload;

    try {
        payload = JSON.parse(element.textContent);
    } catch (error) {
        throw new Error('Catalogue d\'options invalide (JSON non parsable).');
    }

    if (!Array.isArray(payload)) {
        throw new Error('Catalogue d\'options invalide (format inattendu).');
    }

    return payload.map(mapOptionDtoToViewModel);
};

/**
 * Regroupe une liste plate d'options par destination : transversales
 * (zone commune, renderCommonOptions) vs spécifiques par type de
 * projet (renderSpecificOptions).
 *
 * @param {Object[]} options
 * @returns {{common: Object[], byType: Object}}
 */
export const groupOptions = (options) => {
    const common = [];
    const byType = {};

    options.forEach((option) => {
        if (option.type === 'transversal') {
            common.push(option);
            return;
        }

        if (!byType[option.type]) {
            byType[option.type] = [];
        }

        byType[option.type].push(option);
    });

    return { common, byType };
};