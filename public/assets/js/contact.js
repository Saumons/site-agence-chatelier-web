/**
 * Bascule particulier/entreprise du formulaire de contact.
 *
 * Volontairement autonome (pas d'import depuis assets/js/devis/) :
 * la bascule du devis est fortement couplée au reste de son propre
 * module (catalogue d'options, calcul de prix...), la dupliquer ici
 * en ~50 lignes est plus simple et plus sûr que d'en extraire une
 * version partagée à ce stade.
 *
 * Dégradation : sans JavaScript, tous les champs restent visibles et
 * utilisables (voir contact.php, qui n'affiche "masqué" aucun champ
 * en <noscript>) ; la validation serveur (ContactFormHandler) reste
 * de toute façon la seule source de vérité.
 */

const dom = {
    form: document.getElementById('contact-form'),
    contactTypeInputs: document.querySelectorAll('input[name="contact_type"]'),
    estMoraleInput: document.getElementById('est-morale-input'),
    contactFieldWrappers: document.querySelectorAll('[data-contact-field]'),
};

const CONTACT_TYPES = {
    particulier: { value: 'particulier', estMorale: false, requiredFieldIds: ['lastname', 'firstname'] },
    entreprise: { value: 'entreprise', estMorale: true, requiredFieldIds: ['company_name'] },
};

/**
 * Affiche/masque un champ et synchronise son état required/disabled
 * (un champ masqué ne doit jamais être required, ni soumis).
 *
 * @param {HTMLElement} wrapper
 * @param {HTMLInputElement|null} input
 * @param {{visible: boolean, required?: boolean}} state
 */
const setFieldState = (wrapper, input, { visible, required = false }) => {
    wrapper.hidden = !visible;

    if (input) {
        input.disabled = !visible;
        input.required = visible && required;
    }
};

/**
 * Affiche les champs du type sélectionné, masque les autres, et met
 * à jour le champ caché `est_morale` consommé par le backend.
 *
 * @param {string} type 'particulier' ou 'entreprise'
 */
const renderContactType = (type) => {
    const config = CONTACT_TYPES[type] ?? CONTACT_TYPES.particulier;

    dom.contactFieldWrappers.forEach((wrapper) => {
        const group = wrapper.dataset.contactGroup;
        const isVisible = !group || group === config.value;
        const input = wrapper.querySelector('input, textarea');

        setFieldState(wrapper, input, {
            visible: isVisible,
            required: Boolean(input && config.requiredFieldIds.includes(input.id)),
        });
    });

    if (dom.estMoraleInput) {
        dom.estMoraleInput.value = config.estMorale ? '1' : '0';
    }

    dom.contactTypeInputs.forEach((radio) => {
        radio.checked = radio.value === config.value;
    });
};

const init = () => {
    if (!dom.form) {
        return;
    }

    // Lu depuis le radio déjà coché dans le HTML (contact.php restitue
    // la sélection précédente après une erreur de validation) ; repli
    // sur 'particulier' si aucun n'est coché.
    const initialType = Array.from(dom.contactTypeInputs).find((input) => input.checked)?.value
        ?? 'particulier';
    renderContactType(initialType);

    dom.form.addEventListener('change', (event) => {
        const target = event.target;

        if (target instanceof HTMLInputElement && target.type === 'radio' && target.name === 'contact_type') {
            renderContactType(target.value);
        }
    });
};

init();
