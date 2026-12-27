<?php
// Fonctions de sécurité partagées. À inclure après session_start().

// Jeton CSRF : une valeur secrète propre à la session, ajoutée à chaque formulaire.
// Un autre site ne la connaît pas, il ne peut donc pas envoyer un formulaire à la place de l'utilisateur.
function jetonCsrf()
{
    if (empty($_SESSION['jeton_csrf'])) {
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton_csrf'];
}

// Champ caché à placer dans chaque formulaire POST
function champCsrf()
{
    return '<input type="hidden" name="jeton_csrf" value="' . jetonCsrf() . '">';
}

// À appeler au début de chaque script qui traite un formulaire
function verifierCsrf()
{
    $jeton = $_POST['jeton_csrf'] ?? '';
    if (!is_string($jeton) || !hash_equals(jetonCsrf(), $jeton)) {
        http_response_code(403);
        die("Formulaire expiré ou invalide. Revenez à la page précédente et réessayez.");
    }
}

// Renvoie vers la page de connexion si l'utilisateur n'est pas connecté
function exigerConnexion()
{
    if (!isset($_SESSION['idUtilisateur'])) {
        header('Location: ../php/connexion.php');
        exit();
    }
}
