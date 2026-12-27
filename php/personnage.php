<?php
include '../config/configuration.php';
session_start();
require_once '../config/securite.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erreur : Identifiant de personnage manquant.");
}

$idPerso = (int) $_GET['id'];

try {
    $connexion = new PDO($dsn, $user, $password, $options);

    // 1. Récupérer les infos du personnage (prepare pour éviter les injections SQL, recommendé par IA)
    $requete = $connexion->prepare('SELECT * FROM Personnage WHERE idPerso = :id');
    $requete->execute(['id' => $idPerso]);
    $personnage = $requete->fetch();

    if (!$personnage) {
        die("Erreur : Ce personnage n'existe pas.");
    }

    // 2. Récupérer les commentaires de ce personnage
    $reqComs = $connexion->prepare('
        SELECT c.*, u.nom, u.prenom 
        FROM commentairepersonnage c 
        JOIN utilisateur u ON c.idUtilisateur = u.idUtilisateur 
        WHERE c.idPerso = :id 
        ORDER BY c.datePostCommentairePersonnage DESC
    ');
    $reqComs->execute(['id' => $idPerso]);
    $commentaires = $reqComs->fetchAll();

    // 3. Récupérer le prenom de l'utilisateur pour la barre de navigation
    $bdd = new PDO($dsn, $user, $password, $options);
    $requete = $bdd->query('SELECT prenom FROM utilisateur');
    $nomUtilisateur = $requete->fetchAll();
} 

catch (PDOException $e) {
    die('Erreur : ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hollow Wiki - <?= htmlspecialchars($personnage["nomPerso"]) ?></title>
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
    <!-- Le titre de la page correspond au nom du personnage dont l'ID est séléctionné -->
    <header>
        <div class="conteneur-titre-principal">
            <h1 class="titre-hollow"><?= htmlspecialchars($personnage["nomPerso"]) ?></h1>
            <div class="decoration-sous-titre"></div>
        </div>
    </header>
    <!--Boutons Présent/Passé -->
    <main>
        <section class="presentation">
            <div class="onglets-temporels">
                <button id="bouton-present" class="bouton-onglet actif">Présent</button>
                <button id="bouton-passe" class="bouton-onglet">Passé</button>
            </div>
            <!-- Contenu correspondant au personnage (ici la zone Présent) -->
            <div class="conteneur-affichage">
                <div id="section-present" class="epoque-bloc actif">
                    <div class="carte-portail detail">
                        <div class="fond-carte-portail" loading=lazy style="background-image: url('<?= $personnage['imgPresent'] ?>');"></div>
                    </div>
                    <section class="texte-presentation">
                        <h2 class="titre-presentation">Biographie</h2>
                        <p><?= nl2br(htmlspecialchars($personnage["histPresent"])) ?></p> <!-- nl2br permet d'enlever les <br></br> présent dans le texte original -->
                    </section>
                </div>
                <!-- Contenu correspondant au personnage (ici la zone Passée) -->
                <div id="section-passe" class="epoque-bloc">
                    <div class="carte-portail detail">
                        <div class="fond-carte-portail" loading=lazy style="background-image: url('<?= $personnage['imgPassee'] ?>');"></div>
                    </div>
                    <section class="texte-presentation">
                        <h2 class="titre-presentation">Les récits d'autrefois</h2>
                        <p><?= nl2br(htmlspecialchars($personnage["histPassee"])) ?></p> <!-- nl2br permet d'enlever les <br></br> présent dans le texte original -->
                    </section>
                </div>
            </div>
        </section>
        <!-- Section commentaires -->
        <section class="section-commentaires">
        <div class="conteneur-titre-principal">
            <h2 class="titre-hollow" style="font-size: 2.5rem;">Commentaires</h2>
            <div class="decoration-sous-titre"></div>
            <!-- Bouton pour masquer les commentaires -->
            <button id="toggle-commentaires" class="bouton-onglet" style="margin-top: 20px;">
                Masquer les messages
            </button>
        </div>
        <!-- Section rédaction des commentaires, si l'utilisateur n'est pas connecter, la page 
         lui envoi un message lui demandant de le faire -->
       <div id="bloc-commentaires-content">
        <?php if (isset($_SESSION['idUtilisateur'])): ?>
        <div class="conteneur-formulaire">
        <form action="../scripts/poster_commentaire_perso.php" method="POST">
            <fieldset>
                <legend class="titre-formulaire"><h3>Laisser une trace</h3></legend>
                
                <?= champCsrf() ?>
                <input type="hidden" name="idPerso" value="<?= $idPerso ?>">
                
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
                <div style="text-align: center; padding: 40px; background: rgba(255,255,255,0.05); border: 1px dashed rgba(88, 166, 255, 0.3); max-width: 500px; margin: 0 auto 40px auto; border-radius: 4px;">
                    <p style="font-family: 'Cinzel', serif; font-size: 1.2rem; color: #8b949e;">
                        Veuillez vous <a href="connexion.php" style="color: #58a6ff; text-decoration: none; border-bottom: 1px solid #58a6ff;">connecter</a> pour laisser une trace dans ces lieux.
                    </p>
                </div>
            <?php endif; ?>
            <!-- Commentaires : -->
            <div class="affichage-commentaires" style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
                <?php if (empty($commentaires)): ?>
                    <p style="text-align: center; font-style: italic; color: #8b949e;">Aucun message n'a encore été gravé ici...</p>
                <?php else: ?>
                    <?php foreach ($commentaires as $com) : ?>
                        <div class="commentaire-item" style="border-left: 2px solid #58a6ff; padding-left: 20px; margin-bottom: 30px;">
                            <span style="color: #58a6ff; font-family: 'Cinzel'; font-size: 1.1rem;">
                                <?= htmlspecialchars($com['prenom']) ?> <?= htmlspecialchars($com['nom']) ?>
                            </span>
                            <small style="color: #8b949e; margin-left: 15px;">le <?= $com['datePostCommentairePersonnage'] ?></small>
                            
                            <p style="margin-top: 10px; line-height: 1.6;"><?= nl2br(htmlspecialchars($com['contenuCommentairePersonnage'])) ?></p>
                            <!-- L'utilisateur peut modifier ou supprimer ses propres commentaires -->
                            <?php if (isset($_SESSION['idUtilisateur']) && $_SESSION['idUtilisateur'] == $com['idUtilisateur']): ?>
                                <div style="margin-top: 10px; display: flex; gap: 15px;">
                                    <a href="modifier_commentaire_perso.php?id=<?= $com['idCommentairePersonnage'] ?>" style="color: #d19a66; text-decoration: none; font-size: 0.9rem; font-family: 'Cinzel';">
                                        [ Modifier ]
                                    </a>
                                    
                                    <form action="../scripts/supprimer_commentaire_perso.php" method="POST" style="margin: 0;">
                                        <?= champCsrf() ?>
                                        <input type="hidden" name="id" value="<?= $com['idCommentairePersonnage'] ?>">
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
    </section>
</main>
<!-- Animation LifeBlood pour le header -->
<script src="../js/animation_lifeblood.js"></script>
<!-- Script pour Passée/Présent-->
<script src="../js/Passee_Present.js"></script>
<!-- Script pour la gestion des commentaires -->
<script src="../js/gestion_commentaires.js"></script>
</body>
</html>