let referenceBoutonToggle; 
let referenceBlocCommentaires; 

function basculerAffichageCommentaires() {
    // Si le bloc possède la classe hidden, on l'enlève, sinon on l'ajoute
    if (referenceBlocCommentaires.classList.contains("hidden")) {
        referenceBlocCommentaires.classList.remove("hidden");
        referenceBoutonToggle.textContent = "Masquer les messages";
    } else {
        referenceBlocCommentaires.classList.add("hidden");
        referenceBoutonToggle.textContent = "Afficher les messages";
    }
}

function setupListeners() {
    referenceBoutonToggle = document.getElementById("toggle-commentaires");
    referenceBlocCommentaires = document.getElementById("bloc-commentaires-content");

    if (referenceBoutonToggle && referenceBlocCommentaires) {
        referenceBoutonToggle.addEventListener("click", basculerAffichageCommentaires);
    }
}

window.addEventListener("load", setupListeners);