<?php
session_start(); // Ouvre la session pour pouvoir la fermer
session_unset(); // Vide toutes les variables ($_SESSION['prenom'], etc.)
session_destroy(); // Détruit la session sur le serveur

// Redirection vers l'accueil ou la page de connexion
header("Location: ../index.php");
exit();
?>