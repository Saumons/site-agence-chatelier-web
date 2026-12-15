import {
    CONTACT_TYPES
} from './devis/config.js';

import {
    dom,
    getPanel
} from './devis/dom.js';

import {
    renderCommonOptions,
    renderSpecificOptions,
    renderTabs,
    renderSummary,
    renderContactType
} from './devis/renderer.js';

import { attachEvents } from './devis/event.js';

import {
    calculateProjectSummary
} from './devis/calculator.js';

import {
    loadOptions,
    groupOptions
} from './devis/optionService.js';

import {
    loadProjetTypes
} from './devis/projetTypeService.js';

/**
 * Initialise le simulateur de devis.
 *
 * Le catalogue d'options ET les types de projet sont injectés par
 * devis.php (Presentation Layer) directement dans le DOM au rendu de
 * la page : ils sont donc déjà disponibles ici, sans attente réseau,
 * et l'initialisation reste entièrement synchrone.
 *
 * @returns {void}
 */
const initQuoteSimulator = () => {
    if (!dom.form) {
        return;
    }

    let TYPES_PROJET = {};
    let optionsByType = {};
    let commonOptions = [];

    try {
        TYPES_PROJET = loadProjetTypes();
        const options = loadOptions();
        ({ byType: optionsByType, common: commonOptions } = groupOptions(options));
    } catch (error) {
        // Ne devrait normalement jamais arriver : devis.php dégrade déjà
        // proprement côté serveur (page d'indisponibilité si les types
        // de projet manquent, message si seules les options échouent).
        // Ce garde-fou couvre uniquement une page mal générée (balise
        // absente/invalide).
        console.error(error);

        dom.form.insertAdjacentHTML(
            'afterbegin',
            '<p class="form-error-banner">Impossible de charger le formulaire. Merci de réessayer plus tard.</p>'
        );

        dom.form.querySelector('.quote__submit')?.setAttribute('disabled', 'disabled');

        return;
    }

    const defaultType = Object.keys(TYPES_PROJET)[0];

    let currentType = TYPES_PROJET[dom.projetInput?.value]
        ? dom.projetInput.value
        : defaultType;

    // --- État du type de demandeur ---
    // Lu depuis le radio déjà coché dans le HTML (devis.php restitue la
    // sélection précédente après une erreur de validation) ; repli sur
    // 'particulier' si aucun n'est coché.
    let currentContactType = Array.from(dom.contactTypeInputs).find((input) => input.checked)?.value
        ?? 'particulier';

    /**
     * Récupère les données actuellement présentes dans le formulaire.
     *
     * Les options sont recherchées exclusivement dans le panneau
     * actif et dans le conteneur des options communes.
     *
     * Les poids et les libellés proviennent du catalogue injecté par
     * le serveur, jamais des attributs HTML modifiables.
     *
     * @returns {Object}
     */
    const getCurrentProjetData = () => {
        const config = TYPES_PROJET[currentType];

        const activePanel = getPanel(currentType);

        const checkedOptions = [];

        const optionConfigurations = [
            ...(optionsByType[currentType] ?? []),
            ...commonOptions
        ];

        const checkboxes = [
            ...(activePanel
                ? activePanel.querySelectorAll(
                    'input[type="checkbox"][data-id]:checked'
                )
                : []),

            ...(dom.commonOptions
                ? dom.commonOptions.querySelectorAll(
                    'input[type="checkbox"][data-id]:checked'
                )
                : [])
        ];

        checkboxes.forEach((checkbox) => {
            const option = optionConfigurations.find(
                (item) => item.id === checkbox.value
            );

            if (!option) {
                return;
            }

            const quantityInput = dom.form.querySelector(
                `[data-qty-for="${CSS.escape(option.id)}"]`
            );

            checkedOptions.push({
                id: option.id,
                label: option.label,
                weight: option.weight,
                quantity: option.qty
                    ? quantityInput?.value
                    : 1
            });
        });

        const pagesInput = config.pages
            ? activePanel?.querySelector(
                `input[name="${config.pages.name}"]`
            )
            : null;

        return {
            options: checkedOptions,
            pages: pagesInput?.value ?? config.pages?.included ?? 0
        };
    };

    /**
     * Calcule et affiche le résumé courant.
     *
     * @returns {void}
     */
    const updateSummary = () => {
        const data = getCurrentProjetData();

        const summary = calculateProjectSummary(
            currentType,
            data.options,
            data.pages,
            TYPES_PROJET
        );

        renderSummary(summary);
    };

    /**
     * Change le type de projet actif.
     *
     * @param {string} type Nouveau type de projet.
     * @returns {void}
     */
    const changeProjetType = (type) => {
        if (!TYPES_PROJET[type]) {
            type = defaultType;
        }

        currentType = type;

        renderTabs(currentType);

        // Conserve le partage du type de projet dans l'URL.
        const url = new URL(window.location.href);

        url.searchParams.set('tab', currentType);

        window.history.replaceState({}, '', url);

        updateSummary();
    };

    /**
     * Change le type de demandeur actif (particulier / entreprise).
     *
     * @param {string} type Nouveau type de demandeur.
     * @returns {void}
     */
    const changeContactType = (type) => {
        if (!CONTACT_TYPES[type]) {
            type = 'particulier';
        }

        currentContactType = type;
        renderContactType(currentContactType);
    };

    // Génération initiale des options, par type de projet.
    Object.entries(TYPES_PROJET).forEach(([type, config]) => {
        renderSpecificOptions(type, config, optionsByType[type] ?? []);
    });

    renderCommonOptions(commonOptions);

    // Branchement unique des événements.
    attachEvents(
        updateSummary,
        changeProjetType,
        changeContactType
    );

    // Rendu initial.
    changeProjetType(currentType);
    changeContactType(currentContactType);
};

/**
 * Lance l'initialisation lorsque le DOM est disponible.
 *
 * @returns {void}
 */
if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initQuoteSimulator,
        { once: true }
    );
} else {
    initQuoteSimulator();
}