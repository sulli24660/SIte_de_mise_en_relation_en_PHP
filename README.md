# TomTroc

Projet 4 de ma formation Développeur Full Stack (OpenClassrooms).

TomTroc est un site d'échange de livres entre particuliers. Les membres proposent leurs livres, consultent ceux des autres et discutent grâce à une messagerie.

Le site est fait en **PHP, HTML et CSS**, sans librairie ni framework, avec une architecture **MVC** en programmation orientée objet.

## Fonctionnalités

- Page d'accueil avec les derniers livres ajoutés
- Liste des livres avec une recherche par titre
- Détail d'un livre et profil public de son propriétaire
- Inscription, connexion et déconnexion
- Mon compte : modifier ses informations, gérer ses livres (ajout, modification, suppression, photo)
- Messagerie entre membres, avec le nombre de messages non lus dans le menu
- Mentions légales et politique de confidentialité

## Installation

Il faut PHP 8.2 ou plus et MySQL (par exemple avec XAMPP).

1. Cloner le dépôt :

```bash
git clone https://github.com/sulli24660/SIte_de_mise_en_relation_en_PHP.git
cd SIte_de_mise_en_relation_en_PHP
```

2. Créer une base `tomtroc` dans phpMyAdmin, puis importer `sql/tomtroc.sql`. Pour avoir des données de test, importer aussi `sql/demo-data.sql` et copier les couvertures :

```bash
cp sql/demo-covers/*.jpg public/uploads/books/
```

Les comptes de démo (`camille@tomtroc.test`, `alex@tomtroc.test`…) ont tous le mot de passe `TomTroc2026!`.

3. Copier `config/config.example.php` en `config/config.php` et mettre ses identifiants MySQL. Ce fichier n'est pas envoyé sur GitHub.

4. Lancer le serveur depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Le site est sur http://localhost:8000.

## Organisation du code

```
config/   autoload, configuration, container
public/   index.php (point d'entrée), CSS, images, uploads
sql/      structure de la base et données de démo
src/      le code PHP (Controller, Model, Service, Request…)
views/    les pages HTML
```

- Toutes les pages passent par `public/index.php`, puis par le `Router` qui appelle le bon contrôleur.
- Les classes sont chargées par un **autoloader maison** (pas de Composer, car c'est une librairie).
- Un **container** fabrique les objets et leur donne leurs dépendances. Il lit les constructeurs pour deviner ce qu'il faut créer (autowiring).
- Les managers héritent d'un **AbstractManager** qui contient les requêtes communes (findAll, findById…).
- Les formulaires sont vérifiés par des classes `Request`. Après un envoi, le site redirige (Post / Redirect / Get).

## Sécurité

- Requêtes SQL préparées
- `htmlspecialchars` sur tout ce qui est affiché
- Jeton CSRF sur les formulaires
- Mots de passe hachés avec `password_hash`
- Vérification que le livre appartient bien au membre avant de le modifier ou le supprimer
- Photos contrôlées : vrai type du fichier, 2 Mo maximum, nom aléatoire
- Pages privées protégées par un middleware
- Erreurs PHP masquées au visiteur

## Ce qui pourrait être amélioré

- Ajouter des tests automatisés
- Demander le mot de passe actuel avant de changer d'email
- Ajouter une photo de profil
- Demander une confirmation avant de supprimer un livre
