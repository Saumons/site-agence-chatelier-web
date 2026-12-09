/**
 * Point d'accès unique au catalogue des types de projet.
 *
 * Pas d'API : devis.php (Presentation Layer) interroge
 * projetTypeManager (Business Layer) côté serveur et injecte le
 * résultat en JSON dans la page via :
 *
 *   <script type="application/json" id="quote-projet-types-data">...</script>
 *
 * Ce module ne fait que lire et transformer cette donnée déjà
 * présente dans le DOM — aucun round-trip réseau (même principe que
 * optionService.js pour le catalogue des options).
 */

const DATA_ELEMENT_ID = 'quote-projet-types-data';

/**
 * Convertit un ProjetTypeDTO backend (tel que sérialisé par
 * App\DTO\ProjetTypeDTO) en configuration utilisée par
 * calculator.js / renderer.js.
 *
 * `pagesIncluses` null => pas de règle de pagination pour ce type
 * (pas de clé `pages` dans l'objet retourné).
 *
 * Le modèle de facturation est linéaire par page (`poidsParPage`) :
 * `step: 1` reproduit ce calcul dans calculator.js
 * (`Math.ceil(extraPages / 1) * weightPerStep` = `extraPages *
 * poidsParPage`).
 *
 * @param {Object} dto
 * @returns {Object}
 */
const mapProjetTypeDtoToViewModel = (dto) => {
    const config = {
        label: dto.libelle,
        baseWeight: dto.poidsBase,
        dailyRate: dto.tauxJournalier
    };

    if (dto.pagesIncluses !== null) {
        config.pages = {
            name: 'pages_count',
            included: dto.pagesIncluses,
            weightPerStep: dto.poidsParPage,
            step: 1
        };
    }

    return config;
};

/**
 * Lit et parse le catalogue des types de projet injecté dans la page.
 *
 * @throws {Error} si la balise est absente ou son contenu invalide.
 * @returns {Object} Un objet { [code]: config }.
 */
export const loadProjetTypes = () => {
    const element = document.getElementById(DATA_ELEMENT_ID);

    if (!element) {
        throw new Error(
            `Élément #${DATA_ELEMENT_ID} introuvable : les types de projet n'ont pas été injectés par le serveur.`
        );
    }

    let payload;

    try {
        payload = JSON.parse(element.textContent);
    } catch (error) {
        throw new Error('Catalogue de types de projet invalide (JSON non parsable).');
    }

    if (!Array.isArray(payload) || payload.length === 0) {
        throw new Error('Catalogue de types de projet invalide ou vide.');
    }

    return Object.fromEntries(
        payload.map((dto) => [dto.code, mapProjetTypeDtoToViewModel(dto)])
    );
};