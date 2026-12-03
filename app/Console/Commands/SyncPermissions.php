<?php

namespace App\Console\Commands;

use App\Support\PermissionCatalog;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:sync-permissions')]
#[Description('Buat permission dari config/admin.php (permission_modules) yang belum ada di database')]
class SyncPermissions extends Command
{
    public function handle(): int
    {
        $created = PermissionCatalog::sync();

        if ($created === []) {
            $this->components->info('Semua permission sudah sinkron.');

            return self::SUCCESS;
        }

        $this->components->info(count($created).' permission baru dibuat:');
        $this->components->bulletList($created);

        return self::SUCCESS;
    }
}
