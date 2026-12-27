<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once("../config/configuration.php");
require_once '../config/securite.php';
verifierCsrf();

try {
    $connexion = new PDO($dsn, $user, $password, $options);

    // Correction de la récupération des données
    $nom = $_POST["nom"] ?? null;
    $prenom = $_POST["prenom"] ?? null;
    $mail = $_POST["mail"] ?? null;
    $mdpRaw = $_POST["mdp"] ?? null; 

    if ($mdpRaw) {
        $mdp = password_hash($mdpRaw, PASSWORD_DEFAULT); // Hachage salé du mot de passe

        // Requête d'insertion
        $requeteprep = $connexion->prepare('INSERT INTO utilisateur(nom, prenom, email, mdp) VALUES (:nom, :prenom, :mail, :mdp)');
        $requeteprep->bindValue(':nom', $nom, PDO::PARAM_STR);
        $requeteprep->bindValue(':prenom', $prenom, PDO::PARAM_STR);
        $requeteprep->bindValue(':mail', $mail, PDO::PARAM_STR);
        $requeteprep->bindValue(':mdp', $mdp, PDO::PARAM_STR);

        $requeteprep->execute();

        //Récupère l'ID qui vient d'être créé et on l'ouvre dans la Session
        $id_nouvel_utilisateur = $connexion->lastInsertId();
        
        session_regenerate_id(true); // Nouvel identifiant de session après la connexion
        $_SESSION['idUtilisateur'] = $id_nouvel_utilisateur;
        $_SESSION['prenom'] = $prenom;
        
        // Redirection vers l'accueil
        header("Location: ../index.php");
        exit();
    } else {
        die("Erreur : Mot de passe manquant.");
    }

} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>