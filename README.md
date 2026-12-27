# Hollow Wiki

Encyclopédie en ligne du royaume d'Hallownest, l'univers du jeu *Hollow Knight* : ses zones, ses habitants et leur histoire, au présent comme au passé.

Projet individuel réalisé en deux semaines, en mars 2026, dans le cadre de la SAÉ 203 du BUT MMI. Le sujet demandait de valoriser un lieu à travers un site dynamique relié à une base de données.

![Page d'accueil de Hollow Wiki](docs/captures/acc.webp)

## Fonctionnalités

- Liste des zones et des personnages, affichée depuis la base de données
- Page détaillée pour chaque zone et chaque personnage, avec bascule **Présent / Passé** en JavaScript
- Habitants liés à chaque zone
- Inscription, connexion et déconnexion
- Commentaires : publication, modification et suppression de ses propres messages

| Liste | Zone | Connexion |
|---|---|---|
| ![Liste](docs/captures/liste.webp) | ![Zone](docs/captures/zone.webp) | ![Connexion](docs/captures/connexion.webp) |

## Technologies

PHP (PDO), MySQL / MariaDB, JavaScript, HTML et CSS, sans framework.

## Organisation

| Dossier | Contenu |
|---|---|
| `index.php` | Page d'accueil |
| `php/` | Pages du site |
| `scripts/` | Traitement des formulaires (comptes et commentaires) |
| `js/`, `css/` | Interactions et mise en forme |
| `config/` | Connexion à la base de données et fonctions de sécurité |
| `sql/` | Structure et données de la base |
| `docs/` | Modèle conceptuel, schéma relationnel et captures |

## Installation avec XAMPP

1. Placer le dossier `hollow-wiki` dans `htdocs`, puis démarrer Apache et MySQL.
2. Dans phpMyAdmin, créer une base nommée `hollowwiki` et y importer `sql/hollowwiki.sql`.
3. Ouvrir `http://localhost/hollow-wiki/`.

Les réglages de `config/configuration.php` sont ceux de XAMPP par défaut. Les comptes présents dans la base sont fictifs et désactivés : il faut en créer un depuis la page de connexion pour commenter.

Sous Linux, MySQL distingue les majuscules dans les noms de tables : certaines requêtes devront être adaptées.

## Images

Les images du jeu ne sont pas incluses dans ce dépôt, car elles appartiennent à Team Cherry. Sans elles, le site fonctionne mais s'affiche sans illustrations.

## Améliorations après le rendu

Le code correspond au projet rendu en mars 2026, à l'exception de corrections de sécurité apportées ensuite :

- **Mots de passe :** `password_hash()` et `password_verify()` remplacent SHA-1, et l'identifiant de session est renouvelé à la connexion.
- **Commentaires :** le serveur vérifie que l'auteur est connecté avant toute publication, modification ou suppression.
- **Formulaires :** un jeton CSRF protège les comptes et les commentaires, la suppression passe par un formulaire POST et les identifiants reçus sont convertis en nombres entiers.

Les fonctions communes se trouvent dans `config/securite.php`.

## Limites connues

- Les erreurs techniques sont encore affichées à l'utilisateur : elles devraient être journalisées avant une mise en ligne.
- Le nombre de tentatives de connexion n'est pas limité.

## Mentions

Projet étudiant non officiel, sans lien avec Team Cherry. *Hollow Knight*, ses personnages et son univers appartiennent à Team Cherry.

Réalisé par Mathéo Lapierre : [matheolapierre.fr](https://matheolapierre.fr)
