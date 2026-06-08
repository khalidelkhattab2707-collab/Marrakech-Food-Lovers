# Implementation Plan: Audit Corrections and Project Standardization

**Branch**: `001-audit-corrections` | **Date**: 2026-06-08 | **Spec**: `specs/001-audit-corrections/spec.md`

**Input**: Feature specification from audit report — correct all non-conformities
detected in the project audit (Recipe model bugs, naming, security, README, etc.).

## Summary

Fix 9 categories of issues identified during the project audit: Recipe model
missing properties (`prepTime`, `portions`), SQL queries that silently drop
data, inconsistent controller injection, wrong file naming, missing README,
missing `.gitignore`, broken router default, hardcoded URL paths, and
non-idempotent SQL scripts.

## Technical Context

**Language/Version**: PHP 8.x

**Primary Dependencies**: PDO (built-in), Apache mod_rewrite

**Storage**: MySQL/MariaDB with InnoDB engine

**Testing**: Manual browser-based validation (student project — no test
framework configured)

**Target Platform**: Apache HTTPD on shared hosting / XAMPP localhost

**Project Type**: Monolithic PHP MVC web application

**Performance Goals**: N/A (corrective maintenance, not new feature)

**Constraints**: Must preserve backward compatibility with existing data
(NULL-safe for `prep_time` and `portions` columns)

**Scale/Scope**: Single-team academic project (~26 commits, 2 developers)

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

All tasks MUST comply with the Marrakech Food Lovers Constitution v1.0.0:
- I.   MVC Separation — no SQL in views
- II.  POO Encapsulation — private properties, public getters/setters
- III. Security-First — prepared statements, ownership checks
- IV.  SQL Data Integrity — proper FK and column definitions
- V.   Agile Collaboration & Code Quality — clean commits, naming conventions

## Project Structure

### Documentation (this feature)

```text
specs/001-audit-corrections/
├── plan.md              # This file
└── spec.md              # User stories with acceptance criteria
```

### Source Code (repository root)

The project follows a flat PHP MVC structure under `app/`:

```text
app/
├── config/
│   ├── Database.php
│   └── auth.php
├── controllers/
│   ├── RecipeController.php
│   └── UserController.php
├── models/
│   ├── Category.php
│   ├── Recipe.php
│   └── User.php
├── public/
│   └── css/
│       └── style.css
├── views/
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── layout/
│   │   ├── header.php
│   │   └── footer.php
│   └── recipes/
│       ├── create.php
│       ├── edit.php
│       └── index.php
└── index.php            # Front controller / router
```

**Structure Decision**: Flat PHP MVC under `app/`. Configuration, controllers,
models, views, and public assets are separated by directory. No autoloader
configured — manual `require_once` for all dependencies.

## Complexity Tracking

> No constitution violations anticipated — all changes are corrective
> maintenance within existing architecture.
