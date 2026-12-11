// Confirmation avant suppression :
// on bloque l'envoi du formulaire, on ouvre la boîte de dialogue,
// et on n'envoie le formulaire que si l'utilisateur clique sur « Supprimer ».
const dialogue = document.getElementById('confirmation');
let formulaireEnAttente = null;

document.querySelectorAll('.form-suppression').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        formulaireEnAttente = form;
        document.getElementById('confirmation-nom').textContent = form.dataset.nom;
        dialogue.showModal();
    });
});

document.getElementById('confirmation-annuler').addEventListener('click', () => dialogue.close());
document.getElementById('confirmation-ok').addEventListener('click', () => formulaireEnAttente.submit());
