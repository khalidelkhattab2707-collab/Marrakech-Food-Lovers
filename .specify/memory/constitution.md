<!--
  ============================================================================
  SYNC IMPACT REPORT — Constitution Update
  ============================================================================
  Version change: (template) → 1.0.0
  Bump rationale: Initial constitution — first proper definition (MAJOR from
  placeholder template to fully specified governance document).
  Modified principles: All 5 principles created from template placeholders.
    - I.   MVC Separation (NON-NEGOTIABLE)
    - II.  POO Encapsulation
    - III. Security-First (NON-NEGOTIABLE)
    - IV.  SQL Data Integrity
    - V.   Agile Collaboration & Code Quality
  Added sections:
    - "Technology Stack & Performance Criteria" (Section 2)
    - "Development Workflow" (Section 3)
  Removed sections: N/A (first initialization)
  Templates requiring updates:
    - .specify/templates/plan-template.md            ✅ already references
      "Constitution Check" gate — no change needed.
    - .specify/templates/spec-template.md            ✅ no constitution-specific
      changes required.
    - .specify/templates/tasks-template.md            ✅ no constitution-specific
      changes required.
    - .specify/templates/checklist-template.md        ✅ no constitution-specific
      changes required.
  Command files:
    - .opencode/commands/speckit.constitution.md     ✅ self-referencing check
      instruction — no outdated agent-specific names.
    - .opencode/commands/speckit.agent-context.update.md  ✅ lists CLAUDE.md as
      example among others, including AGENTS.md — acceptable.
  Follow-up TODOs: None. All placeholders resolved.
  ============================================================================
-->

# Marrakech Food Lovers Constitution

## Core Principles

### I. MVC Separation (NON-NEGOTIABLE)

No SQL queries in Views. Business logic MUST remain exclusively in Models.
Controllers orchestrate the flow: receive HTTP request → call Model methods
→ select and render the appropriate View. Views MUST NOT contain database
queries, business logic, or direct data manipulation. Any violation of this
separation during code review invalidates the corresponding User Story.

### II. POO Encapsulation

All class properties MUST be declared `private`. Interaction with object
state MUST go through explicit `public` getters and setters. No property
MUST be accessible directly from outside the class. This guarantees data
integrity, prevents accidental mutation, and ensures maintainability across
the codebase.

### III. Security-First (NON-NEGOTIABLE)

All database interactions MUST use PDO Prepared Statements with bound
parameters — never raw string interpolation or concatenation. Passwords
MUST be hashed with `password_hash()` using BCRYPT algorithm. Form inputs
MUST be validated and sanitized server-side before processing. Ownership
checks MUST be enforced before any update or delete operation: a user MUST
only modify their own resources.

### IV. SQL Data Integrity

All entity relationships MUST be enforced via Foreign Keys with explicit
`ON DELETE` rules (CASCADE for user–recipe, SET NULL for category–recipe).
Relational queries MUST use JOINs — never separate queries in loops.
The database schema MUST be designed following the Merise methodology
(MCD → MLD → SQL) with documented cardinalities.

### V. Agile Collaboration & Code Quality

A Kanban board MUST be maintained with all User Stories tracked through
To Do → In Progress → Done. Daily Standups MUST be conducted to identify
and resolve blockers. Every commit MUST be explicit and reflect meaningful
evolution (e.g., "Add UserController", "Implement Recipe CRUD in Model").
Both team members MUST have commits attributed to their name. Code MUST be
clean: consistent indentation, coherent naming conventions, and no debug
output (`var_dump`, `print_r`) in production code.

## Technology Stack & Performance Criteria

- **Language**: PHP 8.x
- **Database**: MySQL / MariaDB with InnoDB engine (required for FK support)
- **Frontend**: Vanilla HTML5 + CSS3 — no JavaScript frameworks required
- **Server**: Apache HTTPD with `mod_rewrite` enabled
- **Persistence**: PDO with Prepared Statements for every query
- **Authentication**: Session-based with `password_hash()` / `password_verify()`
- **Performance constraint**: No N+1 queries; all relational data MUST be
  fetched via single JOIN queries, never in loops
- **CSS**: Responsive design with CSS custom properties for theming

## Development Workflow

- **Branching**: Git feature branches with sequential numbering
  (`###-feature-name`) based on the initialized Spec Kit strategy
- **Commits**: Minimum 12 explicit, atomic commits reflecting feature
  evolution — not "wip" or "fix" catch-all messages
- **Daily Sync**: End-of-day synchronization between team members to review
  progress, unblock issues, and update the Kanban board
- **Code Review**: Each team member MUST be able to explain the entire
  codebase — Models, Controllers, Views, and SQL schema
- **Evaluation**: 30-minute oral session structured as:
  - Demo (10 min): full user journey end-to-end
  - Code Review (10 min): explain RecipeController, MVC flow, FK/JOIN logic
  - Live Coding (10 min): implement a live modification under review
- **Sanction**: Any "magic code" not mastered during code review
  invalidates the corresponding User Story

## Governance

This Constitution supersedes all ad-hoc practices and informal conventions.

Amendments require:
1. A documented proposal describing the change and its rationale
2. Team approval during a Daily Standup or dedicated sync
3. A version bump following Semantic Versioning (semver):
   - MAJOR: backward-incompatible principle removal or redefinition
   - MINOR: new principle or materially expanded guidance
   - PATCH: clarifications, wording fixes, non-semantic refinements

All pull requests and code reviews MUST verify compliance with these
principles. Complexity MUST be justified — when a simpler alternative
exists and is rejected, the rationale MUST be documented.

Use `AGENTS.md` for runtime development guidance.

**Version**: 1.0.0 | **Ratified**: 2026-04-06 | **Last Amended**: 2026-06-08
