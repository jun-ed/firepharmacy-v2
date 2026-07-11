<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Creates all permissions and roles, then attaches the default permission set
 * to each role. Idempotent — safe to re-run.
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permissions::All() as $lsPermission) {
            Permission::findOrCreate($lsPermission, 'web');
        }

        foreach (RoleName::cases() as $loRole) {
            $loRoleModel = Role::findOrCreate($loRole->value, 'web');
            $loRoleModel->syncPermissions(Permissions::ForRole($loRole));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
