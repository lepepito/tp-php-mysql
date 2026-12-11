// Salon : envoi sans rechargement + actualisation automatique (toutes les 2 s) ou manuelle.
const liste = document.getElementById('messages');
const formulaire = document.getElementById('form-message');
const saisie = document.getElementById('saisie');
const caseAuto = document.getElementById('auto');
const etat = document.getElementById('etat');
const zoneErreur = document.getElementById('erreur');
const NB_MAX = Number(liste.dataset.max);

let enCours = false;    // une actualisation est déjà en route
let aRefaire = false;   // une autre a été demandée pendant ce temps

function dernierId() {
    const messages = liste.querySelectorAll('.message');
    return messages.length ? messages[messages.length - 1].dataset.id : 0;
}

function defilerEnBas() {
    liste.scrollTop = liste.scrollHeight;
}

// Demande au serveur les messages plus récents que le dernier affiché et les ajoute au fil
async function actualiser() {
    if (enCours) {
        aRefaire = true;
        return;
    }
    enCours = true;
    try {
        const reponse = await fetch('messages.php?apres=' + dernierId());
        if (reponse.status === 403) {
            location.href = 'index.php';   // plus de pseudo (changé dans un autre onglet…)
            return;
        }
        if (!reponse.ok) {
            throw new Error('Erreur ' + reponse.status);
        }
        const html = await reponse.text();
        if (html.trim() !== '') {
            const etaitEnBas = liste.scrollHeight - liste.scrollTop - liste.clientHeight < 60;
            liste.querySelector('.vide')?.remove();
            liste.insertAdjacentHTML('beforeend', html);
            // On ne garde que les N messages les plus récents
            const messages = liste.querySelectorAll('.message');
            for (let i = 0; i < messages.length - NB_MAX; i++) {
                messages[i].remove();
            }
            if (etaitEnBas) {
                defilerEnBas();
            }
        }
        etat.textContent = NB_MAX + ' derniers messages · à jour à ' + new Date().toLocaleTimeString('fr-FR');
        etat.classList.remove('hors-ligne');
    } catch (erreur) {
        etat.textContent = 'Serveur injoignable, nouvel essai…';
        etat.classList.add('hors-ligne');
    } finally {
        enCours = false;
        if (aRefaire) {
            aRefaire = false;
            actualiser();
        }
    }
}

// Envoi en POST sans recharger la page, puis affichage immédiat du message
formulaire.addEventListener('submit', async (event) => {
    event.preventDefault();
    const texte = saisie.value.trim();
    if (texte === '') {
        return;
    }
    const donnees = new FormData(formulaire);
    saisie.value = '';
    try {
        const reponse = await fetch(formulaire.action, {
            method: 'POST',
            body: donnees,
            headers: { Accept: 'application/json' },
        });
        const resultat = await reponse.json();
        if (!reponse.ok) {
            zoneErreur.textContent = resultat.erreur;
            saisie.value = texte;   // on rend le texte pour pouvoir réessayer
        } else {
            zoneErreur.textContent = '';
            await actualiser();
            defilerEnBas();
        }
    } catch (erreur) {
        zoneErreur.textContent = 'Envoi impossible : le serveur ne répond pas.';
        saisie.value = texte;
    }
    saisie.focus();
});

// Actualisation automatique : toutes les 2 s, si la case est cochée et l'onglet visible
setInterval(() => {
    if (caseAuto.checked && !document.hidden) {
        actualiser();
    }
}, 2000);

// Actualisation manuelle
document.getElementById('actualiser').addEventListener('click', (event) => {
    event.preventDefault();
    actualiser();
});

defilerEnBas();
