// 1. Après un envoi refusé, le curseur va directement dans le premier champ en erreur
document.querySelector('label:has(.erreur) :is(input, select)')?.focus();

// 2. Critères du mot de passe cochés au fil de la saisie.
// Ce n'est qu'une aide visuelle : la vraie vérification est faite par PHP, côté serveur.
const mdp = document.getElementById('mdp');
const criteres = document.querySelectorAll('.criteres li');

mdp.addEventListener('input', () => {
    criteres.forEach((critere) => {
        const ok = critere.dataset.min
            ? mdp.value.length >= Number(critere.dataset.min)
            : new RegExp(critere.dataset.regex).test(mdp.value);
        critere.classList.toggle('ok', ok);
    });
});
