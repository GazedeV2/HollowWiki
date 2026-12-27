/*Variables globales pour référencer les éléments de la page*/
let referenceSectionPresent; // Bloc contenant l'image et le texte du présent
let referenceSectionPasse;    // Bloc contenant l'image et le texte du passé
let referenceBoutonPresent;   // Bouton pour activer l'époque présente
let referenceBoutonPasse;     // Bouton pour activer l'époque passée

/**
 * Affiche la section Présent et masque la section Passé
 * Ajoute la classe 'actif' sur les éléments correspondants
 */
function afficherEpoquePresent() {
    // Gestion des sections
    referenceSectionPresent.classList.add("actif");
    referenceSectionPasse.classList.remove("actif");

    // Gestion de l'état des boutons (lueur bleue)
    referenceBoutonPresent.classList.add("actif");
    referenceBoutonPasse.classList.remove("actif");
}

/**
 * Affiche la section Passé et masque la section Présent
 * Ajoute la classe 'actif' sur les éléments correspondants
 */
function afficherEpoquePasse() {
    // Gestion des sections
    referenceSectionPasse.classList.add("actif");
    referenceSectionPresent.classList.remove("actif");

    // Gestion de l'état des boutons (lueur bleue)
    referenceBoutonPasse.classList.add("actif");
    referenceBoutonPresent.classList.remove("actif");
}

/**
 * Initialise les références et les écouteurs d'événements
 * lorsque la page est chargée
 */
function setupListeners() {
    // Récupération des références sur les blocs de contenu
    referenceSectionPresent = document.getElementById("section-present");
    referenceSectionPasse = document.getElementById("section-passe");

    // Récupération des références sur les boutons d'onglets
    referenceBoutonPresent = document.getElementById("bouton-present");
    referenceBoutonPasse = document.getElementById("bouton-passe");

    // Ajout de l'écouteur de clic pour le bouton Présent
    if (referenceBoutonPresent) {
        referenceBoutonPresent.addEventListener("click", afficherEpoquePresent);
    }

    // Ajout de l'écouteur de clic pour le bouton Passé
    if (referenceBoutonPasse) {
        referenceBoutonPasse.addEventListener("click", afficherEpoquePasse);
    }
}

window.addEventListener("load", setupListeners);