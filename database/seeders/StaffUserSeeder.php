<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the initial admin and pharmacist accounts. Both are flagged
 * must_change_password so the temporary password must be reset on first login.
 * Change these credentials immediately after setup.
 */
class StaffUserSeeder extends Seeder
{
    private const TEMP_PASSWORD = 'ChangeMe#2026';

    public function run(): void
    {
        $this->CreateStaff('Administrator', 'admin@firepharmacy.in', RoleName::Admin);
        $this->CreateStaff('Pharmacist', 'pharmacist@firepharmacy.in', RoleName::Pharmacist);
    }

    private function CreateStaff(string $sName, string $sEmail, RoleName $oRole): void
    {
        $loUser = User::firstOrCreate(
            ['email' => $sEmail],
            [
                'name'                 => $sName,
                'password'             => Hash::make(self::TEMP_PASSWORD),
                'is_active'            => true,
                'must_change_password' => true,
                'email_verified_at'    => now(),
            ]
        );

        $loUser->syncRoles([$oRole->value]);
    }
}
