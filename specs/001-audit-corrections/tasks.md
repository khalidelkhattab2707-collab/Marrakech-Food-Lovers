---
description: "Task list for Audit Corrections and Project Standardization"
---

# Tasks: Audit Corrections and Project Standardization

**Input**: Design documents from `specs/001-audit-corrections/`

**Prerequisites**: plan.md (required), spec.md (required for user stories)

**Organization**: Tasks are grouped by user story to enable independent
implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to
- Include exact file paths in descriptions

## Path Conventions

- **MVC structure**: `app/config/`, `app/controllers/`, `app/models/`,
  `app/views/`, `app/public/`
- **Root files**: `.htaccess`, `index.php` at project root
- **Documentation**: `README.md`, `.gitignore` at project root
- **SQL**: `maroc_food_lovers.sql` at project root

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Create feature branch, ensure working directory is clean

- [ ] T001 Create and switch to feature branch `001-audit-corrections`
- [ ] T002 [P] Review the full audit report to understand all 9 issue
       categories before starting implementation

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: BASE_URL constant, database schema update, and file renames
that all other tasks depend on.

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [ ] T003 Define `BASE_URL` constant in `app/config/Database.php` using
       `rtrim(dirname($_SERVER['SCRIPT_NAME']), '/')` so all URLs can
       reference it
- [ ] T004 [P] Update `maroc_food_lovers.sql` — add `prep_time INT` and
       `portions INT` columns to the `CREATE TABLE recipes` statement;
       add `DROP TABLE IF EXISTS` guards for idempotency
- [ ] T005 [P] Create SQL migration script `migration_add_prep_time.sql`
       for existing databases: `ALTER TABLE recipes ADD COLUMN prep_time
       INT AFTER instructions, ADD COLUMN portions INT AFTER cook_time;`
- [ ] T006 [P] Rename `app/controllers/userController.php` to
       `app/controllers/UserController.php`
- [ ] T007 [P] Rename `app/models/user.php` to `app/models/User.php`

**Checkpoint**: Foundation ready — BASE_URL defined, DB schema updated,
file names consistent. User story implementation can now begin.

---

## Phase 3: User Story 1 — Correction du modèle Recipe (Priority: P1) 🎯 MVP

**Goal**: The Recipe model correctly declares, persists, and retrieves
`prepTime` and `portions` properties without data loss.

**Independent Test**: Create a recipe with `prep_time=15` and
`portions=4` via PHPMyAdmin or direct SQL, then verify `getPrepTime()`
returns `15` and `getPortions()` returns `4`.

### Implementation for User Story 1

- [ ] T008 [P] [US1] Add `private ?int $prepTime;` and `private ?int
       $portions;` property declarations in `app/models/Recipe.php`
- [ ] T009 [P] [US1] Add `getPrepTime(): ?int`, `setPrepTime(?int):
       void`, `getPortions(): ?int`, `setPortions(?int): void` methods
       in `app/models/Recipe.php`
- [ ] T010 [P] [US1] Update `getAll()` and `getByUser()` and `getById()`
       in `app/models/Recipe.php` to hydrate `$prepTime` and `$portions`
       from the `prep_time` and `portions` columns in result rows
- [ ] T011 [US1] Fix the `create()` method in `app/models/Recipe.php`:
       add `prep_time` and `portions` to the INSERT column list and
       VALUES, bind `$prepTime` with `PDO::PARAM_INT` and `$portions`
       with `PDO::PARAM_INT`
- [ ] T012 [US1] Fix the `update()` method in `app/models/Recipe.php`:
       add `prep_time = :prep_time` and `portions = :portions` to the
       UPDATE SET clause, bind both parameters

**Checkpoint**: Recipe model correctly handles `prepTime` and `portions`
through create, read, update operations.

---

## Phase 4: User Story 2 — Ajout de prep_time et portions dans les formulaires (Priority: P1)

**Goal**: Users can input prep time and portions when creating or editing
a recipe.

**Independent Test**: Open `/recettes/create`, fill in `prep_time=20`
and `portions=6`, submit, then verify the values appear in the recipe
card on the index page and are pre-filled in the edit form.

### Implementation for User Story 2

- [ ] T013 [P] [US2] Add `prep_time` input field (type number, min="0")
       in `app/views/recipes/create.php` next to the `cook_time` field
- [ ] T014 [P] [US2] Add `portions` input field (type number, min="1")
       in `app/views/recipes/create.php` next to the prep/cook fields
- [ ] T015 [P] [US2] Add `prep_time` input field (type number, min="0")
       pre-filled with `$recipe->getPrepTime()` in
       `app/views/recipes/edit.php`
- [ ] T016 [P] [US2] Add `portions` input field (type number, min="1")
       pre-filled with `$recipe->getPortions()` in
       `app/views/recipes/edit.php`
- [ ] T017 [US2] Display `prep_time` and `portions` values in the recipe
       card in `app/views/recipes/index.php` alongside `cook_time`
       (show "Temps de préparation: X min" and "Portions: Y")

**Checkpoint**: Users can enter and see prep time and portions on create,
edit, and index views.

---

## Phase 5: User Story 5 — Création du README.md (Priority: P1)

**Goal**: A complete text-format README.md replaces the current binary
file, providing project documentation.

**Independent Test**: Open `README.md` in any text editor — content is
readable markdown text, not a binary image.

### Implementation for User Story 5

- [ ] T018 [P] [US5] Back up the current binary `README.md` as
       `README-images.md` (keeps the images accessible)
- [ ] T019 [US5] Write `README.md` with: project title, description of
       Marrakech Food Lovers platform, MVC architecture diagram,
       instructions for installation (clone, DB setup, Apache config),
       links to `image.png` (MCD) and `image-3.png` (Jira board),
       list of technologies used, and credits

**Checkpoint**: README.md is a valid markdown document rendering properly
on GitHub.

---

## Phase 6: User Story 9 — Mise à jour de la base de données (Priority: P1)

**Goal**: The SQL script is idempotent and includes all required columns.

**Independent Test**: Run `mysql < maroc_food_lovers.sql` twice — the
second run should not produce errors.

### Implementation for User Story 9

- [ ] T020 [US9] Add `DROP TABLE IF EXISTS recipes, categories, users;`
       at the top of `maroc_food_lovers.sql` before CREATE statements
- [ ] T021 [US9] Verify `prep_time INT` and `portions INT` are present
       in the `CREATE TABLE recipes` statement in
       `maroc_food_lovers.sql`
- [ ] T022 [US9] Update seed INSERT statements in
       `maroc_food_lovers.sql` to include `prep_time` values for all
       10 recipes (e.g., `15` for Salade Marocaine, `30` for Tajine
       Poulet, etc.)

**Checkpoint**: SQL script runs cleanly from zero; all columns present.

---

## Phase 7: User Story 3 — Uniformisation des contrôleurs (Priority: P2)

**Goal**: RecipeController receives PDO via constructor injection,
consistent with UserController.

**Independent Test**: Inspect `RecipeController` — it has a constructor
`__construct(PDO $database)` and stores `$this->db`.

### Implementation for User Story 3

- [ ] T023 [P] [US3] Add `private PDO $db;` property and
       `public function __construct(PDO $database) { $this->db = $database; }`
       to `app/controllers/RecipeController.php`
- [ ] T024 [US3] Update all methods in `app/controllers/RecipeController.php`
       that call `Database::getConnection()` to use `$this->db` instead
       (remove local `$db = Database::getConnection()` lines)
- [ ] T025 [US3] Update `app/index.php` to pass `$db` when instantiating
       `RecipeController`: `new RecipeController($db)`

**Checkpoint**: RecipeController uses injected PDO instance; no direct
`Database::getConnection()` calls in the controller.

---

## Phase 8: User Story 7 — Correction du router (Priority: P2)

**Goal**: `/recettes` and `/recettes/index` both display all recipes
without errors.

**Independent Test**: Navigate to `/recettes` — the page loads showing
all recipes. Navigate to `/recettes/index` — same result.

### Implementation for User Story 7

- [ ] T026 [US7] Update the `case 'recettes':` block in
       `app/index.php` to default to `indexAll()` when no action is
       provided or action is `index`
- [ ] T027 [US7] Ensure `/recettes/index` maps to `indexAll()` and
       `/recettes/my` still maps to `index()` (user's own recipes)

**Checkpoint**: Router correctly dispatches `/recettes` and
`/recettes/index` to `indexAll()`.

---

## Phase 9: User Story 8 — Remplacement des chemins en dur par BASE_URL (Priority: P2)

**Goal**: All hardcoded `/Marrakech%20Food%20Lovers/` paths use the
`BASE_URL` constant.

**Independent Test**: Change `BASE_URL` in Database.php and verify
all links and redirects use the new prefix.

### Implementation for User Story 8

- [ ] T028 [P] [US8] Replace all hardcoded `/Marrakech%20Food%20Lovers/`
       occurrences in `app/views/layout/header.php` with `BASE_URL`
       (CSS link, nav links, welcome message)
- [ ] T029 [P] [US8] Replace hardcoded redirects in
       `app/controllers/RecipeController.php` with `BASE_URL`
       (all `header('Location: /Marrakech%20Food%20Lovers/...')` calls)
- [ ] T030 [P] [US8] Replace hardcoded redirects in
       `app/controllers/UserController.php` with `BASE_URL`
       (register, login, logout redirects)
- [ ] T031 [P] [US8] Replace hardcoded paths in
       `app/views/auth/login.php` and `app/views/auth/register.php`
       with `BASE_URL` (form actions, footer links)
- [ ] T032 [P] [US8] Replace hardcoded paths in
       `app/views/recipes/index.php`, `create.php`, `edit.php`
       with `BASE_URL` (form actions, action links, retour buttons)
- [ ] T033 [US8] Fix `requireLogin()` in `app/config/auth.php` to use
       `BASE_URL` instead of hardcoded `/login`

**Checkpoint**: No hardcoded `/Marrakech%20Food%20Lovers/` paths remain
in the codebase.

---

## Phase 10: User Story 6 — Création du .gitignore racine (Priority: P2)

**Goal**: A `.gitignore` at the project root prevents committing
unnecessary or sensitive files.

**Independent Test**: `Get-ChildItem -Force .gitignore` returns the file.

### Implementation for User Story 6

- [ ] T034 [US6] Create `.gitignore` at project root excluding:
       `node_modules/`, `.env`, `*.log`, `.DS_Store`, `vendor/`,
       `.opencode/node_modules/`

**Checkpoint**: `.gitignore` exists and is recognized by git.

---

## Phase 11: User Story 4 — Respect des conventions de nommage (Priority: P2)

**Goal**: All require_once statements reference the renamed files.

**Independent Test**: Search codebase for `userController.php` or
`user.php` — no results.

### Implementation for User Story 4

- [ ] T035 [US4] Update `require_once 'controllers/UserController.php';`
       in `app/index.php` (was lower-case)
- [ ] T036 [US4] Update `require_once 'models/User.php';`
       in `app/index.php` (was lower-case)

**Checkpoint**: All require statements use PascalCase filenames matching
actual files on disk.

---

## Phase 12: Polish & Cross-Cutting Concerns

**Purpose**: Final sweep — verify no stale references, confirm all
redirects work, validate the full user journey.

- [ ] T037 [P] Search entire codebase for any remaining
       `/Marrakech%20Food%20Lovers/` string — remove any found
- [ ] T038 [P] Search entire codebase for `userController.php` or
       `user.php` references (lower-case) — remove any found
- [ ] T039 Run the full user journey test: register → login → create
       recipe with prep_time/portions → edit → delete → logout
- [ ] T040 Run `git status` and verify no unintended files are
       tracked; ensure `.gitignore` excludes `node_modules/`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately
- **Foundational (Phase 2)**: Depends on Setup — BLOCKS all user stories
- **Phase 3 (US1) Recipe model**: Depends on Foundational (DB schema
  with prep_time/portions columns must exist)
- **Phase 4 (US2) Form fields**: Depends on Phase 3 (US1 must be
  complete to have getter methods)
- **Phase 5 (US5) README**: Depends on Foundational only — independent
  of other stories
- **Phase 6 (US9) SQL script**: Depends on Foundational only
- **Phase 7 (US3) Controller**: Depends on Foundational only
- **Phase 8 (US7) Router**: Depends on Foundational (needs BASE_URL)
- **Phase 9 (US8) BASE_URL replacement**: Depends on Foundational
  (BASE_URL constant already defined there)
- **Phase 10 (US6) .gitignore**: Depends on Foundational only
- **Phase 11 (US4) Naming**: Depends on Foundational (files already
  renamed)
- **Polish (Phase 12)**: Depends on all previous phases

### User Story Dependencies

- **US1 (P1)**: Can start after Foundational — depends on DB schema
- **US2 (P1)**: Depends on US1 — needs getter methods
- **US5 (P1)**: Can start after Foundational — independent
- **US9 (P1)**: Can start after Foundational — independent
- **US3 (P2)**: Can start after Foundational — independent
- **US7 (P2)**: Can start after Foundational — independent (BASE_URL
  defined in foundational)
- **US6 (P2)**: Can start after Foundational — independent
- **US4 (P2)**: Can start after Foundational (files renamed)
- **US8 (P2)**: Can start after Foundational — independent (BASE_URL
  defined in foundational)

### Within Each User Story

- Models before views
- Core logic before UI integration
- Story complete before moving to next priority

### Parallel Opportunities

- T004, T005, T006, T007 (Phase 2) can run in parallel
- T008, T009 (Phase 3) can run in parallel
- T013, T014, T015, T016 (Phase 4) can run in parallel
- T028, T029, T030, T031, T032 (Phase 9) can run in parallel
- T037, T038 (Phase 12) can run in parallel

---

## Parallel Example: Phase 3 — US1

```bash
# Launch independent property + method additions together:
Task: "Add $prepTime and $portions property declarations in app/models/Recipe.php"
Task: "Add getPrepTime, setPrepTime, getPortions, setPortions methods in app/models/Recipe.php"

# Then sequentially:
# (depends on properties existing)
Task: "Update getAll/getByUser/getById to hydrate prep_time and portions"
Task: "Fix create() INSERT to include prep_time and portions"
Task: "Fix update() SET clause to include prep_time and portions"
```

---

## Implementation Strategy

### MVP First (US1 + US2)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL — blocks all stories)
3. Complete Phase 3: US1 — Recipe model fix
4. Complete Phase 4: US2 — Form fields
5. **STOP and VALIDATE**: Create a recipe with prep_time and portions,
   verify persistence and display
6. Deploy/demo if ready

### Incremental Delivery

1. Setup + Foundational → Foundation ready
2. Add US1 + US2 → Recipe data integrity fixed → Test → **MVP**
3. Add US5 → README documented
4. Add US9 → SQL script cleaned
5. Add US3 → Controller consistency
6. Add US7 + US8 → URL portability
7. Add US6 + US4 → Project hygiene

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
- Avoid: vague tasks, same file conflicts, cross-story dependencies
  that break independence
