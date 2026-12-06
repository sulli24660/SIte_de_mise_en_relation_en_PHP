# TomTroc — Plateforme d'échange de livres

Projet 4 de la formation **Développeur Full Stack** (OpenClassrooms).

TomTroc est une association qui encourage le partage de livres entre particuliers. Ce site permet à ses membres de proposer leurs livres à l'échange, de consulter ceux des autres membres et de communiquer entre eux grâce à une messagerie interne.

> **État du projet : terminé.** Toutes les fonctionnalités et l'intégration de la maquette sont réalisées.

---

## Sommaire

1. [Contraintes du projet](#contraintes-du-projet)
2. [Fonctionnalités](#fonctionnalités)
3. [Installation](#installation)
4. [Architecture](#architecture)
5. [Base de données](#base-de-données)
6. [Choix techniques](#choix-techniques)
7. [Sécurité](#sécurité)
8. [Intégration CSS](#intégration-css)
9. [Conventions](#conventions)
10. [Limites connues et pistes d'amélioration](#limites-connues-et-pistes-damélioration)

---

## Contraintes du projet

- **PHP, HTML et CSS uniquement**, sans aucune librairie ni framework tiers.
- Architecture **MVC** et **programmation orientée objet**.
- Versionnage avec **Git** et **GitHub**.
- Respect de la maquette fournie par le designer, en **responsive**.

---

## Fonctionnalités

| Fonctionnalité | Accès |
|---|---|
| Page d'accueil avec les 4 derniers livres ajoutés | Tous |
| Liste des livres à l'échange, avec recherche par titre | Tous |
| Détail d'un livre et de son propriétaire | Tous |
| Profil public d'un membre et de sa bibliothèque | Tous |
| Inscription, connexion, déconnexion | Tous |
| Mon compte : modification de ses informations | Membre connecté |
| Ajout, modification et suppression de ses livres, avec photo | Membre connecté |
| Messagerie : conversations, envoi, messages non lus dans le menu | Membre connecté |
| Mentions légales et politique de confidentialité | Tous |

---

## Installation

### Prérequis

- **PHP 8.2** ou supérieur, avec les extensions `pdo_mysql`, `mbstring` et `fileinfo`
- **MySQL** ou **MariaDB** (par exemple via XAMPP)
- **Git**

### Étapes

**1. Cloner le dépôt**

```bash
git clone https://github.com/sulli24660/SIte_de_mise_en_relation_en_PHP.git
cd SIte_de_mise_en_relation_en_PHP
```

**2. Créer la base de données**

Créer une base vide nommée `tomtroc` (encodage `utf8mb4`), puis importer depuis l'onglet **Importer** de phpMyAdmin :

1. `sql/tomtroc.sql` : la structure des tables ;
2. `sql/demo-data.sql` *(facultatif)* : des données de démonstration (6 membres, 16 livres, 5 messages).

Pour afficher les couvertures des livres de démonstration, copier les images dans le dossier d'upload :

```bash
cp sql/demo-covers/*.jpg public/uploads/books/
```

Les comptes de démonstration utilisent tous le mot de passe de test **`TomTroc2026!`**. Exemple : `camille@tomtroc.test`.

**3. Configurer la connexion**

Copier le fichier de configuration d'exemple, puis renseigner ses propres identifiants :

```bash
cp config/config.example.php config/config.php
```

Le fichier `config/config.php` est ignoré par Git : les identifiants ne sont jamais publiés.

> Sur macOS avec PHP installé via Homebrew et MySQL via XAMPP, utiliser `127.0.0.1` plutôt que `localhost` comme hôte.

**4. Lancer le serveur**

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Le site est alors accessible à l'adresse **http://localhost:8000**.

L'option `-t public` est indispensable : seul le dossier `public/` doit être exposé au navigateur.

---

## Architecture

Le projet suit le modèle **MVC** (Modèle – Vue – Contrôleur). Toutes les requêtes passent par un **point d'entrée unique**, `public/index.php`.

### Arborescence

```
├── config/
│   ├── autoload.php            Chargement automatique des classes
│   ├── config.example.php      Modèle de configuration (versionné)
│   ├── config.php              Identifiants de la base (ignoré par Git)
│   └── container.php           Recettes du container (cas non devinables)
├── public/                     Seul dossier accessible depuis le navigateur
│   ├── css/style.css           Feuille de style unique
│   ├── img/                    Images de la maquette
│   ├── uploads/books/          Photos envoyées par les membres (ignorées par Git)
│   └── index.php               Point d'entrée unique
├── sql/
│   ├── tomtroc.sql             Structure de la base
│   ├── demo-data.sql           Données de démonstration
│   └── demo-covers/            Couvertures des livres de démonstration
├── src/
│   ├── Controller/             Contrôleurs : coordonnent la requête et la réponse
│   ├── Core/                   Container d'injection de dépendances
│   ├── Exception/              Exceptions personnalisées (404, validation)
│   ├── Middleware/             Vérification de la connexion avant les pages privées
│   ├── Model/                  Entités (Book, User, Message) et managers (SQL)
│   ├── Request/                Lecture des données reçues et formulaires
│   ├── Service/                Logique métier et outils (Router, View, Auth…)
│   └── Validator/              Règles de validation et ErrorBag
└── views/                      Gabarits d'affichage (HTML + PHP)
    ├── layout.php              Squelette commun à toutes les pages
    └── partials/               En-tête, pied de page, avatar, carte de membre
```

### Le rôle de chaque couche

| Couche | Rôle | Exemples |
|---|---|---|
| **Request** | Lire et nettoyer ce qu'envoie le navigateur, valider les formulaires | `Request`, `FormRequest`, `BookRequest` |
| **Controller** | Recevoir la demande, appeler les bons services, choisir la vue | `BookController`, `MessageController` |
| **Service** | Porter les règles métier | `UserService`, `BookService`, `MessageService` |
| **Manager** | Parler à la base de données avec du SQL préparé | `BookManager`, `UserManager` |
| **Entity** | Représenter une ligne de la base sous forme d'objet | `Book`, `User`, `Message` |
| **View** | Afficher la page HTML | `View`, `views/*.php` |

### Cycle d'une requête

Exemple : modification d'un livre (`index.php?action=book-edit&id=3`, en POST).

```
Navigateur
  → public/index.php                  configuration, session sécurisée, container
  → Router::dispatch()                 page privée → AuthMiddleware vérifie la connexion
  → BookRequest::validate()            jeton CSRF, règles du formulaire, contrôle de la photo
  → BookController::update(3)          coordonne
  → BookService::updateBook()          vérifie que le livre appartient au membre, gère la photo
  → BookManager::update()              requête SQL préparée
  → redirection vers « Mon compte »    avec un message de succès (Flash)
```

En cas d'erreur de formulaire, une `ValidationException` remonte jusqu'à `public/index.php`, qui range les erreurs et les saisies dans le **Flash**, puis redirige vers le formulaire (modèle **Post / Redirect / Get**).

---

## Base de données

Trois tables, au format **InnoDB** et encodées en **utf8mb4** :

| Table | Rôle | Colonnes principales |
|---|---|---|
| `users` | Membres du site | `id`, `pseudo` *(unique)*, `email` *(unique)*, `password` *(haché)*, `avatar`, `created_at` |
| `books` | Livres proposés à l'échange | `id`, `user_id`, `title`, `author`, `image`, `description`, `is_available`, `created_at` |
| `messages` | Messagerie interne | `id`, `sender_id`, `receiver_id`, `content`, `is_read`, `created_at` |

### Relations

- Un **membre** possède plusieurs **livres** (`books.user_id` → `users.id`).
- Un **membre** envoie et reçoit plusieurs **messages** (`messages.sender_id` et `messages.receiver_id` → `users.id`).

Les clés étrangères utilisent `ON DELETE CASCADE` : la suppression d'un compte supprime ses livres et ses messages, sans laisser de données orphelines.

Les valeurs calculables ne sont pas stockées : le nombre de livres d'un membre ou de messages non lus est obtenu par une requête.

### Messages lus et non lus

Un message est créé avec `is_read = 0`. Le menu affiche le nombre de messages **reçus** non lus. Ouvrir une conversation passe à `1` les messages **reçus de cet interlocuteur**, avant l'affichage, pour que le compteur soit déjà à jour.

---

## Choix techniques

### Autoloader maison

La contrainte « aucune librairie tierce » exclut Composer. Le fichier `config/autoload.php` enregistre une fonction avec `spl_autoload_register()`, qui applique la règle **namespace = dossier** (principe de la norme PSR-4) : la classe `App\Model\Book` est chargée depuis `src/Model/Book.php`.

### Typage strict

Chaque fichier PHP commence par `declare(strict_types=1);`. PHP refuse ainsi les conversions de type implicites, ce qui fait apparaître les erreurs au lieu de les masquer.

### Injection de dépendances et container avec autowiring

Chaque classe reçoit ses outils dans son **constructeur** au lieu de les fabriquer elle-même. On voit ainsi immédiatement de quoi elle dépend.

C'est le **container** (`src/Core/Container.php`) qui fabrique les objets :

- il lit le constructeur d'une classe grâce à la **Reflection** de PHP, et fabrique automatiquement chaque dépendance (**autowiring**) ;
- chaque objet n'est fabriqué qu'une fois par requête, puis réutilisé ;
- seuls les cas que PHP ne peut pas deviner ont une **recette** dans `config/container.php` : la connexion PDO, la `View`, le dossier d'upload et les validateurs qui contrôlent l'unicité.

Seul le `Router` reçoit le container. Les autres classes reçoivent uniquement leurs dépendances précises : il n'y a pas d'accès caché au container (*service locator*).

### Routeur à liste fermée

Le `Router` associe chaque action à un contrôleur dans un `switch`. Seules les actions prévues peuvent être appelées ; toute autre action déclenche une 404. Aucun nom de classe ou de méthode n'est construit à partir de l'URL.

### Mini-ORM

La classe abstraite `AbstractManager` regroupe les requêtes communes à toutes les tables : `findAll`, `findById`, `findOneBy`, `findAllBy`, `exists` et `delete`. Chaque manager en hérite et n'ajoute que ses requêtes propres. Les entités sont créées à partir des lignes de la base.

### Lecture des données et formulaires

- `Request` est le **guichet unique** des données envoyées par le navigateur : aucun contrôleur ne lit `$_GET` ou `$_POST` directement. Elle refuse les tableaux inattendus, retire les espaces et convertit les nombres.
- `FormRequest` applique le patron **méthode modèle** : la classe parente vérifie le jeton CSRF et lance la validation ; chaque formulaire (`RegisterRequest`, `BookRequest`…) ne décrit que ses champs et ses règles.

### Validation déclarative

Les règles sont décrites dans un tableau :

```php
'pseudo' => ['required', 'min:3', 'max:50', 'regex:/^[a-zA-Z0-9_]+$/D', 'unique:pseudo'],
```

Règles disponibles : `required`, `min`, `max`, `maxbytes`, `email`, `regex`, `unique`. Les erreurs sont regroupées dans un `ErrorBag`, une par champ, et affichées sous chaque champ. Une règle inconnue lève une exception, pour ne jamais être ignorée silencieusement.

### Flash et Post / Redirect / Get

Le service `Flash` stocke en session des informations **lues une seule fois** : erreurs, saisies précédentes, message de succès. Après chaque envoi de formulaire, le site redirige : actualiser la page ne renvoie donc jamais le formulaire.

### Gestion centralisée des erreurs

Toutes les erreurs remontent jusqu'à un `try/catch` unique dans `public/index.php` :

- une `ValidationException` renvoie vers le formulaire avec les erreurs ;
- une `NotFoundException` affiche une page **404** ;
- toute autre erreur affiche un message générique (**500**), et ses détails sont consignés avec `error_log()`.

---

## Sécurité

| Risque | Protection mise en place |
|---|---|
| **Injection SQL** | Requêtes préparées partout, émulation désactivée (`PDO::ATTR_EMULATE_PREPARES => false`), `LIMIT` lié en entier, caractères `%` et `_` échappés dans la recherche |
| **Faille XSS** | Toute donnée affichée passe par `htmlspecialchars()` |
| **CSRF** | Jeton aléatoire (`random_bytes`) vérifié sur chaque formulaire POST ; déconnexion et suppression uniquement en POST |
| **Accès aux données d'un autre (IDOR)** | Vérification du propriétaire avant toute modification ou suppression d'un livre, avec la même 404 que pour un livre inexistant |
| **Mots de passe** | `password_hash()`, limite de 72 octets, message d'échec unique « Identifiants incorrects » et temps de réponse identique, même pour un email inconnu |
| **Session** | Cookie `HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS, mode strict, nouvel identifiant à la connexion |
| **Envoi de fichiers** | Type réel lu dans le contenu (`finfo`), JPG / PNG / WebP uniquement, 2 Mo maximum, nom aléatoire et extension choisie par le serveur |
| **Pages privées** | `AuthMiddleware` redirige vers la connexion avant toute page réservée aux membres |
| **Fuite d'informations techniques** | `display_errors` désactivé, détails dans le journal du serveur, message neutre pour le visiteur |
| **Accès aux fichiers sensibles** | Seul le dossier `public/` est exposé |
| **Publication des identifiants** | `config/config.php` et les photos des membres exclus du dépôt via `.gitignore` |

---

## Intégration CSS

L'intégration suit la maquette Figma, en **une seule feuille de style** (`public/css/style.css`) sans framework.

- **Variables CSS** (`--color-green`, `--color-bg`…) : chaque couleur et chaque mesure est définie une seule fois.
- **Composants réutilisables** : boutons, badges, cartes, formulaires et tableaux sont partagés entre les pages.
- **Mise en page** avec **Flexbox** et **Grid**.
- **Responsive** : deux points de rupture (1000 px et 640 px). Les grilles passent de 4 à 2 colonnes, et les tableaux de livres deviennent des cartes sur mobile.
- **Accessibilité** : liens et contrôles de formulaire étiquetés, page courante signalée avec `aria-current`, contour visible au clavier, textes réservés aux lecteurs d'écran (`.visually-hidden`).
- Polices de la maquette : **Playfair Display** (titres) et **Inter** (texte), chargées depuis Google Fonts.

Les images d'illustration de la maquette sont attendues dans `public/img/` : `hero.jpg` (accueil), `banner.jpg` (bandeau « Nos valeurs ») et `auth.jpg` (connexion et inscription).

---

## Conventions

- **Style de code** : norme **PSR-12** (indentation de 4 espaces, accolades, nommage).
- **Nommage** : classes en `PascalCase`, méthodes et propriétés en `camelCase`, colonnes SQL en `snake_case`. Les noms sont choisis pour se passer de commentaires.
- **Commits** : format **Conventional Commits** (`feat`, `fix`, `refactor`, `chore`, `style`, `docs`…).

---

## Limites connues et pistes d'amélioration

- **Photo trop lourde** : un fichier qui dépasse la limite `post_max_size` du serveur vide le formulaire, et le site affiche « session expirée ».
- **Suppression sans confirmation** : le projet n'utilise pas de JavaScript ; une confirmation pourrait être ajoutée.
- **Messagerie** : pas d'indicateur « vu » pour l'expéditeur, ni de mise à jour en temps réel.
- **Changement d'email ou de mot de passe** : demander le mot de passe actuel renforcerait la sécurité.
- **Photo de profil** : la colonne `avatar` existe, l'envoi d'une photo de profil reste à ajouter.
- **Tests automatisés** des validateurs, des services et des managers.
