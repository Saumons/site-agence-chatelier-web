/**
 * Références DOM principales du simulateur.
 *
 * `panels` est construit en lisant directement les panneaux déjà
 * rendus côté serveur (devis.php génère un `.quote__panel` par type
 * de projet issu de `type_projet`) : ce module n'a donc pas besoin de
 * connaître la liste des types de projet au moment de son import.
 *
 * @type {Object}
 */
export const dom = {
    form: document.getElementById('quote-form'),
    tabs: document.querySelectorAll('.quote__tab'),
    projetInput: document.getElementById('projet-type-input'),
    commonOptions: document.getElementById('common-options'),
    summaryDays: document.getElementById('summary-days'),
    summaryPrice: document.getElementById('summary-price'),
    summaryList: document.getElementById('summary-list'),

    // --- Type de demandeur ---
    contactTypeInputs: document.querySelectorAll('input[name="contact_type"]'),
    estMoraleInput: document.getElementById('est-morale-input'),
    contactFieldWrappers: document.querySelectorAll('[data-contact-field]'),

    panels: Object.fromEntries(
        Array.from(document.querySelectorAll('.quote__panel'))
            .map((panel) => [panel.id.replace(/^panel-/, ''), panel])
    )
};

/**
 * Récupère un panneau de projet.
 *
 * @param {string} type Type de projet.
 * @returns {HTMLElement|null}
 */
export const getPanel = (type) => {
    return dom.panels[type] || null;
};

/**
 * Récupère un champ de quantité associé à une option.
 *
 * @param {string} optionId Identifiant de l'option.
 * @returns {HTMLInputElement|null}
 */
export const getQuantityInput = (optionId) => {
    if (!dom.form) {
        return null;
    }

    return dom.form.querySelector(
        `[data-qty-for="${CSS.escape(optionId)}"]`
    );
};

/**
 * Récupère le champ de pagination du projet actif.
 *
 * @param {string} type Type de projet.
 * @returns {HTMLInputElement|null}
 */
export const getPagesInput = (type) => {
    return getPanel(type)?.querySelector(
        'input[name="pages_count"]'
    ) || null;
};

/**
 * Récupère les cases cochées appartenant au projet actif
 * et les options communes.
 *
 * Les panneaux masqués ne sont jamais parcourus.
 *
 * @param {string} type Type de projet actif.
 * @returns {HTMLInputElement[]}
 */
export const getActiveCheckedOptions = (type) => {
    const panel = getPanel(type);

    const specificOptions = panel
        ? Array.from(
            panel.querySelectorAll(
                'input[type="checkbox"][data-id]:checked'
            )
        )
        : [];

    const commonOptions = dom.commonOptions
        ? Array.from(
            dom.commonOptions.querySelectorAll(
                'input[type="checkbox"][data-id]:checked'
            )
        )
        : [];

    return [...specificOptions, ...commonOptions];
};

/**
 * Vérifie qu'un élément appartient à une zone active.
 *
 * @param {HTMLElement} element Élément à vérifier.
 * @returns {boolean}
 */
export const isElementActive = (element) => {
    return Boolean(
        element &&
        !element.closest('[hidden]') &&
        dom.form?.contains(element)
    );
};