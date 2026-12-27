<?php
session_start();
require_once '../config/configuration.php';
require_once '../config/securite.php';

if (!isset($_SESSION['idUtilisateur']) || !isset($_GET['id'])) {
    header('Location: connexion.php');
    exit();
}

$idCom = (int) $_GET['id'];
// prepare pour éviter les injections SQL, recommendé par IA)
try {
    $connexion = new PDO($dsn, $user, $password, $options);
    $requete = $connexion->prepare("SELECT * FROM commentairezone WHERE idCommentaireZone = :id");
    $requete->execute(['id' => $idCom]);
    $com = $requete->fetch();

    // Sécurité : si le commentaire n'existe pas ou n'appartient pas à l'utilisateur, donné par l'IA.
    if (!$com || $com['idUtilisateur'] != $_SESSION['idUtilisateur']) {
        die("Accès refusé.");
    }
} catch (Exception $e) { die($e->getMessage()); }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hollow Wiki - Modifier Commentaire</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../images/flavicon.ico">
</head>
<body>
    <main style="padding: 100px 20px;">
        <div class="conteneur-formulaire">
            <fieldset>
                <legend class="titre-formulaire"><h3>Modifier votre message</h3></legend>
                <form action="../scripts/update_commentaire.php" method="POST">
                    <?= champCsrf() ?>
                    <input type="hidden" name="idCommentaire" value="<?= $idCom ?>">
                    <div class="groupe-champ">
                        <textarea name="nouveauContenu" rows="6" style="width:100%; background:#05070a; color:white; padding:15px; border:1px solid #58a6ff;"><?= htmlspecialchars($com['contenuCommentaireZone']) ?></textarea>
                    </div>
                    <button type="submit" class="bouton-valider">Enregistrer les changements</button>
                    <a href="javascript:history.back()" style="display:block; text-align:center; color:#8b949e; margin-top:15px; text-decoration:none;">Annuler</a>
                </form>
            </fieldset>
        </div>
    </main>
</body>
</html>