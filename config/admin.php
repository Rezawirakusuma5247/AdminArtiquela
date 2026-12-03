<?php

/*
|--------------------------------------------------------------------------
| Admin Template Configuration
|--------------------------------------------------------------------------
|
| Semua pengaturan yang biasanya berubah per proyek (nama brand, menu
| sidebar, modul permission, akun admin awal) dikumpulkan di sini, supaya
| proyek baru cukup mengubah file ini tanpa menyentuh view atau controller.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Brand
    |--------------------------------------------------------------------------
    */

    'brand' => [
        'name' => env('ADMIN_BRAND_NAME', 'Artiquela'),
        'tagline' => env('ADMIN_BRAND_TAGLINE', 'Admin Panel'),
        'logo' => env('ADMIN_BRAND_LOGO', 'images/logo.png'),
        'company' => env('ADMIN_BRAND_COMPANY', 'Artiquela'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Bahasa Tanggal
    |--------------------------------------------------------------------------
    |
    | Dipakai untuk nama hari/bulan dan waktu relatif ("5 menit yang lalu").
    |
    */

    'date_locale' => env('ADMIN_DATE_LOCALE', 'id'),

    /*
    |--------------------------------------------------------------------------
    | Registrasi Publik
    |--------------------------------------------------------------------------
    |
    | Panel admin umumnya tidak membuka pendaftaran publik. Akun dibuat oleh
    | admin lewat menu Users. Set ke true kalau proyek butuh halaman register.
    |
    */

    'registration' => (bool) env('ADMIN_REGISTRATION', false),

    /*
    |--------------------------------------------------------------------------
    | Role Super Admin
    |--------------------------------------------------------------------------
    |
    | Role ini otomatis lolos semua pengecekan permission (lihat Gate::before
    | di AppServiceProvider) dan tidak bisa diubah atau dihapus dari panel.
    |
    */

    'super_admin_role' => 'Super Admin',

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal (dipakai oleh seeder)
    |--------------------------------------------------------------------------
    */

    'seed_admin' => [
        'name' => env('ADMIN_NAME', 'Super Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@tester.com'),
        'password' => env('ADMIN_PASSWORD', '123456'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Modul Permission
    |--------------------------------------------------------------------------
    |
    | Setiap modul menghasilkan permission "modul.aksi", misalnya user.view.
    | Tambahkan modul proyek baru di sini (contoh: 'product', 'order'), lalu
    | jalankan: php artisan admin:sync-permissions
    |
    | Permission yang terdaftar di sini dianggap "sistem": dipakai di kode,
    | sehingga tidak bisa diganti nama atau dihapus dari panel.
    |
    */

    'permission_modules' => [
        'user' => ['view', 'create', 'edit', 'delete'],
        'role' => ['view', 'create', 'edit', 'delete'],
        'permission' => ['view', 'create', 'edit', 'delete'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tab Halaman
    |--------------------------------------------------------------------------
    |
    | Menampilkan bar tab di atas konten, seperti tab browser: setiap halaman
    | yang dibuka menjadi tab yang bisa dipindah, di-refresh, dan ditutup.
    |
    */

    'tabs' => [
        'enabled' => (bool) env('ADMIN_TABS', true),
        'max' => 12,
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Sidebar
    |--------------------------------------------------------------------------
    |
    | Setiap grup berisi item dengan kunci:
    |   label      Teks menu
    |   route      Nama route tujuan
    |   active     Pola nama route yang membuat menu aktif (default: route)
    |   icon       Nama ikon dari komponen <x-icon> (lihat components/icon)
    |   permission Permission yang dibutuhkan (null = semua user login)
    |
    | Grup tanpa item yang boleh dilihat user otomatis disembunyikan.
    |
    */

    'menu' => [
        [
            'title' => 'Home',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home', 'permission' => null],
            ],
        ],
        [
            'title' => 'Akses & Pengguna',
            'items' => [
                ['label' => 'Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'users', 'permission' => 'user.view'],
                ['label' => 'Roles', 'route' => 'admin.roles.index', 'active' => 'admin.roles.*', 'icon' => 'badge', 'permission' => 'role.view'],
                ['label' => 'Permissions', 'route' => 'admin.permissions.index', 'active' => 'admin.permissions.*', 'icon' => 'shield', 'permission' => 'permission.view'],
            ],
        ],
    ],

];
