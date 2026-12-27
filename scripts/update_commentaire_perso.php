<?php
session_start();
require_once '../config/configuration.php';
require_once '../config/securite.php';
exigerConnexion();
verifierCsrf();

if (isset($_POST['idCommentaire'], $_POST['nouveauContenu'], $_SESSION['idUtilisateur'])) {
    try {
        $connexion = new PDO($dsn, $user, $password, $options);
        //prepare pour éviter les injections SQL, recommendé par IA
        $requete = $connexion->prepare("UPDATE commentairepersonnage SET contenuCommentairePersonnage = :txt WHERE idCommentairePersonnage = :id AND idUtilisateur = :user");
        $requete->execute([
            'txt'  => $_POST['nouveauContenu'],
            'id'   => (int) $_POST['idCommentaire'],
            'user' => $_SESSION['idUtilisateur']
        ]);
        
        // On redirige vers la zone
        header('Location: ../php/personnages.php'); 
        exit();
    } catch (Exception $e) { die($e->getMessage()); }
}