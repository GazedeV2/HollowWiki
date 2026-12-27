<?php
include '../config/configuration.php';
session_start(); 
require_once '../config/securite.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hollow Wiki - Connexion</title>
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
                    <img src="../images/King_Brand.png" alt="King's Brand">
                </div>
            </a>
            <div class="liens-navigation">
                <a href="zones.php">Zones du Royaume</a>
                <a href="personnages.php">Les Habitants</a>
                <a href="connexion.php" class="bouton-connexion">
                <?php // On vérifie si le prénom existe dans la session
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
                <h1 class="titre-hollow">Connexion</h1>
                <div class="decoration ligne-droite"></div>
                <div class="decoration-sous-titre"></div>
            </div>
        </div>
    </header>

    <main>
        <section class="presentation">
            <!-- Si l'utilisateur est déjà connecter, la page lui propose de se déconnecter -->
            <?php if (isset($_SESSION['idUtilisateur'])): ?>
                <div class="conteneur-formulaire">
                    <fieldset>
                        <legend class="titre-formulaire"><h3>Votre Session</h3></legend>
                        <p style="text-align:center; margin-bottom: 25px; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                            Vous êtes actuellement explorateur sous le nom de <strong><?= htmlspecialchars($_SESSION['prenom']) ?></strong>.
                        </p>
                        
                        <div style="text-align: center;">
                            <a href="../scripts/deconnexion.php" class="bouton-valider" style="text-decoration: none; display: inline-block;">
                                Se Déconnecter
                            </a>
                        </div>
                    </fieldset>
                </div>
            <!-- Sinon, l'utilisateur a accès à un formulaire d'inscription et de connexion -->
            <?php else: ?>
                <div class="conteneur-formulaire">
                    <fieldset>
                        <legend class="titre-formulaire"><h3>Formulaire d'inscription</h3></legend>
                        <form method="post" action="../scripts/ajouterUtilisateur.php">
                            <?= champCsrf() ?>
                            <div class="groupe-champ">
                                <label for="nom">Nom</label>
                                <input type="text" id="nom" name="nom" maxlength="20" required>
                            </div>
                            <div class="groupe-champ">
                                <label for="prenom">Prénom</label>
                                <input type="text" id="prenom" name="prenom" maxlength="20" required>
                            </div>
                            <div class="groupe-champ">
                                <label for="mail">Mail</label>
                                <input type="email" id="mail" name="mail" maxlength="40" required>
                            </div>
                            <div class="groupe-champ">
                                <label for="mdp">Mot de passe</label>
                                <input type="password" id="mdp" name="mdp" minlength="8" maxlength="50" required>
                            </div>
                            <button type="submit" class="bouton-valider">S'inscrire</button>
                        </form>
                    </fieldset>
                    <fieldset style="margin-top:50px">
                        <legend class="titre-formulaire"><h3>Formulaire de connexion</h3></legend>
                        <form method="post" action="../scripts/connecterUtilisateur.php">
                            <?= champCsrf() ?>
                            <div class="groupe-champ">
                                <label for="mail">Mail</label>
                                <input type="email" id="mailConnexion" name="mailConnexion" required>
                            </div>
                            <div class="groupe-champ">
                                <label for="mdp">Mot de passe</label>
                                <input type="password" id="mdpConnexion" name="mdpConnexion" minlength="8" required>
                            </div>
                            <button type="submit" class="bouton-valider">Se Connecter</button>
                        </form>
                    </fieldset>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>2026 Hollow Wiki MMI - Inspiré par Team Cherry</p>
    </footer>
<!-- Animation Lifeblood pour le header -->
<script src="../js/animation_lifeblood.js"></script>
</body>
</html>