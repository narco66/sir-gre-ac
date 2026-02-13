<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder pour créer un utilisateur administrateur
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer l'institution CEEAC
        $ceeac = Institution::where('code', 'CEEAC')->first();

        // Créer l'utilisateur admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@sirgre-ac.ceeac.org'],
            [
                'name' => 'Administrateur SIR-GRE-AC',
                'password' => Hash::make('admin123'),
                'institution_id' => $ceeac?->id,
                'position' => 'Administrateur système',
                'account_type' => 'human',
                'locale' => 'fr',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assigner le rôle admin_technical
        $admin->assignRole('admin_technical');

        $this->command->info('Utilisateur administrateur créé avec succès.');
        $this->command->warn('Email: admin@sirgre-ac.ceeac.org');
        $this->command->warn('Mot de passe: admin123');
        $this->command->warn('⚠️  Changez ce mot de passe en production!');
    }
}
