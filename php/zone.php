<?php
session_start();
include '../config/configuration.php';
require_once '../config/securite.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erreur : Identifiant de zone manquant.");
}

$idZone = (int) $_GET['id'];

    $connexion = new PDO($dsn, $user, $password, $options);

    // 1. Récupérer les infos de la zone (prepare pour éviter les injections SQL, recommendé par IA)
    $requete = $connexion->prepare('SELECT * FROM Zone WHERE idZone = :id');
    $requete->execute(['id' => $idZone]);
    $zone = $requete->fetch();

    if (!$zone) {
        die("Erreur : Cette zone n'existe pas.");
    }

    // 2. Récupérer les personnages (Habitants)
    $reqPersos = $connexion->prepare('
        SELECT p.* FROM personnage p 
        JOIN rencontre r ON p.idPerso = r.idPerso 
        WHERE r.idZone = :id
    ');
    $reqPersos->execute(['id' => $idZone]);
    $habitants = $reqPersos->fetchAll();

    // 3. Récupérer les commentaires de cette zone
    $reqComs = $connexion->prepare('
        SELECT c.*, u.nom, u.prenom 
        FROM commentairezone c 
        JOIN utilisateur u ON c.idUtilisateur = u.idUtilisateur 
        WHERE c.idZone = :id 
        ORDER BY c.datePostCommentaireZone DESC
    ');
    $reqComs->execute(['id' => $idZone]);
    $commentaires = $reqComs->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hollow Wiki - <?= htmlspecialchars($zone["nomZone"]) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cormorant+Garamond:wght@300;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../images/flavicon.ico">
</head>
<body>
    <!-- Barre de navigation latérale -->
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
    <!-- Titre de la zone -->
    <header>
        <div class="conteneur-titre-principal">
            <h1 class="titre-hollow"><?= htmlspecialchars($zone["nomZone"]) ?></h1>
            <div class="decoration-sous-titre"></div>
        </div>
    </header>
    <!--Boutons Passé/Présent -->
    <main>
        <section class="presentation">
            <div class="onglets-temporels">
                <button id="bouton-present" class="bouton-onglet actif">Présent</button>
                <button id="bouton-passe" class="bouton-onglet">Passé</button>
            </div>
            <!-- Contenu dynamique en fonction du bouton séléctionné (ici présent) -->
            <div class="conteneur-affichage">
                <div id="section-present" class="epoque-bloc actif">
                    <div class="carte-portail detail">
                        <div class="fond-carte-portail" style="background-image: url('<?= $zone['imgPresent'] ?>');"></div>
                    </div>
                    <section class="texte-presentation">
                        <h2 class="titre-presentation">L'état actuel</h2>
                        <p><?= nl2br(htmlspecialchars($zone["descPresent"])) ?></p>
                    </section>
                </div>
                <!-- Contenu dynamique en fonction du bouton séléctionné (ici passée) -->
                <div id="section-passe" class="epoque-bloc">
                    <div class="carte-portail detail">
                        <div class="fond-carte-portail" style="background-image: url('<?= $zone['imgPassee'] ?>');"></div>
                    </div>
                    <section class="texte-presentation">
                        <h2 class="titre-presentation">Les échos du passé</h2>
                        <p><?= nl2br(htmlspecialchars($zone["descPassee"])) ?></p>
                    </section>
                </div>
            </div>
        </section>
         <!-- Sections pour les personnages présent dans la zones séléctionnés. On utilise la table "rencontre" pour lier
          L'ID de la zone avec les IDs des personnages se trouvant dans celle-ci. -->
        <section class="habitants-zone">
            <div class="conteneur-titre-principal">
                <h2 class="titre-hollow" style="font-size: 2.5rem;">Habitants de la zone</h2>
                <div class="decoration-sous-titre"></div>
            </div>
            <div class="grille-liste">
                <?php foreach ($habitants as $hab) : ?>
                    <a href="personnage.php?id=<?= $hab['idPerso'] ?>" class="carte-vignette">
                        <div class="fond-carte-liste" style="background-image: url('<?= $hab['imgPresent'] ?>');"></div>
                        <div class="surcouche-vignette">
                            <h2><?= htmlspecialchars($hab['nomPerso']) ?></h2>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
         <!-- Section commentaires -->
        <section class="section-commentaires">
            <div class="conteneur-titre-principal" style="text-align: center;">
                <h2 class="titre-hollow" style="font-size: 2.5rem;">Commentaires</h2>
                <div class="decoration-sous-titre"></div>
                 <!-- Bouton pour cacher les commentaires. -->
                <button id="toggle-commentaires" class="bouton-onglet" style="margin-top: 20px;">
                    Masquer les messages
                </button>
            </div>
            <!-- Zone de rédaction de commentaires, si l'utilisateur n'est pas connecté, un message lui 
             demandant de se connceter apparait à la place -->
            <div id="bloc-commentaires-content">
                <?php if (isset($_SESSION['idUtilisateur'])): ?>
                    <div class="conteneur-formulaire">
                        <form action="../scripts/poster_commentaire_zone.php" method="POST">
                            <fieldset>
                                <legend class="titre-formulaire"><h3>Laisser une trace</h3></legend>
                                <?= champCsrf() ?>
                                <input type="hidden" name="idZone" value="<?= $idZone ?>">
                                <div class="groupe-champ">
                                    <label for="contenu">Votre message</label>
                                    <!-- J'ai décidé de forcer certains élements avec un style particlier pour ne pas contredire mon css qui
                                     est commun à toute mes pages. -->
                                    <textarea id="contenu" name="contenu" required rows="4" style="background: #05070a; border: 1px solid #30363d; color: #fff; padding: 12px; width: 100%; box-sizing: border-box;"></textarea>
                                </div>
                                <button type="submit" class="bouton-valider">Publier</button>
                            </fieldset>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="message-connexion" style="text-align: center; padding: 40px; background: rgba(255,255,255,0.05); border: 1px dashed rgba(88, 166, 255, 0.3); max-width: 500px; margin: 0 auto 40px auto; border-radius: 4px;">
                        <p style="font-family: 'Cinzel', serif; font-size: 1.2rem; color: #8b949e;">
                            Veuillez vous <a href="connexion.php" style="color: #58a6ff; text-decoration: none;">connecter</a> pour laisser une trace.
                        </p>
                    </div>
                 <!-- Zone où les commentaires apparaissent -->
                <?php endif; ?>
                <div class="affichage-commentaires" style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
                    <?php if (empty($commentaires)): ?>
                        <p style="text-align: center; font-style: italic; color: #8b949e;">Aucun message n'a encore été gravé ici...</p>
                    <?php else: ?>
                        <?php foreach ($commentaires as $com) : ?>
                            <div class="commentaire-item" style="border-left: 2px solid #58a6ff; padding-left: 20px; margin-bottom: 30px; position: relative;">
                                <span style="color: #58a6ff; font-family: 'Cinzel'; font-size: 1.1rem;">
                                    <?= htmlspecialchars($com['prenom']) ?> <?= htmlspecialchars($com['nom']) ?>
                                </span>
                                <small style="color: #8b949e; margin-left: 15px;">le <?= $com['datePostCommentaireZone'] ?></small>
                                
                                <p style="margin-top: 10px; line-height: 1.6;"><?= nl2br(htmlspecialchars($com['contenuCommentaireZone'])) ?></p>

                                <?php if (isset($_SESSION['idUtilisateur']) && $_SESSION['idUtilisateur'] == $com['idUtilisateur']): ?>
                                    <div style="margin-top: 10px; display: flex; gap: 15px;">
                                        <a href="modifier_commentaire.php?id=<?= $com['idCommentaireZone'] ?>" style="color: #d19a66; text-decoration: none; font-size: 0.9rem; font-family: 'Cinzel';">
                                            [ Modifier ]
                                        </a>
                                        
                                        <form action="../scripts/supprimer_commentaire_zone.php" method="POST" style="margin: 0;">
                                            <?= champCsrf() ?>
                                            <input type="hidden" name="id" value="<?= $com['idCommentaireZone'] ?>">
                                            <button type="submit" style="color: #e06c75; text-decoration: none; font-size: 0.9rem; font-family: 'Cinzel'; background: none; border: 0; padding: 0; cursor: pointer;">
                                                [ Supprimer ]
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <script src="../js/Passee_Present.js"></script>
    <script src="../js/gestion_commentaires.js"></script>
    <script src="../js/animation_lifeblood.js"></script>
</body>
</html>