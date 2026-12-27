<?php
// On inclut les variables de connexion
include '../config/configuration.php';
session_start(); // Démarrer la session pour accéder aux données de l'utilisateur connecté

    $bdd = new PDO($dsn, $user, $password, $options);
    
    // Requête pour récupérer les personnages
    $requete = $bdd->query('SELECT * FROM Personnage ORDER BY nomPerso ASC');
    $habitants = $requete->fetchAll();

// Requête pour récupérer le prenom de l'utilisateur

    $bdd = new PDO($dsn, $user, $password, $options);
    $requete = $bdd->query('SELECT prenom FROM Utilisateur');
    $nomUtilisateur = $requete->fetchAll();
    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hollow Wiki - Les Habitants</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cormorant+Garamond:wght@300;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../images/flavicon.ico">
</head>
<body>
    <!-- Barre de navigation latéral -->
    <nav class="barre-laterale">
        <div class="conteneur-navigation">
            <a href="../index.php" class="logo-navigation">
                <div class="emplacement-logo">
                    <img src="../images/King_Brand.png" alt="King's Brand" loading="lazy">
                </div>
            </a>
            <div class="liens-navigation">
                <a href="zones.php">Zones du Royaume</a>
                <a href="personnages.php">Les Habitants</a>
                <a href="connexion.php" class="bouton-connexion">
                <?php 
                    // On vérifie si le prénom existe dans la session
                    if (isset($_SESSION['prenom'])) {
                        echo htmlspecialchars($_SESSION['prenom']); 
                    } else {
                        echo "Se connecter";
                    }
                ?>
                </a>
            </div>
        </div>
    </nav>
    <header>
        <!-- Titre -->
        <div class="conteneur-titre-principal">
            <h1 class="titre-hollow">Les Habitants</h1>
            <div class="decoration-sous-titre"></div>
        </div>
    </header>
    <main>
        <!-- Introduction -->
        <section class="presentation">
            <p class="texte-presentation">
                Qu'ils soient alliés de passage, protecteurs oubliés ou boss corrompus, 
                chaques âmes de Hallownest portent les cicatrices du passé.
            </p>
        </section>
        <!-- Liste de tout les personnages enregistrés dans la BDD -->
        <div class="grille-liste">
            <?php foreach ($habitants as $habitant) : ?>
                <a href="personnage.php?id=<?= $habitant['idPerso'] ?>" class="carte-vignette">
                    <div class="fond-carte-liste" loading=lazy style="background-image: url('<?= $habitant['imgPresent'] ?>');"></div>
                    <div class="surcouche-vignette">
                       <h2><?= htmlspecialchars($habitant['nomPerso']) ?></h2>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </main>
    <footer>
        <p>2026 Hollow Wiki MMI - Inspiré par Team Cherry</p>
    </footer>
<!-- Animation pour le header (Lifeblood) -->
<script src="../js/animation_lifeblood.js"></script>
</body>
</html>