/* Variables globales pour référencer la zone de l'en-tête */
let referenceHeaderPrincipal;

/**
 * Ajoute la classe d'animation Lifeblood sur tout le header
 */
function activerAnimationLifeblood() {
    referenceHeaderPrincipal.classList.add("lifeblood-actif");
}

/**
 * Retire la classe d'animation Lifeblood du header
 */
function desactiverAnimationLifeblood() {
    referenceHeaderPrincipal.classList.remove("lifeblood-actif");
}

/**
 * Initialise l'écouteur d'événements sur le header complet
 */
function setupListeners() {
    // Cible directement la balise <header>
    referenceHeaderPrincipal = document.querySelector("header");

    if (referenceHeaderPrincipal) {
        referenceHeaderPrincipal.addEventListener("mouseenter", activerAnimationLifeblood);
        referenceHeaderPrincipal.addEventListener("mouseleave", desactiverAnimationLifeblood);
    }
}

window.addEventListener("load", setupListeners);