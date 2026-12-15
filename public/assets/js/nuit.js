const header = document.querySelector('.header');
const footer = document.querySelector('.footer');
const bouton = document.getElementById('modeNuit');
const body = document.querySelector('body');

function appliquerTheme(nuit) {
    header?.classList.toggle('header-nuit', nuit);
    footer?.classList.toggle('footer-nuit', nuit);
    bouton?.setAttribute('aria-pressed', String(nuit));
    body?.classList.toggle('body-nuit', nuit);
}

// 1. Au chargement : on réapplique le choix sauvegardé
appliquerTheme(localStorage.getItem('theme') === 'nuit');

// 2. Au clic : on bascule et on sauvegarde
bouton?.addEventListener('click', () => {
    const nuit = !header.classList.contains('header-nuit');
    appliquerTheme(nuit);
    localStorage.setItem('theme', nuit ? 'nuit' : 'jour');
});