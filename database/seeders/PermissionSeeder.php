<?php

namespace Database\Seeders;

use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Buat semua permission yang didefinisikan di config/admin.php.
     */
    public function run(): void
    {
        PermissionCatalog::sync();
    }
}
