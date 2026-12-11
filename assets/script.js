// 1. Nom et taille du fichier choisi, avec un avertissement s'il est trop lourd
//    (simple aide : le serveur refusera de toute façon un fichier trop lourd)
const champ = document.getElementById('fichier');
const choix = document.getElementById('choix');
const tailleMax = Number(document.querySelector('[name="MAX_FILE_SIZE"]').value);

function taille(octets) {
    return octets < 1024 * 1024
        ? Math.round(octets / 1024) + ' Ko'
        : (octets / 1024 / 1024).toFixed(1).replace('.', ',') + ' Mo';
}

champ.addEventListener('change', () => {
    const fichier = champ.files[0];
    if (!fichier) {
        choix.textContent = 'Aucun fichier sélectionné';
        return;
    }
    const tropLourd = fichier.size > tailleMax;
    choix.textContent = fichier.name + ' · ' + taille(fichier.size) + (tropLourd ? ' : trop lourd, ' + taille(tailleMax) + ' maximum' : '');
    choix.classList.toggle('trop-lourd', tropLourd);
});

// 2. Confirmation avant de supprimer un fichier
document.querySelectorAll('.form-suppression').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm('Supprimer « ' + form.dataset.nom + ' » du serveur ?')) {
            event.preventDefault();
        }
    });
});
