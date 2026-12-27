<?php
session_start();
require_once '../config/configuration.php';
require_once '../config/securite.php';
verifierCsrf();

if (!empty($_POST['mailConnexion']) && !empty($_POST['mdpConnexion'])) {
    
    $mailSaisi = $_POST['mailConnexion'];
    $mdpSaisi = $_POST['mdpConnexion'];

    try {
        $connexion = new PDO($dsn, $user, $password, $options);

        // 1. On cherche l'utilisateur par son email
        $requete = $connexion->prepare("SELECT * FROM utilisateur WHERE email = :m"); 
        $requete->execute([':m' => $mailSaisi]);
        $utilisateur = $requete->fetch();

        if ($utilisateur) {
            // 2. On vérifie le mot de passe saisi avec le hachage enregistré
            if (password_verify($mdpSaisi, $utilisateur['mdp'])) {
                
                session_regenerate_id(true); // Nouvel identifiant de session après la connexion
                $_SESSION['idUtilisateur'] = $utilisateur['idUtilisateur'];
                $_SESSION['prenom'] = $utilisateur['prenom'];
                
                header('Location: ../index.php'); // Retour à l'accueil
                exit();
            } else {
                // Erreur 1 : Mot de passe incorrect
                header('Location: ../php/connexion.php?error=1');
                exit();
            }
        } else {
            // Erreur 2 : Email non trouvé
            header('Location: ../php/connexion.php?error=2');
            exit();
        }
        
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
} else {
    header('Location: ../php/connexion.php');
    exit();
}