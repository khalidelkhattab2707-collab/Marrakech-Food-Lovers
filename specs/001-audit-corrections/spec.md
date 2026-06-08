# Feature Specification: Audit Corrections and Project Standardization

**Feature Branch**: `001-audit-corrections`

**Created**: 2026-06-08

**Status**: Draft

**Input**: User description: "Corriger toutes les non-conformités détectées lors de l'audit"

## User Scenarios & Testing *(mandatory)*

### User Story 1 — Correction du modèle Recipe (Priority: P1)

En tant que développeur, je veux que le modèle `Recipe` déclare et utilise
correctement les propriétés `prepTime` et `portions` afin que les données
soient persistées en base de données sans perte.

**Why this priority**: Sans cette correction, les temps de préparation et
le nombre de portions ne sont jamais sauvegardés — c'est une perte de
données fonctionnelle bloquante.

**Independent Test**: Créer une recette avec `prep_time=15` et `portions=4`
via le formulaire, puis vérifier en base que les valeurs sont correctement
stockées et restituées dans la vue d'édition.

**Acceptance Scenarios**:

1. **Given** le modèle `Recipe.php`, **When** on inspecte les propriétés
   de la classe, **Then** `$prepTime` et `$portions` sont déclarées en
   `private` avec leurs types (`?int`).
2. **Given** le modèle `Recipe.php`, **When** on exécute la méthode
   `create()`, **Then** la requête INSERT inclut `prep_time` et
   `portions` dans les colonnes et les valeurs.
3. **Given** le modèle `Recipe.php`, **When** on exécute la méthode
   `update()`, **Then** la requête UPDATE inclut `prep_time = :prep_time`
   et `portions = :portions` dans la clause SET.
4. **Given** une recette existante avec `prep_time=15` et `portions=4`,
   **When** on appelle `getById()`, **Then** les getters `getPrepTime()`
   et `getPortions()` retournent respectivement `15` et `4`.
5. **Given** une recette sans `prep_time` ni `portions`, **When** on
   appelle `getPrepTime()` et `getPortions()`, **Then** elles retournent
   `null`.

---

### User Story 2 — Ajout de prep_time et portions dans les formulaires (Priority: P1)

En tant qu'utilisateur, je veux pouvoir saisir le temps de préparation
et le nombre de portions lors de la création et modification d'une
recette.

**Why this priority**: Ces champs sont présents dans le modèle conceptuel
et attendus par le contrôleur mais absents des vues — l'utilisateur ne
peut pas les renseigner.

**Independent Test**: Ouvrir le formulaire de création de recette,
vérifier la présence des champs `prep_time` et `portions`, soumettre
avec des valeurs, puis vérifier leur affichage dans la vue de détail.

**Acceptance Scenarios**:

1. **Given** le formulaire de création (`views/recipes/create.php`),
   **When** on inspecte le HTML, **Then** un champ `<input>` avec
   `name="prep_time"` et un champ avec `name="portions"` sont présents.
2. **Given** le formulaire d'édition (`views/recipes/edit.php`),
   **When** on inspecte le HTML, **Then** `prep_time` et `portions`
   sont présents et pré-remplis avec les valeurs de la recette.
3. **Given** l'utilisateur soumet le formulaire avec `prep_time=20` et
   `portions=6`, **When** la recette est créée, **Then** ces valeurs
   sont persistées en base et visibles dans la vue index.

---

### User Story 3 — Uniformisation des contrôleurs (Priority: P2)

En tant que développeur, je veux que `RecipeController` reçoive la
connexion PDO via son constructeur comme `UserController` afin de
respecter le principe d'injection de dépendances.

**Why this priority**: L'incohérence actuelle (`UserController` reçoit
`$db`, `RecipeController` appelle `Database::getConnection()` en interne)
crée un couplage fort et complique les tests.

**Independent Test**: Vérifier que `RecipeController` possède un
constructeur avec `PDO $database` comme paramètre et que l'appel
dans `app/index.php` passe `$db` à l'instanciation.

**Acceptance Scenarios**:

1. **Given** `RecipeController.php`, **When** on inspecte la classe,
   **Then** elle déclare un constructeur `__construct(PDO $database)`.
2. **Given** `app/index.php`, **When** on instancie `RecipeController`,
   **Then** `$db` est passé en argument : `new RecipeController($db)`.
3. **Given** une méthode de `RecipeController`, **When** elle a besoin
   de la base, **Then** elle utilise `$this->db` au lieu d'appeler
   `Database::getConnection()`.

---

### User Story 4 — Respect des conventions de nommage (Priority: P2)

En tant que développeur, je veux que tous les fichiers PHP respectent
la casse PascalCase pour les noms de classe afin d'assurer la cohérence
du projet.

**Why this priority**: `userController.php` et `user.php` en minuscules
cassent la convention établie par `RecipeController.php`, `Recipe.php`,
`Category.php`, `Database.php`.

**Independent Test**: Vérifier que les fichiers sont renommés et que
tous les `require_once` et `use` pointent vers les nouveaux noms.

**Acceptance Scenarios**:

1. **Given** le dossier `controllers/`, **When** on liste les fichiers,
   **Then** `UserController.php` existe (pas `userController.php`).
2. **Given** le dossier `models/`, **When** on liste les fichiers,
   **Then** `User.php` existe (pas `user.php`).
3. **Given** tous les fichiers PHP du projet, **When** on cherche les
   références aux anciens noms, **Then** aucune ne pointe vers
   `userController.php` ou `user.php` (minuscules).

---

### User Story 5 — Création du README.md (Priority: P1)

En tant que visiteur du repository, je veux un fichier `README.md`
textuel décrivant le projet afin de comprendre son objectif et savoir
comment l'installer.

**Why this priority**: Le README actuel est un fichier binaire (image)
— il ne peut pas être lu comme documentation. Le livrable pédagogique
l'exige en format markdown.

**Independent Test**: Ouvrir `README.md` dans un éditeur de texte — le
contenu doit être du texte lisible en markdown, pas une image.

**Acceptance Scenarios**:

1. **Given** `README.md` à la racine, **When** on l'ouvre dans un
   éditeur texte, **Then** le contenu est du texte en format markdown.
2. **Given** le README, **When** on le lit, **Then** il contient :
   description du projet, arborescence MVC, instructions d'installation.
3. **Given** le README, **When** on le lit, **Then** il référence les
   images `image.png` et `image-3.png` (MCD et board Jira).

---

### User Story 6 — Création du .gitignore racine (Priority: P2)

En tant que développeur, je veux un fichier `.gitignore` à la racine
afin d'éviter de versionner des fichiers sensibles ou superflus.

**Why this priority**: L'absence de `.gitignore` expose le projet au
commit accidentel de `node_modules`, fichiers `.env`, logs, etc.

**Independent Test**: Vérifier la présence du fichier et son contenu.

**Acceptance Scenarios**:

1. **Given** la racine du projet, **When** on cherche `.gitignore`,
   **Then** le fichier existe.
2. **Given** `.gitignore`, **When** on inspecte son contenu,
   **Then** il exclut au minimum : `node_modules/`, `.env`, `*.log`.

---

### User Story 7 — Correction du router (Priority: P2)

En tant qu'utilisateur, je veux que l'URL `/recettes` (sans action)
affiche la liste de toutes les recettes, sans erreur.

**Why this priority**: Actuellement, la route `/recettes` mappe à
l'action `index` qui n'existe pas — `indexAll()` est la bonne méthode.

**Independent Test**: Accéder à `/recettes` dans un navigateur — la
page doit s'afficher sans erreur.

**Acceptance Scenarios**:

1. **Given** la requête `/recettes`, **When** le router traite l'URL,
   **Then** il exécute `indexAll()` (ou équivalent).
2. **Given** la requête `/recettes/index`, **When** le router traite
   l'URL, **Then** il exécute `indexAll()`.
3. **Given** la requête `/recettes/my`, **When** le router traite l'URL,
   **Then** il exécute `index()` (recettes de l'utilisateur connecté).

---

### User Story 8 — Remplacement des chemins en dur par BASE_URL (Priority: P2)

En tant que développeur, je veux que toutes les URLs du projet utilisent
une constante `BASE_URL` au lieu de `/Marrakech%20Food%20Lovers/` en dur
afin de faciliter le déploiement.

**Why this priority**: Les chemins codés en dur cassent le projet dès
qu'il est déployé sur un chemin différent (ex: sous-domaine, dossier
renommé).

**Independent Test**: Modifier la constante `BASE_URL` et vérifier
que toutes les redirections et liens utilisent la nouvelle valeur.

**Acceptance Scenarios**:

1. **Given** un fichier de configuration central, **When** on définit
   `define('BASE_URL', '/mon-nouveau-chemin')`, **Then** tous les liens
   et redirections utilisent cette constante.
2. **Given** le code source, **When** on cherche le motif
   `/Marrakech%20Food%20Lovers/`, **Then** aucune occurrence n'existe
   (hors commentaires).
3. **Given** une redirection dans un contrôleur, **When** elle est
   exécutée, **Then** elle utilise `BASE_URL` au lieu d'un chemin fixe.

---

### User Story 9 — Mise à jour de la base de données (Priority: P1)

En tant que développeur, je veux que le script SQL inclue la colonne
`prep_time` dans la table `recipes` et soit exécutable de façon
idempotente.

**Why this priority**: La colonne `prep_time` est absente du schéma
SQL alors qu'elle est référencée dans le code.

**Independent Test**: Exécuter le script SQL depuis zéro — la table
`recipes` doit contenir la colonne `prep_time` et le script ne doit
pas échouer s'il est exécuté plusieurs fois.

**Acceptance Scenarios**:

1. **Given** le script SQL, **When** on inspecte `CREATE TABLE recipes`,
   **Then** la colonne `prep_time INT` est présente.
2. **Given** le script SQL, **When** on l'exécute deux fois de suite,
   **Then** la seconde exécution ne produit pas d'erreur (présence de
   `DROP TABLE IF EXISTS`).
3. **Given** le script SQL exécuté, **When** on interroge
   `SHOW COLUMNS FROM recipes`, **Then** les colonnes `prep_time` et
   `portions` sont listées.

---

### Edge Cases

- Que se passe-t-il si `BASE_URL` est vide ? → Les URLs doivent
  commencer par `/` même si `BASE_URL` est vide.
- Que se passe-t-il si le fichier `style.css` est manquant ? → Le
  header.php doit utiliser `BASE_URL` pour le chemin du CSS.
- Que se passe-t-il si un utilisateur a des recettes avec des valeurs
  `NULL` pour `prep_time` et `portions` après la migration ? → Les
  getters doivent retourner `null` et les formulaires doivent afficher
  une chaîne vide.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Le modèle `Recipe` DOIT avoir les propriétés privées
  `$prepTime` et `$portions` avec getters/setters publics.
- **FR-002**: Les requêtes INSERT et UPDATE de `Recipe` DOIVENT inclure
  `prep_time` et `portions`.
- **FR-003**: Les formulaires de création et d'édition DOIVENT inclure
  les champs `prep_time` et `portions`.
- **FR-004**: `RecipeController` DOIT recevoir `PDO $database` via son
  constructeur.
- **FR-005**: Les fichiers `userController.php` et `user.php` DOIVENT
  être renommés en `UserController.php` et `User.php`.
- **FR-006**: Le `README.md` DOIT être un fichier texte en markdown avec
  description, arborescence, et instructions d'installation.
- **FR-007**: Un `.gitignore` DOIT exister à la racine du projet.
- **FR-008**: Le routeur DOIT mapper `/recettes` et `/recettes/index`
  vers `indexAll()`.
- **FR-009**: Une constante `BASE_URL` DOIT être définie et utilisée
  dans tous les chemins du projet.
- **FR-010**: Le script SQL DOIT inclure `prep_time INT` et `DROP TABLE
  IF EXISTS` pour l'idempotence.
- **FR-011**: `auth.php` DOIT utiliser `BASE_URL` pour la redirection
  de `requireLogin()`.
- **FR-012**: La méthode `create()` dans `Recipe` DOIT binder
  correctement `$prepTime` et `$portions` dans la requête préparée.

### Key Entities

- **Recipe** : Entité centrale avec propriétés `id`, `userId`,
  `categoryId`, `title`, `ingredients`, `instructions`, `prepTime`,
  `cookTime`, `portions`, `createdAt`.
- **User** : Entité représentant un utilisateur authentifié, liée
  aux recettes en relation One-to-Many.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Créer une recette avec `prep_time=15` et `portions=4` —
  les valeurs sont correctement persistées et restituées.
- **SC-002**: Tous les fichiers du projet suivent la convention de
  nommage PascalCase pour les classes.
- **SC-003**: Le projet est déployable sur n'importe quel chemin sans
  modification grâce à `BASE_URL`.
- **SC-004**: Le script SQL s'exécute proprement depuis zéro en une
  seule commande (`mysql < database.sql`).
- **SC-005**: Aucune occurrence de `/Marrakech%20Food%20Lovers/` en dur
  ne subsiste dans le code.

## Assumptions

- Le projet est déployé sur un serveur Apache avec `mod_rewrite` activé
  et PHP 8.x.
- La base de données MySQL/MariaDB est accessible avec les identifiants
  définis dans `Database.php`.
- Les images `image.png` et `image-3.png` à la racine sont les captures
  du MCD et du board Jira — elles seront déplacées dans un dossier
  `assets/` ou référencées depuis le README.
- Les utilisateurs et recettes existants en base n'ont pas de valeur
  pour `prep_time` — la migration est rétrocompatible (colonne nullable).
