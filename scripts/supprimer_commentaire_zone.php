<?php
session_start();
require_once '../config/configuration.php';
require_once '../config/securite.php';
exigerConnexion();

if (!isset($_POST['id'])) {
    header('Location: ../index.php');
    exit();
}

$idCom = (int) $_POST['id'];
$idUser = $_SESSION['idUtilisateur'];

verifierCsrf();

try {
    $connexion = new PDO($dsn, $user, $password, $options);

    // On ajoute 'idUtilisateur = :idUser' dans le WHERE pour empêcher quelqu'un 
    // de supprimer le message d'un autre en changeant juste l'ID dans l'URL.

    //prepare pour éviter les injections SQL, recommendé par IA
    $requete = $connexion->prepare("DELETE FROM commentairezone WHERE idCommentaireZone = :idCom AND idUtilisateur = :idUser");
    $requete->execute([
        'idCom' => $idCom,
        'idUser' => $idUser
    ]);

    // Retour à la page précédente (la zone)
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}