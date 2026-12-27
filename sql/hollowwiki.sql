-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 26 mars 2026 à 09:31
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hollowwiki`
--

-- --------------------------------------------------------

--
-- Structure de la table `commentairepersonnage`
--

CREATE TABLE `commentairepersonnage` (
  `idCommentairePersonnage` int(11) NOT NULL,
  `contenuCommentairePersonnage` text NOT NULL,
  `datePostCommentairePersonnage` datetime DEFAULT current_timestamp(),
  `idUtilisateur` int(4) NOT NULL,
  `idPerso` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commentairepersonnage`
--

INSERT INTO `commentairepersonnage` (`idCommentairePersonnage`, `contenuCommentairePersonnage`, `datePostCommentairePersonnage`, `idUtilisateur`, `idPerso`) VALUES
(4, 'Mère...', '2026-03-25 09:22:10', 17, 14),
(5, 'Merci pour votre fleur, ma Reine.', '2026-03-25 09:22:37', 17, 11),
(6, 'SHAW ! ADINO ! GIT GUD !', '2026-03-25 09:22:59', 17, 4),
(7, 'Ne ne vous mettez plus jamais en travers de mon chemin.', '2026-03-25 09:23:37', 17, 32),
(8, 'C\'est @TheKnight82 !', '2026-03-25 09:24:20', 17, 8),
(9, 'Je vous tolère ici, Quirrel.', '2026-03-25 09:24:58', 17, 5),
(10, '...', '2026-03-25 09:29:03', 18, 4),
(11, '...', '2026-03-25 09:29:14', 18, 9),
(12, '...', '2026-03-25 09:29:46', 18, 21),
(13, '...', '2026-03-25 09:30:04', 18, 34),
(14, '...', '2026-03-25 09:30:24', 18, 33),
(15, '... :)', '2026-03-25 09:30:42', 18, 8),
(16, 'Sortez de mon royaume, Grimm.', '2026-03-25 09:35:21', 19, 24),
(17, '<3', '2026-03-25 09:35:43', 19, 11),
(18, 'Désolé mon enfant.', '2026-03-25 09:36:16', 19, 9),
(19, 'Un chef d\'œuvre !', '2026-03-25 09:36:33', 19, 36),
(20, 'Je suis un Wyrm, pas un ver de terre !', '2026-03-25 09:37:03', 19, 10),
(21, 'N\'allez jamais vers la lumière, mes enfants. Sauf vous, réceptacles.', '2026-03-25 09:37:51', 19, 21);

-- --------------------------------------------------------

--
-- Structure de la table `commentairezone`
--

CREATE TABLE `commentairezone` (
  `idCommentaireZone` int(4) NOT NULL,
  `contenuCommentaireZone` text NOT NULL,
  `datePostCommentaireZone` datetime DEFAULT current_timestamp(),
  `idUtilisateur` int(4) NOT NULL,
  `idZone` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commentairezone`
--

INSERT INTO `commentairezone` (`idCommentaireZone`, `contenuCommentaireZone`, `datePostCommentaireZone`, `idUtilisateur`, `idZone`) VALUES
(14, 'Cet endroit me procure toujours tellement de souvenirs...', '2026-03-25 09:17:10', 17, 14),
(15, 'Seuls les forts méritent de passer.', '2026-03-25 09:18:31', 17, 11),
(16, 'Ma Terre-Natale, vous devez tester la soupe d\'insectes écrasés, un délice !', '2026-03-25 09:19:26', 17, 12),
(17, 'Désolé pour ton frère @TheKnight82 RIP', '2026-03-25 09:20:38', 17, 4),
(18, 'Ew', '2026-03-25 09:20:57', 17, 13),
(19, '...', '2026-03-25 09:27:47', 18, 15),
(20, '...', '2026-03-25 09:28:08', 18, 17),
(21, '...', '2026-03-25 09:28:24', 18, 16),
(22, '...', '2026-03-25 09:28:34', 18, 4),
(23, 'N\'allez pas si bas, seul mon palais vaut le détour, il n\'y a rien d\'autre à voir ! Ok ??', '2026-03-25 09:33:45', 19, 15),
(24, '@Lurien21, désolé pour le repos éternel !', '2026-03-25 09:34:52', 19, 10),
(25, 'Mon beau palais ! Tout le monde aime les scies circulaires pas vrai ?', '2026-03-25 09:38:54', 19, 16),
(26, 'Un jardin rien que pour vous, ma Reine.', '2026-03-25 09:39:25', 19, 7),
(27, 'Je n\'aime pas les araignées. Ne me parlez pas d\'Herrah !', '2026-03-25 09:41:40', 19, 12),
(28, 'No cost too great.', '2026-03-25 09:42:14', 19, 17);

-- --------------------------------------------------------

--
-- Structure de la table `personnage`
--

CREATE TABLE `personnage` (
  `idPerso` int(3) NOT NULL,
  `nomPerso` varchar(25) NOT NULL,
  `histPassee` text DEFAULT NULL,
  `histPresent` text DEFAULT NULL,
  `imgPassee` varchar(40) DEFAULT NULL,
  `imgPresent` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personnage`
--

INSERT INTO `personnage` (`idPerso`, `nomPerso`, `histPassee`, `histPresent`, `imgPassee`, `imgPresent`) VALUES
(1, 'Mato', 'Disciple fidèle du Grand Maître d\'Aiguillon, Mato s\'est retiré dans les hauteurs pour méditer sur l\'art du combat et la loyauté fraternelle.', 'Maître d\'Aiguillon vivant reclus dans sa cabane des falaises, il enseigne l\'Art de l\'Entaille Cyclone au Chevalier, cherchant un digne successeur.', '../images/mato_jeune.png', '../images/mato_present.png'),
(2, 'L\'Ancien', 'Simple citoyen d\'une ville autrefois vibrante, il a vu ses amis et voisins descendre un à un dans le puits, séduits par les promesses de gloire.', 'Le plus vieux résident de Dirtmouth et le dernier témoin de son déclin. Il accueille les voyageurs avec sagesse et mélancolie depuis son banc.', '../images/ancien_jeune.png', '../images/ancien_present.png'),
(3, 'Cornifer', 'Explorateur passionné, il a parcouru chaque recoin d\'Hallownest avant l\'Infection pour en tracer les premières cartes officielles.', 'Toujours en quête de nouvelles zones à cartographier malgré le danger, on le trouve souvent fredonnant dans les recoins les plus sombres.', '../images/cornifer_passee.png', '../images/cornifer_present.png'),
(4, 'Hornet', 'Fille d\'Herrah la Bête et du Roi Pâle, née d\'un pacte pour sauver le royaume. Elle fut élevée dans la cour avant la chute de la capitale.', 'Sentinelle agile et protectrice des ruines d\'Hallownest. Elle teste la force de ceux qui souhaitent lever les sceaux du royaume.', '../images/hornet_enfant.jpg', '../images/hornet_present.png'),
(5, 'Quirrel', 'Apprenti dévoué de Monomon l\'Érudite, il quitta le royaume en emportant un secret crucial pour la survie des Archives.', 'Vagabond amnésique attiré par les échos de son passé. Il explore les ruines avec une curiosité enfantine avant de retrouver sa mémoire.', '../images/quirrel_archives.png', '../images/quirrel_present.png'),
(6, 'Zote', 'Voyageur imbu de lui-même, il a quitté sa terre natale pour prouver sa valeur et accomplir ses 57 préceptes de chevalerie.', 'Guerrier maladroit souvent pris au piège par les monstres du royaume. Il ne cesse de vanter ses exploits imaginaires une fois secouru.', '../images/zote_gloire.png', '../images/zote_present.png'),
(7, 'Sheo', 'Ancien Maître d\'Aiguillon légendaire, il a déposé les armes après avoir réalisé que la perfection du combat ne le comblait plus.', 'Artiste paisible retiré dans la verdure de Vertchemin. Il consacre désormais son existence à la peinture et à la création artistique.', '../images/sheo_maitre.png', '../images/sheo_peintre.png'),
(8, 'Le Chevalier', 'Né des entrailles des Abysses, il est l\'un des nombreux Vaisseaux créés par le Roi Pâle et la Dame Blanche. Jugé \"impur\" et rejeté dans le gouffre, il parvint à s\'échapper du royaume avant sa chute.', 'Attiré par l\'appel des sceaux qui se brisent, il revient à Hallownest sans souvenirs. Porteur d\'une volonté de vide, il explore les ruines pour accomplir ou briser le destin du royaume.', '../images/chevalier_abysses.png', '../images/chevalier_present.png'),
(9, 'Le Hollow Knight', 'Choisi parmi des milliers pour sa pureté supposée, il fut élevé au Palais Blanc et entraîné par le Roi Pâle pour devenir le réceptacle ultime capable de contenir la Radiance.', 'Enchaîné au cœur de l\'Œuf Noir, son corps est ravagé par l\'Infection qu\'il ne peut plus contenir. Il attend l\'arrivée d\'un successeur ou la fin de son tourment.', '../images/hollow_knight_jeune.png', '../images/hollow_knight_infecte.png'),
(10, 'Le Roi Pâle', 'Ancien Wyrm ayant pris une forme plus petite pour régner, il offrit la conscience aux insectes et bâtit Hallownest. Son ambition n\'avait d\'égale que sa crainte de la lumière ancienne.', 'Disparu avec son palais, on ne trouve plus de lui qu\'une carcasse desséchée siégeant sur un trône de rêve, laissant derrière lui un royaume en ruines et des milliers de fils sacrifiés.', '../images/roi_pale_wyrm.jpg', '../images/roi_pale_mort.png'),
(11, 'La Dame Blanche', 'Reine d\'Hallownest et Être Supérieur à la croissance débordante. Elle a partagé le trône avec le Roi Pâle et a contribué à la création des Vaisseaux.', 'Retirée dans ses jardins, elle a volontairement entravé sa propre croissance par culpabilité. Elle guide le Chevalier vers son véritable but, le cœur lourd de regrets.', '../images/dame_blanche_reine.png', '../images/dame_blanche_present.png'),
(12, 'Monomon l\'Érudite', 'Gardienne du savoir, elle dirigeait les Archives et cherchait à comprendre la nature de l\'esprit. Elle accepta de devenir une Rêveuse pour préserver le monde, malgré ses doutes.', 'Endormie au plus profond de ses archives remplies d\'acide, son esprit maintient l\'un des sceaux de l\'Œuf Noir. Elle est protégée par sa création gélatineuse, Uumuu.', '../images/monomon_archives.jpg', '../images/monomon_reveuse.png'),
(13, 'Lurien le Veilleur', 'Noble le plus loyal du Roi Pâle, il surveillait la Cité des Larmes depuis sa tour. Sa dévotion envers le monarque était absolue, l\'amenant à se sacrifier sans hésiter.', 'Perché dans l\'Observatoire, il dort d\'un sommeil éternel pour protéger la capitale. Son regard vide reste fixé sur la cité qu\'il a tant aimée.', '../images/lurien_veilleur.jpg', '../images/lurien_reveur.png'),
(14, 'Herrah la Bête', 'Souveraine du Nid-profond, elle n\'accepta le pacte du Roi Pâle qu\'à la condition d\'avoir une descendance royale, donnant naissance à Hornet avant de s\'endormir.', 'Morte au monde mais vivante en rêve, elle repose dans le Village Lointain. Son sacrifice a permis d\'assurer la survie de sa lignée et la sécurité de son peuple.', '../images/herrah_reine.jpg', '../images/herrah_reveuse.png'),
(15, 'Maître de l\'Âme', 'Érudit de renom et chef du Sanctuaire de l\'Âme. Il était obsédé par l\'idée d\'utiliser l\'ÂME pour atteindre l\'immortalité et protéger Hallownest de l\'Infection, malgré les avertissements du Roi Pâle.', 'Une créature bouffie et folle, déformée par l\'accumulation d\'âmes volées. Il règne sur un charnier de cadavres d\'insectes, persuadé d\'avoir trouvé le salut alors qu\'il n\'est plus qu\'un esclave de la Radiance.', '../images/maitre_ame_savant.png', '../images/maitre_ame_boss.png'),
(16, 'Seigneur Traître', 'Ancien membre de la Tribu des Mantes et frère des trois Dames Mante. Il a volontairement embrassé l\'Infection pour obtenir plus de puissance, ce qui a conduit à son exil immédiat du village.', 'Une bête imposante et féroce qui a fait des Jardins de la Reine son nouveau territoire. Il garde farouchement l\'accès à la Dame Blanche, soutenu par ses propres guerriers traîtres.', '../images/seigneur_traitre_noble.jpg', '../images/seigneur_traitre_infecte.png'),
(17, 'Le Collectionneur', 'Une créature faite de Vide, s\'apparentant aux Corps-Royaux du Palais Blanc. Il semble avoir développé une conscience propre et une obsession pour la préservation des formes de vie.', 'Une silhouette d\'ombre riante et gesticulante, enfermée dans la Tour de l\'Amour. Il capture des larves innocentes dans des bocaux en verre, convaincu que c\'est l\'unique moyen de les \"protéger\" pour toujours.', '../images/collectionneur_creation.png', '../images/collectionneur_boss.png'),
(18, 'Faux Chevalier', 'Un simple asticot, l\'un des êtres les plus faibles du royaume. Désireux de protéger ses frères, il a volé l\'armure du Grand Chevalier Hegemol pendant le sommeil de ce dernier.', 'Caché sous une armure monumentale, il tente d\'intimider les intrus dans les Routes Oubliées. Sa force n\'est qu\'une illusion maintenue par une carapace trop grande pour lui.', '../images/asticot_hegemol.png', '../images/faux_chevalier.png'),
(19, 'Dames Mante', 'Chefs fières et honorables de la Tribu des Mantes. Elles ont négocié la trêve avec le Roi Pâle et ont réussi à repousser l\'Infection par la seule force de leur volonté et de leur discipline.', 'Elles siègent toujours sur leurs trônes dans le Village des Mantes, testant la valeur de quiconque souhaite accéder au Nid-profond. Elles sont parmi les rares êtres encore lucides dans le royaume.', '../images/dames_mante_trones.png', '../images/dames_mante_boss.png'),
(20, 'Gardien de Cristal', 'Un mineur ordinaire dont le corps a été lentement envahi par la croissance des cristaux alors qu\'il se reposait sur un banc de pierre.', 'Complètement consumé par les cristaux, il attaque quiconque tente de s\'asseoir sur son banc. Son corps émet désormais des faisceaux laser brûlants, alimentés par l\'énergie cristalline.', '../images/gardien_mineur.png', '../images/gardien_cristal.png'),
(21, 'Radiance', 'Une divinité ancienne faite de lumière pure, autrefois adorée par la Tribu des Papillons de Nuit. Lorsque le Roi Pâle est arrivé et a offert la conscience aux insectes, Radiance fut peu à peu oubliée, ce qui provoqua sa colère et la création de l\'Infection pour reprendre le contrôle des esprits.', 'Une force dévorante piégée dans les rêves du Hollow Knight. Elle est le soleil noir qui brûle dans l\'esprit des infectés. On ne peut l\'affronter que dans le monde des rêves, au cœur du Temple de l\'Œuf Noir, là où le Vide et la Lumière se livrent leur ultime bataille.', '../images/radiance_antique.png', '../images/radiance_boss.png'),
(22, 'Ogrim', 'L\'un des cinq Grands Chevaliers d\'Hallownest, connu pour sa loyauté indéfectible envers Isma et le Roi Pâle.', 'Désormais connu sous le nom de Défenseur Bousier, il protège les Voies d\'Eau Royales en se remémorant ses anciens frères d\'armes.', '../images/ogrim_chevalier.png', '../images/ogrim_present.png'),
(23, 'Sly', 'Le légendaire Grand Maître d\'Aiguillon qui a formé Mato, Sheo et Oro à l\'art du combat.', 'Un petit marchand de Dirtmouth à l\'allure cupide, libéré de l\'influence de l\'Infection par le Chevalier.', '../images/sly_maitre.png', '../images/sly_present.png'),
(24, 'Grimm', 'Une entité liée au Cauchemar, parcourant les royaumes déchus pour perpétuer le Rituel de la Flamme.', 'Maître de cérémonie d\'une troupe spectrale installée à Dirtmouth, il attend que son enfant soit nourri par le Chevalier.', '../images/grimm_rituel.png', '../images/grimm_present.jpg'),
(25, 'Cloth', 'Une voyageuse courageuse venue d\'au-delà des falaises, cherchant à prouver sa valeur au combat pour honorer la mémoire de sa partenaire disparue.', 'Une guerrière imposante qui aide le Chevalier dans les jardins de la Reine, prête à affronter son destin pour trouver enfin le repos héroïque.', '../images/cloth_passee.png', '../images/cloth_present.png'),
(26, 'Tiso', 'Un guerrier arrogant maniant un bouclier massif, parcourant Hallownest avec un seul but : briller dans l\'arène du Colisée des Fous.', 'Une figure tragique dont l\'ambition a dépassé les forces, retrouvée inerte aux frontières du Royaume après avoir goûté à la cruauté de l\'arène.', '../images/tiso_passee.png', '../images/tiso_present.png'),
(27, 'L\'Ermite Champignon', 'Une entité ancestrale et silencieuse, attendant le moment où les spores du monde s\'aligneront pour reprendre sa marche erratique.', 'Un voyageur énigmatique qui ne parle qu\'à ceux capables de comprendre le langage des pores, s\'apprêtant à quitter Hallownest pour une destination inconnue.', '../images/mushroom_passee.png', '../images/mushroom_present.png'),
(28, 'Le Dernier Stag', 'Membre d\'un vaste réseau de transporteurs fiers, il parcourait autrefois les tunnels d\'Hallownest pour relier les cités florissantes.', 'Seul survivant de sa lignée, il attend patiemment aux stations oubliées, retrouvant peu à peu espoir en découvrant le Nid-Vierge.', '../images/stag_passee.png', '../images/stag_present.png'),
(29, 'Millibelle', 'Une \"honnête\" banquière proposant de garder les Géo des voyageurs en sécurité dans son guichet du Canyon Brumeux.', 'Une voleuse débusquée dans la Maison de Plaisir de la Cité des Larmes, se prélassant dans les sources chaudes après avoir dévalisé ses clients.', '../images/millibelle_banque.png', '../images/millibelle_voleuse.png'),
(31, 'La Voyante', 'Dernière descendante de la tribu des Papillons de Nuit, elle porte le fardeau de la culpabilité pour avoir autrefois tourné le dos à la Lumière.', 'Gardienne de l\'Aiguillon des Rêves, elle guide le Chevalier pour collecter l\'Essence afin d\'apaiser les esprits oubliés d\'Hallownest.', '../images/seer.png', '../images/seer_present.png'),
(32, 'Le Chasseur', 'Un prédateur solitaire qui a passé des siècles à traquer chaque créature du Royaume, consignant leurs faiblesses dans son journal.', 'Dissimulé dans les buissons des Chemins Verts, il attend qu\'un disciple digne de ce nom vienne compléter son œuvre sanglante.', '../images/hunter_passee.png', '../images/hunter_present.png'),
(33, 'L\'Ombre', 'Une fraction de l\'âme du Chevalier, autrefois unie et contenue par une volonté de fer.', 'Une manifestation du Vide qui surgit à l\'endroit du trépas, une émanation sombre et hostile cherchant à retrouver son réceptacle.', '../images/shade_passee.png', '../images/shade_present.jpg'),
(34, 'Le Récipient Brisé', 'Un des nombreux \"enfants\" du Roi Pâle qui parvint à s\'échapper des Abysses, portant en lui l\'espoir de devenir un réceptacle pur.', 'Une dépouille vidée de son âme, désormais contrôlée par une colonie de graines d\'infection qui réanime son corps pour barrer la route du Chevalier.', '../images/vessel_sain.png', '../images/broken_vessel.jpg'),
(36, 'Le Moule Royal', 'Des gardes d\'élite créés à partir de Vide et d\'une armure royale, dotés d\'une force colossale pour protéger l\'accès au Palais Blanc.', 'Des sentinelles figées à l\'entrée du rêve, ne reprenant vie que pour broyer quiconque tenterait d\'approcher la dépouille du monarque.', '../images/kingsmould_vivant.png', '../images/kingsmould_statue.png'),
(37, 'Le Chevalier de la Ruche', 'Fidèle protecteur de la Reine Vespa et champion de la Ruche. À l\'apogée de la colonie, il s\'entraînait sans relâche pour perfectionner son art du combat à l\'aiguillon, porté par un sens de l\'honneur inébranlable.', 'Une dépouille infectée qui continue de monter la garde avec une loyauté sans faille. Bien que sa reine ne soit plus, il protège farouchement l\'entrée du trône royal, émettant des sifflements haineux face aux intrus.', '../images/hive_knight_passee.jpg', '../images/hive_knight_present.png');

-- --------------------------------------------------------

--
-- Structure de la table `rencontre`
--

CREATE TABLE `rencontre` (
  `idZone` int(3) NOT NULL,
  `idPerso` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rencontre`
--

INSERT INTO `rencontre` (`idZone`, `idPerso`) VALUES
(1, 1),
(2, 2),
(2, 8),
(2, 23),
(2, 24),
(2, 28),
(3, 20),
(4, 4),
(4, 6),
(4, 7),
(4, 32),
(5, 3),
(5, 5),
(5, 9),
(5, 18),
(5, 21),
(6, 21),
(6, 31),
(7, 11),
(7, 16),
(7, 25),
(8, 5),
(8, 12),
(8, 29),
(9, 19),
(9, 27),
(10, 4),
(10, 5),
(10, 13),
(10, 15),
(10, 17),
(11, 4),
(11, 26),
(12, 14),
(13, 22),
(14, 37),
(15, 34),
(15, 36),
(16, 10),
(17, 8),
(17, 33);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `idUtilisateur` int(4) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `email` varchar(40) NOT NULL,
  `mdp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`idUtilisateur`, `nom`, `prenom`, `email`, `mdp`) VALUES
(17, 'TheBeast76', 'Hornet', 'demo17@example.com', 'compte-demo-desactive'),
(18, 'TheKnight82', 'Ghost', 'demo18@example.com', 'compte-demo-desactive'),
(19, 'WyrmNotWorm', 'Pale King', 'demo19@example.com', 'compte-demo-desactive');

-- --------------------------------------------------------

--
-- Structure de la table `zone`
--

CREATE TABLE `zone` (
  `idZone` int(3) NOT NULL,
  `nomZone` varchar(25) NOT NULL,
  `descPassee` text DEFAULT NULL,
  `descPresent` text DEFAULT NULL,
  `imgPassee` varchar(40) DEFAULT NULL,
  `imgPresent` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `zone`
--

INSERT INTO `zone` (`idZone`, `nomZone`, `descPassee`, `descPresent`, `imgPassee`, `imgPresent`) VALUES
(1, 'Falaises Hurlantes', 'Sous l\'égide du Roi Pâle, sa balise mystique offrait la sapience aux insectes. Cependant, franchir ces limites vers les terres désolées condamnait les voyageurs à l\'amnésie et au retour à un état sauvage, la conscience étant perçue comme une faiblesse dans cet environnement hostile.', 'Une muraille rocheuse balayée par les vents, marquant la limite du royaume. Entre carcasses d\'insectes et prédateurs rampants, on y trouve la cabane du Maître d\'Aiguillon Mato, la Pierre Tombale de Joni et la Lanterne du Cauchemar dissimulée derrière des parois fragiles.', '../images/falaisesHurlantesPassee.png', '../images/falaisesHurlantesPresent.png'),
(2, 'Dirtmouth', 'Ancien carrefour florissant, la ville accueillait les voyageurs arrivant par le pont de la Passe du Roi. Ses Stations de Coléoptères vrombissaient d\'activité jusqu\'à ce que l\'Infection n\'entraîne le scellement des frontières et l\'effondrement des accès principaux.', 'Un bourg morne et silencieux situé au-dessus des ruines. Seul l\'Ancien subsiste parmi les maisons closes, attendant le retour de rares rescapés comme Sly ou Bretta. Le vieux puits reste l\'unique point d\'entrée vers les profondeurs de Hallownest.', '../images/DirtmouthPassee.png', '../images/DirtmouthPresent.png'),
(3, 'Mont Cristal', 'Source d\'énergie vitale pour Hallownest, ces mines fournissaient des cristaux capables de réfracter la lumière et d\'émettre un chant mélodieux. Les mineurs et les bêtes de somme y travaillaient sans relâche avant que l\'Infection ne les transforme en esclaves éternels.', 'Un réseau labyrinthique de tunnels industriels où les mineurs réanimés continuent de creuser par automatisme. Les sommets abritent une statue de la Radiance et le précieux Minerai Pâle, tandis que les profondeurs cachent le sort des Ténèbres Descendantes.', '../images/montCrystalPassee.png', '../images/montCrystalPresent.png'),
(4, 'Vertchemin', 'Domaine luxuriant de la Tribu des Moussues et de la divinité Unn. Le Roi Pâle fut autorisé à y tracer des routes, à condition que les voyageurs ne s\'écartent jamais des sentiers balisés, sous peine de subir la loi impitoyable de la nature.', 'Une caverne exubérante dominée par une flore dense et des lacs d\'acide mortels. Les habitants y utilisent un camouflage naturel parfait. C\'est ici que le Chevalier croise la route de Hornet et découvre le sanctuaire de la divinité endormie Unn.', '../images/vertcheminPassee.jpg', '../images/vertcheminPresent.png'),
(5, 'Routes Oubliées', 'Artère principale du royaume, ces tunnels voyaient passer marchands et pèlerins en route vers la capitale. La Voie du Pèlerin y débutait, symbole de la grandeur et de l\'ouverture d\'Hallownest sur le monde extérieur.', 'Un complexe de cavernes fossilisées situées juste sous Dirtmouth. Autrefois carrefour majeur, elles ne sont plus que le repaire du Père-Larve et le site du Temple de l\'Œuf Noir, où repose le Hollow Knight sous une surveillance millénaire.', '../images/routesOublieesPassee.jpg', '../images/routesOublieesPresent.png'),
(6, 'Repos Éternel', 'Terre sacrée sous la garde de la Tribu des Papillons de Nuit, dédiée aux rituels funéraires. Les insectes s\'y recueillaient devant les stèles des Rêveurs avant que la tribu ne s\'éteigne, laissant la Voyante comme ultime gardienne des lieux.', 'Un cimetière mélancolique qui s\'illumine de lueurs spectrales à l\'éveil de l\'Aiguillon des Rêves. Il abrite le Lac Bleu, les cryptes secrètes et la Clairière des Esprits, où les souvenirs des défunts flottent entre les pierres tombales.', '../images/reposEternelPassee.jpg', '../images/reposEternelPresent.png'),
(7, 'Jardins de la Reine', 'Ancienne annexe des terres d\'Unn, ces jardins furent transformés par la Dame Blanche en une retraite paisible. Le retour de l\'Infection et l\'exil des Mantes Traîtresses ont fini par transformer ce havre en une jungle sauvage et impénétrable.', 'Un entrelacs de serres abandonnées et de ronces épineuses. Les Mantes Traîtresses y règnent en maîtres, protégeant l\'accès au refuge de la Dame Blanche. C\'est un lieu de mémoire où gît le corps de la fidèle protectrice Dryya.', '../images/jardinsReinePassee.png', '../images/jardinsReinesPresent.png'),
(8, 'Brumes Canyon', 'Autrefois lié à Vertchemin, ce secteur abritait les Archives de l\'Érudite Monomon. Centre névralgique de la connaissance du royaume, il fut scellé lorsque Monomon devint une Rêveuse pour contenir l\'Infection dévorante.', 'Des cavernes éthérées remplies de gaz explosifs et de lacs d\'acide. Les créatures gélatineuses y protègent les Archives, où l\'être Uumuu veille sur le sommeil de Monomon. Les parois sont recouvertes de plantes grimpantes et de bulles instables.', '../images/brumesCanyonPassee.jpg', '../images/brumesCanyonPresent.png'),
(9, 'Caverne Nocive', 'Territoire partagé entre le Clan Champignon et la Tribu des Mantes. Tandis que les premiers acceptèrent le règne du Roi Pâle pour sa clairvoyance, les Mantes négocièrent une trêve de souveraineté en échange de la protection des frontières contre le Nid-profond.', 'Une région fongique saturée d\'acide et de spores. La Station de la Reine y servait de hub pour les voyageurs. Le sud est dominé par le Village des Mantes, dont les habitantes conservent une discipline guerrière intacte face à l\'Infection.', '../images/caverneNovicePassee.jpg', '../images/caverneNovicePresent.png'),
(10, 'Cité des Larmes', 'Capitale majestueuse et cœur battant d\'Hallownest. Promise à tous comme un lieu de gloire éternelle, elle concentrait les richesses et l\'aristocratie du royaume sous la surveillance de Lurien le Veilleur et de ses télescopes.', 'Une métropole noyée sous une pluie perpétuelle provenant du Lac Bleu. Scellée en vain contre l\'Infection, elle est divisée entre les quartiers populaires de l\'ouest et les tours luxueuses de l\'est, où l\'aristocratie infectée erre encore.', '../images/citeLarmesPassee.jpg', '../images/citeLarmesPresent.png'),
(11, 'Frontière du Royaume', 'Lieu d\'arrivée du Roi Pâle sous sa forme de Wyrm. La chute incessante de cendres provient de la mue en décomposition de sa carapace originelle. Les citoyens de la Cité semblaient autrefois craindre de s\'aventurer trop loin dans ces terres désolées.', 'Une chaîne de falaises escarpées fouettée par les vents et les cendres. Elle abrite le Colisée des Fous, où les guerriers s\'affrontent pour la gloire, ainsi que la hutte du Maître d\'Aiguillon Oro et l\'entrée cachée de la Ruche.', '../images/FrontiereRoyaumePassee.jpg', '../images/FrontiereRoyaumePresent.png'),
(12, 'Nid-Profond', 'Territoire insoumis des Tribus des Araignées et des Tisserands sous le règne d\'Herrah la Bête. Farouchement opposé au Roi Pâle, le Nid-profond ne céda qu\'en échange d\'un accord charnel entre Herrah et le Roi pour donner naissance à Hornet.', 'Un labyrinthe cauchemardesque et claustrophobe, plongé dans l\'obscurité. Les tunnels sont tapissés de toiles et de pièges. Le Village Lointain y subsiste comme un vestige d\'une civilisation arachnide autrefois parmi les plus brillantes.', '../images/nidProfondPassee.jpg', '../images/nidProfondPresent.png'),
(13, 'Voies d’Eau Royales', 'Système d\'évacuation sophistiqué conçu pour assainir la capitale. Malgré leur fonction première de transport de déchets, les pluies constantes de la Cité maintenaient les tuyaux relativement propres avant l\'effondrement du royaume.', 'Un réseau inondé de tuyaux et de fosses à ordures situé sous la capitale. Une colonie de Flukes y a élu domicile, tandis que le Chevalier peut y rencontrer le Défenseur Bousier, relique d\'une époque de bravoure désormais révolue.', '../images/VoiesRoyalesPassee.jpg', '../images/VoiesRoyalesPresent.png'),
(14, 'La Ruche', 'Société isolationniste d\'abeilles guerrières vivant en marge des affaires d\'Hallownest. Dirigée par une Reine devenue si imposante qu\'elle ne pouvait plus quitter son trône, la colonie se scella pour protéger son miel et sa culture.', 'Une structure organique de miel ambré et translucide. Malgré son architecture géométrique parfaite, la Ruche s\'est affaiblie à la mort de sa Reine, finissant par succomber à l\'Infection qui anime désormais ses gardiens ailés.', '../images/ruchePassee.png', '../images/ruchePresent.png'),
(15, 'Bassin Ancestral', 'Fondations rocheuses du royaume où le Roi Pâle érigea son Palais Blanc. C\'est à partir de cette région profonde que l\'influence d\'Hallownest s\'est étendue, la roche semblant elle-même obéir à la volonté supérieure du souverain.', 'Un désert de fossiles et de racines silencieuses. Le Palais Blanc a disparu, laissant derrière lui une enceinte vide. Les zones les plus profondes sont infestées de bulbes orangés protégeant l\'accès à la porte scellée des Abysses.', '../images/BassinPassee.jpg', '../images/BassinPresent.jpg'),
(16, 'Palais Blanc', 'Résidence étincelante du Roi Pâle et centre administratif de Hallownest. Le Hollow Knight y fut élevé parmi les Serviteurs Royaux avant son sacrifice. Le palais semblait exister dans une dimension propre, à l\'abri du déclin extérieur.', 'Une architecture de pureté blanche, désormais hantée par des scies circulaires et des gardes statiques. Bien que physiquement disparu du Bassin Ancestral, le palais subsiste dans le monde des rêves, conservant les derniers secrets du monarque.', '../images/palaisPassee.png', '../images/palaisPresent.png'),
(17, 'Les Abysses', 'Gouffre originel lié au Vide, bien antérieur au royaume. Le Roi Pâle y puisa la matière pour créer ses Vaisseaux, jetant les échecs au fond du gouffre. Il scella les lieux après avoir trouvé le Vaisseau jugé pur, condamnant ses frères à l\'errance.', 'Un océan de coquilles brisées et de ténèbres liquides. C\'est le lieu de naissance du Chevalier, où l\'ombre et le vide ne forment qu\'un. Le phare y veille sur le Lac du Vide, calme précaire avant l\'obtention du Cœur du Vide.', '../images/abyssesPassee.png', '../images/abyssesPresent.png');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `commentairepersonnage`
--
ALTER TABLE `commentairepersonnage`
  ADD PRIMARY KEY (`idCommentairePersonnage`),
  ADD KEY `idUtilisateur` (`idUtilisateur`),
  ADD KEY `idPerso` (`idPerso`);

--
-- Index pour la table `commentairezone`
--
ALTER TABLE `commentairezone`
  ADD PRIMARY KEY (`idCommentaireZone`),
  ADD KEY `idUtilisateur` (`idUtilisateur`),
  ADD KEY `idZone` (`idZone`);

--
-- Index pour la table `personnage`
--
ALTER TABLE `personnage`
  ADD PRIMARY KEY (`idPerso`);

--
-- Index pour la table `rencontre`
--
ALTER TABLE `rencontre`
  ADD PRIMARY KEY (`idZone`,`idPerso`),
  ADD KEY `idPerso` (`idPerso`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`idUtilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `zone`
--
ALTER TABLE `zone`
  ADD PRIMARY KEY (`idZone`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `commentairepersonnage`
--
ALTER TABLE `commentairepersonnage`
  MODIFY `idCommentairePersonnage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `commentairezone`
--
ALTER TABLE `commentairezone`
  MODIFY `idCommentaireZone` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `personnage`
--
ALTER TABLE `personnage`
  MODIFY `idPerso` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtilisateur` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `zone`
--
ALTER TABLE `zone`
  MODIFY `idZone` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commentairepersonnage`
--
ALTER TABLE `commentairepersonnage`
  ADD CONSTRAINT `commentairepersonnage_ibfk_1` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `commentairepersonnage_ibfk_2` FOREIGN KEY (`idPerso`) REFERENCES `personnage` (`idPerso`) ON DELETE CASCADE;

--
-- Contraintes pour la table `commentairezone`
--
ALTER TABLE `commentairezone`
  ADD CONSTRAINT `commentairezone_ibfk_1` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `commentairezone_ibfk_2` FOREIGN KEY (`idZone`) REFERENCES `zone` (`idZone`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rencontre`
--
ALTER TABLE `rencontre`
  ADD CONSTRAINT `rencontre_ibfk_1` FOREIGN KEY (`idZone`) REFERENCES `zone` (`idZone`) ON DELETE CASCADE,
  ADD CONSTRAINT `rencontre_ibfk_2` FOREIGN KEY (`idPerso`) REFERENCES `personnage` (`idPerso`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
