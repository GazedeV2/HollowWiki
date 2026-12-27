<?php
include 'config/configuration.php';
session_start(); // Démarrer la session pour accéder aux données de l'utilisateur connecté

    $bdd = new PDO($dsn, $user, $password, $options);
    $requete = $bdd->query('SELECT prenom FROM utilisateur');
    $nomUtilisateur = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hollow Wiki - Accueil</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cormorant+Garamond:wght@300;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="images/flavicon.ico">
</head>
<body>
    <!-- Barre de navigation latérale -->
    <nav class="barre-laterale">
        <div class="conteneur-navigation">
            <a href="index.php" class="logo-navigation">
                <div class="emplacement-logo">
                    <img src="images/King_Brand.png" alt="King's Brand" loading="lazy">
                </div>
            </a>
            <div class="liens-navigation">
                <a href="php/zones.php">Zones du Royaume</a>
                <a href="php/personnages.php">Les Habitants</a>
                <a href="php/connexion.php" class="bouton-connexion">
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
        <div class="contenu-en-tete">
            <div class="conteneur-titre-principal">
                <div class="decoration ligne-gauche"></div>
                <h1 class="titre-hollow">Hollow Wiki</h1>
                <div class="decoration-sous-titre"></div>
            </div>
        </div>
    </header>

    <main>
        <!-- Introduction -->
        <section class="presentation">
            <h2 class="titre-presentation">Hollownest</h2>
            <p class="texte-presentation">
                Au cœur des profondeurs se dresse Hallownest, un royaume antique et vaste,
                autrefois florissant, désormais figé dans un déclin éternel. Entre ses cavernes
                tortueuses et ses cités silencieuses, les échos d'une gloire passée murmurent
                encore sous le poids d'une infection dévorante.
            </p>
            <p class="accroche-presentation">Explorons les ruines de ce royaume oublié.</p>
        </section>
        <!-- Les deux cartes menant vers personnages.php et zones.php -->
        <div class="conteneur-cartes">
            <a href="php/zones.php" class="carte">
                <div class="fond-carte" style="background-image: url('images/zones.png');" loading="lazy"></div>
                <div class="surcouche-carte">
                    <h2 class="titre-carte">Zones du Royaume</h2>
                    <p class="description-carte">Explorez les paysages oubliés et découvrez leur histoire.</p>
                    <span class="lien-carte">Entrer dans les ruines →</span>
                </div>
            </a>

            <a href="php/personnages.php" class="carte">
                <div class="fond-carte" style="background-image: url('images/personnages.jpg');" loading="lazy"></div>
                <div class="surcouche-carte">
                    <h2 class="titre-carte">Les Habitants</h2>
                    <p class="description-carte">Rencontrez les âmes qui hantent encore ces lieux.</p>
                    <span class="lien-carte">Écouter leurs récits →</span>
                </div>
            </a>
        </div>
    </main>

    <footer>
        <p>2026 Hollow Wiki MMI - Inspiré par Team Cherry</p>
    </footer>
<!-- Animation pour le header (Lifeblood) -->
<script src="js/animation_lifeblood.js"></script>
</body>

</html>