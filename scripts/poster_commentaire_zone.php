<?php
session_start();
include '../config/configuration.php';
require_once '../config/securite.php';
exigerConnexion();
verifierCsrf();

// 1. Vérification des données reçues
if (isset($_POST['idZone'], $_POST['contenu']) && !empty($_POST['contenu'])) {
    
    try {
        $connexion = new PDO($dsn, $user, $password, $options);

        // 2. L'auteur est toujours l'utilisateur connecté
        $idUser = $_SESSION['idUtilisateur'];
        
        $idZone = (int) $_POST['idZone'];
        $message = $_POST['contenu'];

        // 3. Requête d'insertion
        $sql = "INSERT INTO commentairezone (contenuCommentaireZone, datePostCommentaireZone, idZone, idUtilisateur) 
                VALUES (:contenu, NOW(), :idZone, :idUser)";
        //prepare pour éviter les injections SQL, recommendé par IA
        $requete = $connexion->prepare($sql);
        $requete->execute([
            'contenu' => $message,
            'idZone'  => $idZone,
            'idUser'  => $idUser
        ]);

        header("Location: ../php/zone.php?id=" . $idZone);
        exit();

    } catch (PDOException $e) {
        die('Erreur lors de l\'enregistrement : ' . $e->getMessage());
    }
} else {
    // Si les données sont manquantes, on renvoie simplement à la liste des zones
    header("Location: ../php/zones.php");
    exit();
}