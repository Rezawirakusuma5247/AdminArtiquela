# Graph Report - artiquela  (2026-12-03)

## Corpus Check
- Corpus is ~19,862 words - fits in a single context window. You may not need a graph.

## Summary
- 458 nodes · 657 edges · 73 communities (22 shown, 51 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 15 edges (avg confidence: 0.84)
- Token cost: 214,320 input · 0 output

## Community Hubs (Navigation)
- Admin & Auth Controllers
- Auth Feature Tests
- Permission Management & Seeding
- Database Migrations
- Frontend Build Dependencies
- Project Docs & Setup
- User Model & Providers
- Login Request & Rate Limiting
- DB/Cache Config & Factories
- Admin Dashboard Screenshot
- Composer Metadata
- Composer Dev Dependencies
- Composer Scripts
- Admin Dashboard Screenshot (public)
- App Bootstrap
- Blade Layout Components
- Composer Plugin Config
- Core PHP Dependencies
- PSR-4 Autoload
- Brand Logo (public)
- Brand Logo
- App Layout Partials
- Unit Test Example
- Profile Edit Page
- Test Autoload
- Laravel Package Discovery
- Admin User Create View
- Admin User Edit View
- Permissions Index View
- Users Index View
- Dashboard View
- robots.txt Policy

## God Nodes (most connected - your core abstractions)
1. `User` - 28 edges
2. `Controller` - 22 edges
3. `TestCase` - 18 edges
4. `AdminController` - 14 edges
5. `PermissionController` - 9 edges
6. `LoginRequest` - 9 edges
7. `require-dev` - 9 edges
8. `scripts` - 9 edges
9. `ProfileTest` - 8 edges
10. `AuthenticationTest` - 7 edges

## Surprising Connections (you probably didn't know these)
- `Laravel Boost Bootstrap Guidelines (CLAUDE.md)` --semantically_similar_to--> `Laravel Boost Bootstrap Guidelines (AGENTS.md)`  [INFERRED] [semantically similar]
  CLAUDE.md → AGENTS.md
- `PHP and Composer Prerequisites` --semantically_similar_to--> `Installation & Setup Steps`  [INFERRED] [semantically similar]
  AGENTS.md → README.md
- `Laravel Boost (CLAUDE.md reference)` --semantically_similar_to--> `Laravel Boost (laravel/boost dev package)`  [INFERRED] [semantically similar]
  CLAUDE.md → AGENTS.md
- `{closure#1}()` --references--> `User`  [EXTRACTED]
  app/Http/Controllers/Auth/NewPasswordController.php → app/Models/User.php
- `PermissionController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/PermissionController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Admin Boilerplate Access-Control Features** — readme_role_permission_management, readme_spatie_laravel_permission, readme_user_crud, readme_permission_crud [EXTRACTED 1.00]
- **Local Setup Flow** — readme_installation_setup, readme_composer, readme_modern_asset_workflow, readme_migrate_seed [EXTRACTED 1.00]
- **Access & user management (Akses & Pengguna)** — images_preview_admin_users_menu, images_preview_permissions_menu, images_preview_super_admin_role, images_preview_role_permission_access_control [INFERRED 0.85]
- **Logo Composition** — public_images_logo_serif_a_monogram, public_images_logo_square_frame, public_images_logo_calligraphic_swash [EXTRACTED 1.00]
- **Access & User Management (Akses & Pengguna)** — public_images_preview_admin_users_menu, public_images_preview_permissions_menu, public_images_preview_super_admin_role, public_images_preview_role_permission_management [INFERRED 0.75]

## Communities (73 total, 51 thin omitted)

### Community 0 - "Admin & Auth Controllers"
Cohesion: 0.07
Nodes (12): AdminController, AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, NewPasswordController, PasswordController, PasswordResetLinkController (+4 more)

### Community 1 - "Auth Feature Tests"
Cohesion: 0.06
Nodes (9): AuthenticationTest, EmailVerificationTest, PasswordConfirmationTest, PasswordResetTest, PasswordUpdateTest, RegistrationTest, ExampleTest, ProfileTest (+1 more)

### Community 2 - "Permission Management & Seeding"
Cohesion: 0.08
Nodes (4): PermissionController, DatabaseSeeder, PermissionSeeder, RolesAndAdminSeeder

### Community 3 - "Database Migrations"
Cohesion: 0.10
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+7 more)

### Community 4 - "Frontend Build Dependencies"
Cohesion: 0.09
Nodes (28): devDependencies, alpinejs@^3.4.2, autoprefixer@^10.4.2, concurrently@^10.0.3, laravel-vite-plugin@^3.1, postcss@^8.4.31, tailwindcss@^3.1.0, @tailwindcss/forms@^0.5.2 (+20 more)

### Community 5 - "Project Docs & Setup"
Cohesion: 0.14
Nodes (18): Laravel Boost (laravel/boost dev package), Laravel Boost Bootstrap Guidelines (AGENTS.md), PHP and Composer Prerequisites, php.new Installer (PHP 8.5), Laravel Boost (CLAUDE.md reference), Laravel Boost Bootstrap Guidelines (CLAUDE.md), Composer, Custom Built Admin UI / Dashboard Theme (+10 more)

### Community 6 - "User Model & Providers"
Cohesion: 0.15
Nodes (4): {closure#1}(), User, AppServiceProvider, {closure#1}()

### Community 9 - "Admin Dashboard Screenshot"
Cohesion: 0.22
Nodes (11): Artiquela Admin Panel Dashboard Screenshot, Admin Users Menu, Artiquela Logo (Admin Panel), Footer: (c) 2026 Grand Titik Kumpul, You're logged in! Card, Permissions Menu, Role/Permission Access Management, Sidebar Navigation (Home, Akses & Pengguna) (+3 more)

### Community 10 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 11 - "Composer Dev Dependencies"
Cohesion: 0.22
Nodes (9): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+1 more)

### Community 12 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 13 - "Admin Dashboard Screenshot (public)"
Cohesion: 0.28
Nodes (9): Artiquela Admin Panel Dashboard Screenshot, Admin Users Menu, Artiquela Brand (Admin Panel logo), Dark Mode Toggle, Grand Titik Kumpul (footer copyright 2026), Permissions Menu, Role/Permission Access Control, Sidebar Navigation (Home / Akses & Pengguna) (+1 more)

### Community 14 - "App Bootstrap"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 16 - "Composer Plugin Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 17 - "Core PHP Dependencies"
Cohesion: 0.33
Nodes (6): require, laravel/framework, laravel/tinker, livewire/livewire, php, spatie/laravel-permission

### Community 18 - "PSR-4 Autoload"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 20 - "Brand Logo (public)"
Cohesion: 0.50
Nodes (5): Artiquela Logo (A Monogram Brand Mark), Calligraphic Swash Crossbar, Gold and Black Luxury Color Palette, Serif Letter A Monogram, Broken Square Frame

### Community 22 - "Brand Logo"
Cohesion: 0.67
Nodes (4): Artiquela Logo (Monogram A in Gold Frame), Gold Minimalist Luxury Visual Style, Serif Letter A Monogram with Swash, Broken Square Frame

### Community 23 - "App Layout Partials"
Cohesion: 0.50
Nodes (3): layouts.partials.footer, layouts.partials.header, layouts.partials.sidebar

### Community 25 - "Profile Edit Page"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 28 - "Test Autoload"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 29 - "Laravel Package Discovery"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

## Ambiguous Edges - Review These
- `Artiquela Brand (Admin Panel logo)` → `Grand Titik Kumpul (footer copyright 2026)`  [AMBIGUOUS]
  images/preview.png · relation: conceptually_related_to

## Knowledge Gaps
- **25 isolated node(s):** `layouts.app`, `layouts.app`, `admin.users._form`, `layouts.app`, `admin.users._form` (+20 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 200 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **51 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User Model & Providers` to `Admin & Auth Controllers`, `Auth Feature Tests`, `Permission Management & Seeding`, `Login Request & Rate Limiting`, `DB/Cache Config & Factories`?**
  _High betweenness centrality (0.113) - this node is a cross-community bridge._
- **What connects `layouts.app`, `layouts.app`, `admin.users._form` to the rest of the system?**
  _25 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Admin & Auth Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.07462686567164178 - nodes in this community are weakly interconnected._
- **Why does `Controller` connect `Admin & Auth Controllers` to `Permission Management & Seeding`?**
  _High betweenness centrality (0.019) - this node is a cross-community bridge._
- **Should `Auth Feature Tests` be split into smaller, more focused modules?**
  _Cohesion score 0.05647058823529412 - nodes in this community are weakly interconnected._
- **Should `Permission Management & Seeding` be split into smaller, more focused modules?**
  _Cohesion score 0.07777777777777778 - nodes in this community are weakly interconnected._

### Low-confidence Hints
_AMBIGUOUS edges — the extractor was unsure. Verify before acting on these._

- **What is the exact relationship between `Artiquela Brand (Admin Panel logo)` and `Grand Titik Kumpul (footer copyright 2026)`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._