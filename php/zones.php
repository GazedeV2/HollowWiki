<?php
include '../config/configuration.php';
session_start();

// 1. On récupère les infos des zones de la BDD

    $bdd = new PDO($dsn, $user, $password, $options);
    $requete = $bdd->query('SELECT * FROM Zone ORDER BY nomZone ASC');
    $zones = $requete->fetchAll();

// 2. On récupère le prénom de l'utilisateur dans la BDD, pour la navigation latéral

    $bdd = new PDO($dsn, $user, $password, $options);
    $requete = $bdd->query('SELECT prenom FROM Utilisateur');
    $nomUtilisateur = $requete->fetchAll();
    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hollow Wiki - Zones du Royaume</title>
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
            <h1 class="titre-hollow">Le Royaume</h1>
            <div class="decoration-sous-titre"></div>
        </div>
    </header>
    <main>
        <!-- Introduction -->
    <section class="presentation">
        <p class="texte-presentation">
            Explorez les vastes étendues d'Hallownest...
        </p>
    </section>
    <!-- Liste de toutes zones de la BDD -->
    <div class="grille-liste">
        <?php foreach ($zones as $zone) : ?>
            <a href="zone.php?id=<?= $zone['idZone'] ?>" class="carte-vignette">
                <div class="fond-carte-liste" loading=lazy style="background-image: url('<?= $zone['imgPresent'] ?>');"></div>
                <div class="surcouche-vignette">
                    <h2><?= htmlspecialchars($zone['nomZone']) ?></h2>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</main>
<footer>
    <p>2026 Hollow Wiki MMI - Inspiré par Team Cherry</p>
</footer>
<!-- Animation Lifeblood poour le header -->
<script src="../js/animation_lifeblood.js"></script>
</body>
</html>