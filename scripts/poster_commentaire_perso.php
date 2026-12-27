<?php
session_start();
include '../config/configuration.php';
require_once '../config/securite.php';
exigerConnexion();
verifierCsrf();

// 1. Vérification des données reçues
if (isset($_POST['idPerso'], $_POST['contenu']) && !empty($_POST['contenu'])) {
    
    try {
        $connexion = new PDO($dsn, $user, $password, $options);

        // 2. L'auteur est toujours l'utilisateur connecté
        $idUser = $_SESSION['idUtilisateur'];
        
        $idPerso = (int) $_POST['idPerso'];
        $message = $_POST['contenu'];

        // 3. Requête d'insertion
        $sql = "INSERT INTO commentairePersonnage (contenuCommentairePersonnage, datePostCommentairePersonnage, idPerso, idUtilisateur) 
                VALUES (:contenu, NOW(), :idPerso, :idUser)";
        //prepare pour éviter les injections SQL, recommendé par IA
        $requete = $connexion->prepare($sql);
        $requete->execute([
            'contenu' => $message,
            'idPerso'  => $idPerso,
            'idUser'  => $idUser
        ]);

        header("Location: ../php/personnage.php?id=" . $idPerso);
        exit();

    } catch (PDOException $e) {
        die('Erreur lors de l\'enregistrement : ' . $e->getMessage());
    }
} else {
    // Si les données sont manquantes, on renvoie simplement à la liste des personnages
    header("Location: ../php/personnages.php");
    exit();
}