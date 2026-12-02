<?php

namespace Database\Seeders;

use App\Models\LabTank;
use App\Models\QualityStandard;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use LogicException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Akun demo RBAC hanya boleh dibuat pada environment local atau testing.');
        }

        $password = Hash::make(env('RBAC_DEMO_PASSWORD', 'password'));

        $accounts = [
            ['name' => 'Analis Lab', 'email' => 'analis@pks.com', 'role' => User::ROLE_ANALIS_LAB],
            ['name' => 'Asisten QC (Quality Control)', 'email' => 'asisten@pks.com', 'role' => User::ROLE_ASISTEN_LAB],
            ['name' => 'Viewer (Manajemen/Proses)', 'email' => 'manager@pks.com', 'role' => User::ROLE_VIEWER],
            ['name' => 'Admin IT', 'email' => 'admin@pks.com', 'role' => User::ROLE_ADMIN_IT],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => $password,
                ]
            );
        }

        foreach ([
            ['category' => 'cpo', 'name' => 'Vacuum Dryer'],
            ['category' => 'cpo', 'name' => 'Storage Tank 01'],
            ['category' => 'cpo', 'name' => 'Storage Tank 02'],
            ['category' => 'cpo', 'name' => 'Dispatch'],
            ['category' => 'kernel', 'name' => 'Kernel Silo 01'],
            ['category' => 'kernel', 'name' => 'Kernel Silo 02'],
            ['category' => 'kernel', 'name' => 'Bulking'],
        ] as $tank) {
            LabTank::firstOrCreate($tank, ['is_active' => true]);
        }

        foreach ([
            ['parameter' => 'FFA', 'maximum_value' => 4.5, 'unit' => '%'],
            ['parameter' => 'FFA Waspada', 'maximum_value' => 3.5, 'unit' => '%'],
            ['parameter' => 'Moisture CPO', 'maximum_value' => 0.15, 'unit' => '%'],
            ['parameter' => 'Dirt CPO', 'maximum_value' => 0.015, 'unit' => '%'],
            ['parameter' => 'ODM Press Fibre', 'maximum_value' => 4.5, 'unit' => '%'],
            ['parameter' => 'OWM Sludge', 'maximum_value' => 0.8, 'unit' => '%'],
        ] as $standard) {
            QualityStandard::firstOrCreate(
                ['parameter' => $standard['parameter']],
                ['maximum_value' => $standard['maximum_value'], 'unit' => $standard['unit'], 'is_active' => true]
            );
        }
    }
}
