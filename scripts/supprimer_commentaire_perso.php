<?php
session_start();
require_once '../config/configuration.php';
require_once '../config/securite.php';
exigerConnexion();

// On vérifie qu'on a un ID
if (!isset($_POST['id'])) {
    header('Location: ../index.php');
    exit();
}

verifierCsrf();

try {
    $connexion = new PDO($dsn, $user, $password, $options);
    
    // On vérifie l'ID du com ET l'ID de l'utilisateur pour la sécurité
    //prepare pour éviter les injections SQL, recommendé par IA
    $requete = $connexion->prepare("DELETE FROM commentairepersonnage WHERE idCommentairePersonnage = :idCom AND idUtilisateur = :idUser");
    $requete->execute([
        'idCom'  => (int) $_POST['id'],
        'idUser' => $_SESSION['idUtilisateur']
    ]);

    // On redirige vers la page d'où l'on vient
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}