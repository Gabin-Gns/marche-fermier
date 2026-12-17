# Marché Fermier

Application de réservation de stands pour les jours de marché. Les commerçants choisissent une date puis un emplacement disponible. Les gestionnaires organisent les marchés et suivent les réservations.

![Accueil de Marché Fermier](docs/captures/accueil.png)

## Deux espaces de travail

- **Commerçant** — créer son compte, modifier son profil, réserver un stand, consulter ses réservations et retrouver son historique.
- **Gestionnaire** — gérer les dates, les horaires et les stands, consulter les commerçants et suivre les réservations.

## Comment fonctionne une annulation ?

Pour une même date, un stand ne peut avoir qu’une réservation confirmée. Un commerçant ne peut lui aussi avoir qu’un stand confirmé par marché. Les deux contraintes d’unicité utilisent la colonne calculée `active_marker`. Quand une réservation est annulée, cette colonne passe à `NULL`. Le stand redevient disponible et la réservation reste dans l’historique.

## Technologies et organisation

PHP, MySQL, PDO, HTML, CSS et Bootstrap. Les formulaires POST utilisent un jeton CSRF. La connexion vérifie les mots de passe avec `password_verify()`.

| Dossier | Rôle |
| --- | --- |
| `commercant/` | Réservations, historique et profil |
| `gestionnaire/` | Tableau de bord et gestion des marchés |
| `includes/` | Connexion à MySQL, sessions, navigation et pied de page |
| `assets/` | Feuille de style |
| `sql/` | Schéma et migration pour les anciennes installations |

## Installation locale avec Laragon

Prérequis recommandés : PHP 8.4 avec PDO MySQL, MySQL 8 et Apache.

1. Placer le projet dans `C:\laragon\www\marche-fermier` et démarrer Apache et MySQL.
2. Dans phpMyAdmin, créer une **base vide** nommée `marche_fermier` en utf8mb4. Si cette base existe déjà, choisir un autre nom et adapter la configuration.
3. Sélectionner la nouvelle base et importer uniquement `sql/schema.sql`. Ce fichier contient les cinq tables et les règles de réservation. Il ne contient aucun compte.
4. Copier `includes/config.local.example.php` vers `includes/config.local.php` si ce fichier n’existe pas. Adapter `db_host`, `db_port`, `db_name`, `db_user` et `db_pass` à l’installation locale. Garder les identifiants hors du dépôt.
5. Ouvrir [Marché Fermier en local](http://localhost/marche-fermier/) et créer un compte commerçant.

### Premier gestionnaire et essai

Dans phpMyAdmin, ajouter une ligne à la table `gestionnaire` avec un nom, un prénom, une adresse e-mail de test et un mot de passe **haché** dans `mot_de_passe`. Produire ce hachage localement avec la fonction PHP `password_hash($motDePasse, PASSWORD_DEFAULT)`. Ne jamais enregistrer le mot de passe en clair.

Avec ce compte, créer un jour de marché ouvert à une date future et un stand. Se connecter ensuite comme commerçant, réserver le stand, annuler puis vérifier que le stand est à nouveau disponible.

### Anciennes installations

Le schéma neuf intègre déjà la migration. Ne pas exécuter `sql/migration_reservations.sql` après `sql/schema.sql`. La migration est réservée aux anciennes bases compatibles qui n’ont pas encore la colonne `active_marker`. Sauvegarder la base et vérifier les index avant toute migration.

## Contact

[Gabin Genais](https://github.com/Gabin-Gns) · BTS SIO, option SLAM