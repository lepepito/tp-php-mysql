// CAPTCHA : nouveau défi et choix du type (code / calcul), sans recharger la page.
// Chaque chargement de captcha.php crée un nouveau défi côté serveur.
const image = document.getElementById('captcha-image');
const saisie = document.getElementById('captcha-saisie');
const boutonsType = document.querySelectorAll('.choix-type button');
let type = document.querySelector('.choix-type [aria-pressed="true"]').dataset.type;

function nouveauDefi() {
    // t change à chaque fois : le navigateur ne peut pas réutiliser l'ancienne image
    image.src = 'captcha.php?type=' + type + '&t=' + Date.now();
    saisie.value = '';
    document.querySelector('.captcha .erreur')?.remove();   // l'ancien message n'a plus lieu d'être
    saisie.focus();
}

document.getElementById('captcha-nouveau').addEventListener('click', nouveauDefi);

boutonsType.forEach((bouton) => {
    bouton.addEventListener('click', () => {
        if (bouton.dataset.type === type) {
            return;
        }
        type = bouton.dataset.type;
        boutonsType.forEach((b) => b.setAttribute('aria-pressed', b === bouton ? 'true' : 'false'));
        document.getElementById('captcha-libelle').textContent = bouton.dataset.libelle;
        document.getElementById('captcha-aide').textContent = bouton.dataset.aide;
        saisie.inputMode = type === 'calcul' ? 'numeric' : 'text';
        nouveauDefi();
    });
});
