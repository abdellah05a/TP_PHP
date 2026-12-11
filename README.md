# TP 1 - CRUD PHP & MySQL

Application de gestion de produits correspondant au TP 1 : création, recherche/tri, modification et suppression d'enregistrements.

## Installation

1. Démarrez Apache et MySQL (par exemple avec XAMPP ou WampServer).
2. Créez/importez la base en exécutant `database.sql` dans phpMyAdmin ou le client MySQL.
3. Vérifiez les identifiants dans `config.php` (par défaut : utilisateur `root`, mot de passe vide).
4. Placez ce dossier dans le répertoire web de votre serveur, puis ouvrez `index.php`.

## Fonctionnalités

- Ajout avec validation serveur et message de confirmation.
- Liste des produits, recherche par nom/catégorie et tri par colonne.
- Modification via formulaire prérempli.
- Suppression par requête POST, après confirmation navigateur.
- Accès MySQL par PDO et requêtes préparées.
