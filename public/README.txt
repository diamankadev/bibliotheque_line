README - Projet Bibliothèque en ligne

1. Présentation du projet

Bibliothèque en ligne est une application web permettant de gérer une collection de livres.

Les utilisateurs peuvent consulter les livres disponibles, effectuer des recherches, voir les détails d'un livre et gérer une liste de lecture.

Un espace d'administration permet également de gérer les livres avec les opérations CRUD.

2. Technologies utilisées

* HTML5
* CSS3
* JavaScript
* PHP
* MySQL
* PDO
* XAMPP
* phpMyAdmin

3. Installation du projet

Étape 1 : Installation

Copier le dossier :

bibliotheque_line

dans le dossier :

C:\xampp\htdocs\

Étape 2 : Lancer XAMPP

Démarrer :

* Apache
* MySQL

Étape 3 : Importer la base de données

1. Ouvrir phpMyAdmin :

http://localhost/phpmyadmin

2. Créer une base de données :

bibliotheque_line

3. Importer le fichier :

sql/bibliotheque_line.sql

4. Configuration de la connexion

Le fichier de connexion se trouve dans :

app/db.php

Configuration utilisée :

Serveur : localhost
Base de données : bibliotheque_line
Utilisateur : root
Mot de passe : vide

5. Lancement du projet

Ouvrir le navigateur :

http://localhost/bibliotheque_line/public/

6. Compte administrateur

Pour accéder aux fonctionnalités de gestion :

Email : admin@bibliotheque.com

Mot de passe : admin123

7. Fonctionnalités réalisées

Gestion des livres

* Affichage des livres
* Recherche par titre ou auteur
* Ajout d'un livre
* Modification d'un livre
* Suppression d'un livre avec confirmation
* Affichage des détails d'un livre

Liste de lecture

* Ajouter un livre à la liste de lecture
* Afficher les livres sauvegardés
* Retirer un livre de la liste

Authentification

* Connexion utilisateur
* Gestion des sessions
* Protection des pages CRUD
* Déconnexion utilisateur

8. Structure du projet


bibliotheque_line/

├── app/
│   ├── db.php
│   ├── helpers.php
│   └── auth.php
│
├── public/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── create.php
│   ├── store.php
│   ├── edit.php
│   ├── update.php
│   ├── delete.php
│   ├── details.php
│   ├── results.php
│   ├── wishlist.php
│   └── assets/
│       ├── style.css
│       └── app.js
│
├── sql/
│   └── bibliotheque_line.sql
│
└── README.txt

9. Sécurité et bonnes pratiques

* Utilisation de PDO avec requêtes préparées
* Protection contre les injections SQL
* Protection des sorties HTML avec htmlspecialchars()
* Gestion des sessions utilisateurs
* Confirmation avant suppression

10. Conclusion

Ce projet met en pratique le développement d'une application web complète avec PHP et MySQL.
Il permet de comprendre la gestion d'une base de données, les opérations CRUD, l'authentification utilisateur et la création d'une interface responsive.
