<p align="center">
  <img src="images/logo.png" alt="Admin Template Logo" width="180">
</p>

<h1 align="center">Personal Admin Template Boilerplate</h1>

<p align="center">
  A clean, modern, and lightweight Laravel-based admin boilerplate built for fast development and easy customization.
</p>

---

## Overview

This repository is a **personal admin template boilerplate** for kickstarting new projects (e-commerce, school admission, school profile sites, and so on) without rebuilding authentication, access control, and the admin layout every time.

Clone it, set your brand in `.env`, add your modules to `config/admin.php`, and start building features.

---

## Features

- **Users**: CRUD with search, role filter, audit info (created/updated by), and an "effective access" panel.
- **Roles**: CRUD with a permission matrix grouped per module ("select all" per module and globally).
- **Permissions**: CRUD, module filter, and a **one-click CRUD module generator** (`product.view`, `product.create`, ...). Permissions used by the app's own code are marked *System* and locked.
- **No privilege escalation**: users can only grant roles and permissions they hold themselves. Access they cannot manage is preserved when they save a form.
- **Protected Super Admin**: the role bypasses every permission check, cannot be edited or deleted, and the last Super Admin cannot delete their own account.
- **Page tabs**: every page you open becomes a browser-like tab above the content. Right-click a tab for refresh / close others / close to the right / close all, middle-click to close. Create/edit tabs close automatically after a successful save. Tabs are remembered per user.
- **In-page tabs component**: `<x-tabs>` / `<x-tab>` with keyboard navigation and URL-hash persistence (used on the user form and profile page).
- **Config-driven sidebar**: menu groups, icons, and required permissions live in `config/admin.php`. Items the user cannot access are hidden automatically.
- **Dashboard** with permission-aware statistics, recent users, and shortcuts.
- **Dark mode** without a flash on load, collapsible sidebar (remembered), toast notifications, and a page-loading bar.
- **Public registration disabled by default** (toggle with `ADMIN_REGISTRATION`).

---

## Tech Stack & Requirements

- **PHP** ^8.3, **Laravel** 13
- **spatie/laravel-permission** for roles and permissions
- **Tailwind CSS** 3 + **Alpine.js** (bundled with Livewire), built with Vite
- [Composer](https://getcomposer.org/) and [Bun](https://bun.sh/) or [NPM](https://www.npmjs.com/)

---

## Installation & Setup

```bash
git clone https://github.com/your-username/your-repo-name.git my-project
cd my-project

composer install
cp .env.example .env
php artisan key:generate
```

Set your database and brand in `.env` (`DB_*`, `ADMIN_BRAND_*`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`), then:

```bash
php artisan migrate --seed

bun install && bun run build    # or: npm install && npm run build
php artisan serve
```

Log in with the account from `ADMIN_EMAIL` / `ADMIN_PASSWORD` (defaults: `admin@tester.com` / `123456`). **Change it before going to production.**

---

## Starting a New Project From This Template

### 1. Branding

Set `ADMIN_BRAND_NAME`, `ADMIN_BRAND_TAGLINE`, `ADMIN_BRAND_COMPANY`, and `ADMIN_BRAND_LOGO` in `.env`. To change the main color, edit the `primary` scale in `tailwind.config.js`.

### 2. Add a module's permissions

Add the module to `permission_modules` in `config/admin.php`:

```php
'permission_modules' => [
    'user' => ['view', 'create', 'edit', 'delete'],
    'role' => ['view', 'create', 'edit', 'delete'],
    'permission' => ['view', 'create', 'edit', 'delete'],
    'product' => ['view', 'create', 'edit', 'delete', 'export'],
],
```

Then sync them to the database (safe to run any time):

```bash
php artisan admin:sync-permissions
```

You can also create permissions from the panel with **Permissions → Buat Modul CRUD**. Use the config file for permissions your code depends on, so every environment gets them.

### 3. Add a sidebar menu item

```php
// config/admin.php -> 'menu'
[
    'title' => 'Store',
    'items' => [
        ['label' => 'Products', 'route' => 'admin.products.index', 'active' => 'admin.products.*', 'icon' => 'cart', 'permission' => 'product.view'],
    ],
],
```

Available icons are listed in `resources/views/components/icon.blade.php` (add more by pasting a Heroicons path).

### 4. Protect the controller

```php
class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:product.view', only: ['index']),
            new Middleware('permission:product.create', only: ['create', 'store']),
            new Middleware('permission:product.edit', only: ['edit', 'update']),
            new Middleware('permission:product.delete', only: ['destroy']),
        ];
    }
}
```

### 5. Build pages with the shared UI

Extend the layout and set a title (it becomes the page tab's label):

```blade
@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <x-page-header title="Products" description="Manage your catalog.">
        <a href="{{ route('admin.products.create') }}" class="btn-primary">Add Product</a>
    </x-page-header>

    <div class="card card-body">...</div>
@endsection
```

Useful pieces:

| Piece | Usage |
| --- | --- |
| CSS classes | `card`, `card-body`, `btn-primary`, `btn-secondary`, `btn-danger`, `form-input`, `form-label`, `form-error`, `table`, `badge-*` |
| `<x-page-header>` | Title, description, optional `back` URL, action buttons |
| `<x-tabs>` / `<x-tab>` | In-page tabs |
| `<x-delete-modal>` / `<x-confirm-modal>` | Confirmation dialogs |
| `<x-empty-state>` | Empty table/list placeholder |
| `<x-icon name="...">` | Icons |
| Flash toasts | `return redirect()->...->with('success', '...')` (also `error`, `warning`) |
| `data-tab-close-on-success` | Put on a form so its page tab closes after a successful save |

---

## Configuration Reference

| `.env` | Default | Description |
| --- | --- | --- |
| `ADMIN_BRAND_NAME` | `Artiquela` | Name shown in the sidebar, login page, and browser title |
| `ADMIN_BRAND_TAGLINE` | `Admin Panel` | Subtitle under the brand name |
| `ADMIN_BRAND_COMPANY` | `Artiquela` | Footer copyright |
| `ADMIN_BRAND_LOGO` | `images/logo.png` | Path under `public/` |
| `ADMIN_REGISTRATION` | `false` | Enable the public `/register` page |
| `ADMIN_TABS` | `true` | Show the page tab bar |
| `ADMIN_DATE_LOCALE` | `id` | Language for day/month names and relative times |
| `ADMIN_NAME` / `ADMIN_EMAIL` / `ADMIN_PASSWORD` | `Super Admin` / `admin@tester.com` / `123456` | Account created by the seeder |

---

## Testing

```bash
php artisan test
```

---

## Preview

<p align="center">
  <img src="images/preview.png" alt="Admin Dashboard Preview" width="100%" style="border-radius: 8px;">
</p>

---

## License

This project is open-source software licensed under the [MIT License](LICENSE).
